Imports System.Drawing
Imports System.Windows.Forms

Public Class frmVoteConfirm
    Inherits Form

    Private _election As ElectionSettingModel
    Private _positions As List(Of PositionModel)
    Private _selectedCandidates As Dictionary(Of Integer, List(Of Integer))
    Private _parentForm As Form
    
    Private btnSubmit As Button

    Public Sub New(election As ElectionSettingModel, positions As List(Of PositionModel), selected As Dictionary(Of Integer, List(Of Integer)), parent As Form)
        _election = election
        _positions = positions
        _selectedCandidates = selected
        _parentForm = parent
        InitializeComponent()
        LoadSummary()
    End Sub

    Private Sub InitializeComponent()
        Me.Text = "Review Votes - ADSSU Voting System"
        Me.Size = New Size(700, 700)
        Me.StartPosition = FormStartPosition.CenterScreen
        Me.BackColor = PageBackground
        
        AddHandler Me.Load, Sub(s, e) ApplyFadeIn(Me)

        ' Header
        Dim pnlHeader As New Panel() With {.Dock = DockStyle.Top, .Height = 100, .BackColor = Brand900}
        
        Dim lblTitle As New Label() With {
            .Text = "Review Your Ballot",
            .Font = HeaderFont,
            .ForeColor = Color.White,
            .Location = New Point(20, 25),
            .AutoSize = True
        }
        
        Dim lblDesc As New Label() With {
            .Text = "Please review your selections before submitting. This action cannot be undone.",
            .Font = BodyFont,
            .ForeColor = Brand100,
            .Location = New Point(20, 55),
            .AutoSize = True
        }
        pnlHeader.Controls.AddRange({lblTitle, lblDesc})
        Me.Controls.Add(pnlHeader)

        ' Footer
        Dim pnlFooter As New Panel() With {.Dock = DockStyle.Bottom, .Height = 80, .BackColor = Color.White}
        
        Dim btnEdit As New Button() With {.Text = "← Edit Votes", .Location = New Point(20, 20), .Width = 120}
        StyleOutlineButton(btnEdit)
        AddHandler btnEdit.Click, Sub(s, e)
            _parentForm.Show()
            Me.Hide()
        End Sub

        btnSubmit = New Button() With {.Text = "Submit Votes ✓", .Location = New Point(Me.ClientSize.Width - 180, 20), .Width = 160, .Anchor = AnchorStyles.Top Or AnchorStyles.Right}
        StylePrimaryButton(btnSubmit)
        AddHandler btnSubmit.Click, AddressOf btnSubmit_Click

        pnlFooter.Controls.AddRange({btnEdit, btnSubmit})
        Me.Controls.Add(pnlFooter)
    End Sub

    Private Sub LoadSummary()
        Dim pnlContent As New FlowLayoutPanel() With {
            .Dock = DockStyle.Fill,
            .AutoScroll = True,
            .Padding = New Padding(20),
            .WrapContents = False,
            .FlowDirection = FlowDirection.TopDown
        }

        For Each pos As PositionModel In _positions
            Dim pnlRow As New Panel() With {
                .Size = New Size(620, 60),
                .BackColor = Color.White,
                .Margin = New Padding(0, 0, 0, 10)
            }
            AddHandler pnlRow.Paint, Sub(s, e)
                Using pen As New Pen(Gray200)
                    e.Graphics.DrawRectangle(pen, 0, 0, pnlRow.Width - 1, pnlRow.Height - 1)
                End Using
            End Sub

            Dim lblPos As New Label() With {
                .Text = pos.Title,
                .Font = BodyBoldFont,
                .ForeColor = Gray700,
                .Location = New Point(15, 20),
                .AutoSize = True
            }

            Dim selections = _selectedCandidates(pos.ID)
            Dim names As New List(Of String)
            
            For Each candId As Integer In selections
                Dim cand = pos.Candidates.FirstOrDefault(Function(c) c.ID = candId)
                If cand IsNot Nothing Then names.Add(cand.FullName)
            Next

            Dim selText As String = If(names.Count > 0, String.Join(", ", names), "— Abstain —")
            Dim lblSel As New Label() With {
                .Text = selText,
                .Font = BodyFont,
                .ForeColor = If(names.Count > 0, Brand600, Gray500),
                .Location = New Point(250, 20),
                .AutoSize = True
            }

            pnlRow.Controls.AddRange({lblPos, lblSel})
            pnlContent.Controls.Add(pnlRow)
        Next

        Me.Controls.Add(pnlContent)
        pnlContent.BringToFront()
    End Sub

    Private Sub btnSubmit_Click(sender As Object, e As EventArgs)
        If MessageBox.Show("Are you sure you want to submit? Your vote is final.", "Confirm Submission", MessageBoxButtons.YesNo, MessageBoxIcon.Question) = DialogResult.Yes Then
            
            btnSubmit.Enabled = False
            
            Dim votes As New List(Of VoteModel)
            For Each kvp As KeyValuePair(Of Integer, List(Of Integer)) In _selectedCandidates
                Dim posId = kvp.Key
                For Each candId As Integer In kvp.Value
                    votes.Add(New VoteModel() With {
                        .VoterID = SessionHelper.CurrentUserID,
                        .ElectionID = _election.ID,
                        .PositionID = posId,
                        .CandidateID = candId
                    })
                Next
            Next

            Dim errorMsg As String = ""
            If VotingManager.SubmitVotes(votes, errorMsg) Then
                Dim frm As New frmVoteSuccess(_election)
                frm.Show()
                _parentForm.Dispose()
                Me.Dispose()
            Else
                MessageBox.Show(errorMsg, "Error", MessageBoxButtons.OK, MessageBoxIcon.Error)
                btnSubmit.Enabled = True
            End If
        End If
    End Sub

    Protected Overrides Sub OnFormClosed(e As FormClosedEventArgs)
        Application.Exit()
    End Sub
End Class
