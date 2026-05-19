Imports System.Drawing
Imports System.Windows.Forms

Public Class frmViewResults
    Inherits Form

    Private _electionId As Integer
    Private _positions As List(Of PositionModel)

    Public Sub New(electionId As Integer)
        _electionId = electionId
        InitializeComponent()
        LoadData()
    End Sub

    Private Sub InitializeComponent()
        Me.Text = "Election Results - ADSSU Voting System"
        Me.Size = New Size(900, 700)
        Me.StartPosition = FormStartPosition.CenterScreen
        Me.BackColor = PageBackground
    End Sub

    Private Sub LoadData()
        _positions = ReportManager.GetElectionResults(_electionId)
        Dim stats = ReportManager.GetTurnoutStats(_electionId)

        Dim pnlHeader As New Panel() With {.Dock = DockStyle.Top, .Height = 100, .BackColor = Brand900}
        Dim lblTitle As New Label() With {.Text = "Election Results", .Font = HeaderFont, .ForeColor = Color.White, .Location = New Point(30, 20), .AutoSize = True}
        Dim lblTurnout As New Label() With {.Text = $"Total Turnout: {stats.Item1} / {stats.Item2} voters", .Font = BodyFont, .ForeColor = Brand200, .Location = New Point(30, 60), .AutoSize = True}
        
        Dim btnClose As New Button() With {.Text = "Close", .Location = New Point(Me.ClientSize.Width - 120, 30), .Width = 90}
        StyleOutlineButton(btnClose)
        btnClose.BackColor = Brand800
        btnClose.ForeColor = Color.White
        AddHandler btnClose.Click, Sub(s, e) Me.Close()

        pnlHeader.Controls.AddRange({lblTitle, lblTurnout, btnClose})

        Dim pnlContent As New FlowLayoutPanel() With {
            .Dock = DockStyle.Fill, .AutoScroll = True, .Padding = New Padding(30), .WrapContents = False, .FlowDirection = FlowDirection.TopDown
        }

        For Each pos As PositionModel In _positions
            Dim card As New Panel() With {.Size = New Size(800, 50 + (pos.Candidates.Count * 60)), .BackColor = Color.White, .Margin = New Padding(0, 0, 0, 20)}
            Dim lblPos As New Label() With {.Text = pos.Title, .Font = SubHeaderFont, .ForeColor = Gray900, .Location = New Point(20, 15), .AutoSize = True}
            card.Controls.Add(lblPos)

            ' Calculate total votes for this position to get percentages
            Dim totalPosVotes As Integer = 0
            For Each c As CandidateModel In pos.Candidates
                totalPosVotes += c.VoteCount
            Next

            Dim y As Integer = 50
            Dim isFirst As Boolean = True

            For Each cand As CandidateModel In pos.Candidates
                Dim lblName As New Label() With {.Text = cand.FullName, .Font = BodyBoldFont, .ForeColor = Gray800, .Location = New Point(20, y), .AutoSize = True}
                Dim lblVotes As New Label() With {.Text = $"{cand.VoteCount} votes", .Font = SmallFont, .ForeColor = Gray500, .Location = New Point(700, y), .AutoSize = True}
                
                Dim pct As Double = If(totalPosVotes > 0, (cand.VoteCount / totalPosVotes) * 100, 0)
                Dim lblPct As New Label() With {.Text = $"{pct:F1}%", .Font = SmallBoldFont, .ForeColor = Brand600, .Location = New Point(650, y), .AutoSize = True}

                Dim barRect As New Rectangle(20, y + 25, 740, 10)
                
                AddHandler card.Paint, Sub(s, e)
                    Dim color = If(isFirst AndAlso cand.VoteCount > 0, Brand500, Gray400)
                    DrawProgressBar(e.Graphics, barRect, pct, color)
                End Sub

                card.Controls.AddRange({lblName, lblVotes, lblPct})
                y += 60
                isFirst = False
            Next
            pnlContent.Controls.Add(card)
        Next

        Me.Controls.Add(pnlContent)
        Me.Controls.Add(pnlHeader)
    End Sub
End Class
