Imports System.Drawing
Imports System.Windows.Forms

Public Class frmVoteSuccess
    Inherits Form

    Private _election As ElectionSettingModel

    Public Sub New(election As ElectionSettingModel)
        _election = election
        InitializeComponent()
    End Sub

    Private Sub InitializeComponent()
        Me.Text = "Vote Submitted - ADSSU Voting System"
        Me.Size = New Size(500, 450)
        Me.StartPosition = FormStartPosition.CenterScreen
        Me.BackColor = Brand900
        
        AddHandler Me.Load, Sub(s, e) ApplyFadeIn(Me)

        Dim card As New Panel() With {
            .Size = New Size(400, 300),
            .Location = New Point(40, 50),
            .BackColor = Color.White
        }
        AddHandler card.Paint, Sub(s, e)
            e.Graphics.SmoothingMode = Drawing2D.SmoothingMode.AntiAlias
            Using rr = RoundedRect(New Rectangle(0, 0, card.Width - 1, card.Height - 1), 16)
                e.Graphics.FillPath(Brushes.White, rr)
            End Using
        End Sub

        ' Checkmark Circle
        Dim pbxCheck As New PictureBox() With {
            .Size = New Size(80, 80),
            .Location = New Point(160, 30),
            .BackColor = Color.Transparent
        }
        AddHandler pbxCheck.Paint, Sub(s, e)
            e.Graphics.SmoothingMode = Drawing2D.SmoothingMode.AntiAlias
            e.Graphics.FillEllipse(New SolidBrush(Brand500), 0, 0, 80, 80)
            Dim p As New Pen(Color.White, 6)
            p.StartCap = Drawing2D.LineCap.Round
            p.EndCap = Drawing2D.LineCap.Round
            e.Graphics.DrawLine(p, 25, 40, 35, 55)
            e.Graphics.DrawLine(p, 35, 55, 55, 25)
        End Sub

        Dim lblSuccess As New Label() With {
            .Text = "Vote Submitted Successfully!",
            .Font = TitleFont,
            .ForeColor = Brand900,
            .Location = New Point(0, 130),
            .Width = 400,
            .TextAlign = ContentAlignment.MiddleCenter
        }

        Dim lblMsg As New Label() With {
            .Text = "Thank you for participating in the" & vbCrLf & _election.Title & ".",
            .Font = BodyFont,
            .ForeColor = Gray600,
            .Location = New Point(0, 160),
            .Width = 400,
            .Height = 40,
            .TextAlign = ContentAlignment.MiddleCenter
        }

        Dim btnDash As New Button() With {
            .Text = "Return to Dashboard",
            .Location = New Point(50, 220),
            .Width = 300
        }
        StylePrimaryButton(btnDash)
        AddHandler btnDash.Click, Sub(s, e)
            Dim frm As New frmDashboard()
            frm.Show()
            Me.Hide()
        End Sub

        card.Controls.AddRange({pbxCheck, lblSuccess, lblMsg, btnDash})
        Me.Controls.Add(card)
    End Sub

    Protected Overrides Sub OnFormClosed(e As FormClosedEventArgs)
        Application.Exit()
    End Sub
End Class
