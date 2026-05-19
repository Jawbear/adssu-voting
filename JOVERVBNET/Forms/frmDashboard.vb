Imports System.Drawing
Imports System.Windows.Forms

Public Class frmDashboard
    Inherits Form

    Private pnlMain As Panel
    Private _activeElections As List(Of ElectionSettingModel)

    Public Sub New()
        InitializeComponent()
        LoadData()
    End Sub

    Private Sub InitializeComponent()
        Me.Text = "Student Dashboard - ADSSU Voting System"
        Me.Size = New Size(900, 650)
        Me.StartPosition = FormStartPosition.CenterScreen
        Me.BackColor = PageBackground

        ' Sidebar
        Dim sidebar As New Panel() With {
            .Size = New Size(240, Me.ClientSize.Height),
            .Dock = DockStyle.Left,
            .BackColor = Brand900
        }

        Dim lblLogo As New Label() With {
            .Text = "ADSSU OVS",
            .Font = BrandTitleFont,
            .ForeColor = Gold400,
            .Location = New Point(20, 30),
            .AutoSize = True
        }

        Dim btnDash As New Button() With {.Text = "Dashboard", .Location = New Point(0, 90), .Width = 240}
        StyleSidebarButton(btnDash, True)

        Dim btnProfile As New Button() With {.Text = "My Profile", .Location = New Point(0, 134), .Width = 240}
        StyleSidebarButton(btnProfile, False)

        Dim btnLogout As New Button() With {.Text = "Sign Out", .Location = New Point(0, sidebar.Height - 60), .Width = 240, .Anchor = AnchorStyles.Bottom Or AnchorStyles.Left}
        StyleSidebarButton(btnLogout, False)
        AddHandler btnLogout.Click, Sub(s, e)
            SessionHelper.ClearSession()
            Dim frm As New frmLogin()
            frm.Show()
            Me.Hide()
        End Sub

        sidebar.Controls.AddRange({lblLogo, btnDash, btnProfile, btnLogout})

        ' Main Content Area
        pnlMain = New Panel() With {
            .Location = New Point(240, 0),
            .Size = New Size(Me.ClientSize.Width - 240, Me.ClientSize.Height),
            .Dock = DockStyle.Fill,
            .AutoScroll = True,
            .Padding = New Padding(40)
        }

        Me.Controls.Add(pnlMain)
        Me.Controls.Add(sidebar)
    End Sub

    Private Sub LoadData()
        pnlMain.Controls.Clear()

        Dim lblWelcome As New Label() With {
            .Text = $"Welcome, {SessionHelper.CurrentFullName}!",
            .Font = HeaderFont,
            .ForeColor = Brand900,
            .Location = New Point(40, 40),
            .AutoSize = True
        }
        
        Dim lblSub As New Label() With {
            .Text = "Active Elections",
            .Font = SubHeaderFont,
            .ForeColor = Gray700,
            .Location = New Point(40, 100),
            .AutoSize = True
        }

        pnlMain.Controls.Add(lblWelcome)
        pnlMain.Controls.Add(lblSub)

        _activeElections = ElectionManager.GetDashboardElections()

        Dim y As Integer = 140
        If _activeElections.Count = 0 Then
            Dim lblEmpty As New Label() With {
                .Text = "No active elections available for your program at this time.",
                .Font = BodyFont,
                .ForeColor = Gray500,
                .Location = New Point(40, y),
                .AutoSize = True
            }
            pnlMain.Controls.Add(lblEmpty)
        Else
            For Each el As ElectionSettingModel In _activeElections
                Dim card As Panel = CreateElectionCard(el)
                card.Location = New Point(40, y)
                pnlMain.Controls.Add(card)
                AddDropShadow(card)
                y += card.Height + 20
            Next
        End If
    End Sub

    Private Function CreateElectionCard(el As ElectionSettingModel) As Panel
        Dim card As New Panel() With {
            .Size = New Size(560, 160),
            .BackColor = Color.White
        }
        AddHandler card.Paint, Sub(s, e)
            e.Graphics.SmoothingMode = Drawing2D.SmoothingMode.AntiAlias
            Using rr = RoundedRect(New Rectangle(0, 0, card.Width - 1, card.Height - 1), 12)
                e.Graphics.FillPath(Brushes.White, rr)
                Using pen As New Pen(Gray200)
                    e.Graphics.DrawPath(pen, rr)
                End Using
            End Using
            Using brush As New SolidBrush(Brand500)
                e.Graphics.FillRectangle(brush, New Rectangle(0, 0, 8, card.Height))
            End Using
        End Sub

        Dim lblTitle As New Label() With {
            .Text = el.Title,
            .Font = TitleFont,
            .ForeColor = Brand900,
            .Location = New Point(30, 20),
            .AutoSize = True
        }

        Dim lblDesc As New Label() With {
            .Text = el.Description,
            .Font = BodyFont,
            .ForeColor = Gray600,
            .Location = New Point(30, 50),
            .Size = New Size(500, 40)
        }

        Dim lblDates As New Label() With {
            .Text = $"Ends on {el.EndDate.ToString("MMMM dd, yyyy")}",
            .Font = SmallFont,
            .ForeColor = Gray500,
            .Location = New Point(30, 115),
            .AutoSize = True
        }

        Dim hasVoted As Boolean = VoteDAL.HasVoted(SessionHelper.CurrentUserID, el.ID)

        If hasVoted Then
            Dim btnVoted As New Button() With {
                .Text = "Already Voted ✓",
                .Location = New Point(400, 105),
                .Size = New Size(130, 36)
            }
            StyleOutlineButton(btnVoted)
            btnVoted.Enabled = False
            card.Controls.Add(btnVoted)
        Else
            Dim btnVote As New Button() With {
                .Text = "Vote Now →",
                .Location = New Point(400, 105),
                .Size = New Size(130, 36)
            }
            StylePrimaryButton(btnVote)
            AddHandler btnVote.Click, Sub(s, e)
                Dim frm As New frmVoting(el)
                frm.Show()
                Me.Hide()
            End Sub
            card.Controls.Add(btnVote)
        End If

        card.Controls.AddRange({lblTitle, lblDesc, lblDates})
        Return card
    End Function

    Protected Overrides Sub OnFormClosed(e As FormClosedEventArgs)
        Application.Exit()
    End Sub
End Class
