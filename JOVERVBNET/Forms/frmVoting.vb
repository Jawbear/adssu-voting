Imports System.Drawing
Imports System.Windows.Forms

Public Class frmVoting
    Inherits Form

    Private _election As ElectionSettingModel
    Private _positions As List(Of PositionModel)
    Private _currentPositionIndex As Integer = 0
    
    ' Dictionary mapping Position ID -> List of selected Candidate IDs
    Public SelectedCandidates As New Dictionary(Of Integer, List(Of Integer))

    Private pnlHeader As Panel
    Private pnlContent As FlowLayoutPanel
    Private lblProgress As Label
    Private btnNext As Button
    Private btnPrev As Button

    Public Sub New(election As ElectionSettingModel)
        _election = election
        _positions = ElectionManager.GetBallotPositions(election.ID)
        
        For Each pos As PositionModel In _positions
            SelectedCandidates.Add(pos.ID, New List(Of Integer))
        Next
        
        InitializeComponent()
        LoadPosition()
    End Sub

    Private Sub InitializeComponent()
        Me.Text = "Cast Your Vote - ADSSU Voting System"
        Me.Size = New Size(900, 700)
        Me.StartPosition = FormStartPosition.CenterScreen
        Me.BackColor = PageBackground
        
        AddHandler Me.Load, Sub(s, e) ApplyFadeIn(Me)

        ' Header
        pnlHeader = New Panel() With {
            .Dock = DockStyle.Top,
            .Height = 80,
            .BackColor = Color.White
        }
        
        Dim lblTitle As New Label() With {
            .Text = _election.Title,
            .Font = SubHeaderFont,
            .ForeColor = Brand900,
            .Location = New Point(20, 25),
            .AutoSize = True
        }
        
        lblProgress = New Label() With {
            .Text = "Step 1 of " & _positions.Count,
            .Font = BodyBoldFont,
            .ForeColor = Brand600,
            .Location = New Point(Me.ClientSize.Width - 150, 30),
            .Anchor = AnchorStyles.Top Or AnchorStyles.Right,
            .AutoSize = True
        }
        
        pnlHeader.Controls.Add(lblTitle)
        pnlHeader.Controls.Add(lblProgress)

        ' Content Area
        pnlContent = New FlowLayoutPanel() With {
            .Dock = DockStyle.Fill,
            .AutoScroll = True,
            .Padding = New Padding(40),
            .WrapContents = False,
            .FlowDirection = FlowDirection.TopDown
        }

        ' Footer
        Dim pnlFooter As New Panel() With {
            .Dock = DockStyle.Bottom,
            .Height = 80,
            .BackColor = Color.White
        }

        btnPrev = New Button() With {.Text = "← Previous", .Location = New Point(20, 20), .Width = 120}
        StyleOutlineButton(btnPrev)
        AddHandler btnPrev.Click, Sub(s, e)
            If _currentPositionIndex > 0 Then
                _currentPositionIndex -= 1
                LoadPosition()
            End If
        End Sub

        btnNext = New Button() With {.Text = "Next →", .Location = New Point(Me.ClientSize.Width - 140, 20), .Width = 120, .Anchor = AnchorStyles.Top Or AnchorStyles.Right}
        StylePrimaryButton(btnNext)
        AddHandler btnNext.Click, AddressOf btnNext_Click

        Dim btnCancel As New Button() With {.Text = "Cancel", .Location = New Point(btnNext.Left - 100, 20), .Width = 90, .Anchor = AnchorStyles.Top Or AnchorStyles.Right}
        btnCancel.FlatStyle = FlatStyle.Flat
        btnCancel.FlatAppearance.BorderSize = 0
        btnCancel.ForeColor = Gray500
        btnCancel.Font = BodyFont
        AddHandler btnCancel.Click, Sub(s, e)
            If MessageBox.Show("Are you sure you want to cancel voting? Your selections will be lost.", "Cancel Voting", MessageBoxButtons.YesNo) = DialogResult.Yes Then
                Dim frm As New frmDashboard()
                frm.Show()
                Me.Hide()
            End If
        End Sub

        pnlFooter.Controls.AddRange({btnPrev, btnCancel, btnNext})

        Me.Controls.Add(pnlContent)
        Me.Controls.Add(pnlFooter)
        Me.Controls.Add(pnlHeader)
    End Sub

    Private Sub LoadPosition()
        pnlContent.Controls.Clear()
        
        Dim currentPos = _positions(_currentPositionIndex)
        lblProgress.Text = $"Position {_currentPositionIndex + 1} of {_positions.Count}"
        
        btnPrev.Enabled = (_currentPositionIndex > 0)
        
        If _currentPositionIndex = _positions.Count - 1 Then
            btnNext.Text = "Review Votes →"
        Else
            btnNext.Text = "Next →"
        End If

        Dim lblPosTitle As New Label() With {
            .Text = currentPos.Title,
            .Font = HeaderFont,
            .ForeColor = Gray900,
            .AutoSize = True,
            .Margin = New Padding(0, 0, 0, 10)
        }
        
        Dim instruction As String = $"Select up to {currentPos.MaxVotes} candidate" & If(currentPos.MaxVotes > 1, "s", "")
        Dim lblInstr As New Label() With {
            .Text = instruction,
            .Font = BodyFont,
            .ForeColor = Gray500,
            .AutoSize = True,
            .Margin = New Padding(0, 0, 0, 20)
        }

        pnlContent.Controls.Add(lblPosTitle)
        pnlContent.Controls.Add(lblInstr)

        If currentPos.Candidates.Count = 0 Then
            Dim lblEmpty As New Label() With {
                .Text = "No candidates available for this position.",
                .Font = BodyFont,
                .ForeColor = Danger,
                .AutoSize = True
            }
            pnlContent.Controls.Add(lblEmpty)
        Else
            For Each cand As CandidateModel In currentPos.Candidates
                Dim card As Panel = CreateCandidateCard(cand, currentPos.MaxVotes)
                pnlContent.Controls.Add(card)
            Next
        End If
    End Sub

    Private Function CreateCandidateCard(cand As CandidateModel, maxVotes As Integer) As Panel
        Dim card As New Panel() With {
            .Size = New Size(700, 100),
            .BackColor = Color.White,
            .Margin = New Padding(0, 0, 0, 15)
        }
        AddHandler card.Paint, Sub(s, e)
            e.Graphics.SmoothingMode = Drawing2D.SmoothingMode.AntiAlias
            Using rr = RoundedRect(New Rectangle(0, 0, card.Width - 1, card.Height - 1), 8)
                e.Graphics.FillPath(Brushes.White, rr)
                Using pen As New Pen(Gray200)
                    e.Graphics.DrawPath(pen, rr)
                End Using
            End Using
        End Sub

        ' Selection Control (RadioButton or CheckBox)
        Dim ctrl As Control
        Dim isSelected As Boolean = SelectedCandidates(cand.PositionID).Contains(cand.ID)

        If maxVotes = 1 Then
            Dim rb As New RadioButton() With {
                .Location = New Point(20, 40),
                .Size = New Size(20, 20),
                .Checked = isSelected,
                .Tag = cand.ID
            }
            AddHandler rb.CheckedChanged, Sub(s, e)
                If rb.Checked Then
                    SelectedCandidates(cand.PositionID).Clear()
                    SelectedCandidates(cand.PositionID).Add(cand.ID)
                End If
            End Sub
            ctrl = rb
        Else
            Dim cb As New CheckBox() With {
                .Location = New Point(20, 40),
                .Size = New Size(20, 20),
                .Checked = isSelected,
                .Tag = cand.ID
            }
            AddHandler cb.CheckedChanged, Sub(s, e)
                Dim list = SelectedCandidates(cand.PositionID)
                If cb.Checked Then
                    If list.Count < maxVotes Then
                        list.Add(cand.ID)
                    Else
                        cb.Checked = False
                        MessageBox.Show($"You can only select up to {maxVotes} candidates for this position.", "Limit Reached")
                    End If
                Else
                    list.Remove(cand.ID)
                End If
            End Sub
            ctrl = cb
        End If

        Dim pbx As New PictureBox() With {
            .Location = New Point(60, 15),
            .Size = New Size(70, 70),
            .BackColor = Gray100,
            .SizeMode = PictureBoxSizeMode.Zoom
        }
        ' Could load photo here if PhotoUrl is valid

        Dim lblName As New Label() With {
            .Text = cand.FullName,
            .Font = TitleFont,
            .ForeColor = Gray900,
            .Location = New Point(150, 20),
            .AutoSize = True
        }
        
        Dim lblParty As New Label() With {
            .Text = "Party: " & If(String.IsNullOrEmpty(cand.Party), "Independent", cand.Party),
            .Font = SmallFont,
            .ForeColor = Brand600,
            .Location = New Point(150, 45),
            .AutoSize = True
        }
        
        Dim lblPlatform As New Label() With {
            .Text = cand.Platform,
            .Font = SmallFont,
            .ForeColor = Gray500,
            .Location = New Point(150, 65),
            .Size = New Size(500, 20),
            .AutoEllipsis = True
        }

        card.Controls.AddRange({ctrl, pbx, lblName, lblParty, lblPlatform})
        Return card
    End Function

    Private Sub btnNext_Click(sender As Object, e As EventArgs)
        If _currentPositionIndex < _positions.Count - 1 Then
            _currentPositionIndex += 1
            LoadPosition()
        Else
            ' Proceed to confirm
            Dim frm As New frmVoteConfirm(_election, _positions, SelectedCandidates, Me)
            frm.Show()
            Me.Hide()
        End If
    End Sub

    Protected Overrides Sub OnFormClosed(e As FormClosedEventArgs)
        Application.Exit()
    End Sub
End Class
