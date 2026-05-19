Imports System.Drawing
Imports System.Windows.Forms

Public Class frmAdminDashboard
    Inherits Form

    Private pnlMain As Panel

    Public Sub New()
        InitializeComponent()
        LoadDashboard()
    End Sub

    Private Sub InitializeComponent()
        Me.Text = "Admin Dashboard - ADSSU Voting System"
        Me.Size = New Size(1000, 750)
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
        
        Dim y As Integer = 90
        Dim btnDash As New Button() With {.Text = "Dashboard", .Location = New Point(0, y), .Width = 240}
        StyleSidebarButton(btnDash, True)
        
        y += 44
        Dim btnElections As New Button() With {.Text = "Manage Elections", .Location = New Point(0, y), .Width = 240}
        StyleSidebarButton(btnElections, False)
        AddHandler btnElections.Click, Sub(s, e) SwitchPanel(New frmManageElection().GetMainPanel())

        y += 44
        Dim btnVoters As New Button() With {.Text = "Manage Voters", .Location = New Point(0, y), .Width = 240}
        StyleSidebarButton(btnVoters, False)
        AddHandler btnVoters.Click, Sub(s, e) SwitchPanel(New frmManageVoters().GetMainPanel())

        y += 44
        Dim btnAudit As New Button() With {.Text = "Audit Log", .Location = New Point(0, y), .Width = 240}
        StyleSidebarButton(btnAudit, False)
        AddHandler btnAudit.Click, Sub(s, e) SwitchPanel(New frmAuditLog().GetMainPanel())

        y += 44
        Dim btnReports As New Button() With {.Text = "Reports", .Location = New Point(0, y), .Width = 240}
        StyleSidebarButton(btnReports, False)
        AddHandler btnReports.Click, Sub(s, e) SwitchPanel(New frmReports().GetMainPanel())

        Dim btnLogout As New Button() With {.Text = "Sign Out", .Location = New Point(0, sidebar.Height - 60), .Width = 240, .Anchor = AnchorStyles.Bottom Or AnchorStyles.Left}
        StyleSidebarButton(btnLogout, False)
        AddHandler btnLogout.Click, Sub(s, e)
            SessionHelper.ClearSession()
            Dim frm As New frmLogin()
            frm.Show()
            Me.Hide()
        End Sub

        sidebar.Controls.AddRange({lblLogo, btnDash, btnElections, btnVoters, btnAudit, btnReports, btnLogout})

        ' Main Content Area
        pnlMain = New Panel() With {
            .Location = New Point(240, 0),
            .Size = New Size(Me.ClientSize.Width - 240, Me.ClientSize.Height),
            .Dock = DockStyle.Fill
        }

        Me.Controls.Add(pnlMain)
        Me.Controls.Add(sidebar)
    End Sub

    Private Sub LoadDashboard()
        Dim pnl As New Panel() With {.Dock = DockStyle.Fill, .Padding = New Padding(40)}
        
        Dim lblTitle As New Label() With {.Text = "Admin Dashboard", .Font = HeaderFont, .ForeColor = Brand900, .Location = New Point(40, 40), .AutoSize = True}
        
        ' Stats Cards
        Dim votersCount = UserDAL.GetAllVoters().Count
        Dim card1 = CreateStatCard("Total Voters", votersCount.ToString(), Brand500)
        card1.Location = New Point(40, 100)

        Dim activeElections = ElectionDAL.GetActiveElections().Count
        Dim card2 = CreateStatCard("Active Elections", activeElections.ToString(), Gold500)
        card2.Location = New Point(260, 100)
        
        ' Could fetch total votes here

        pnl.Controls.AddRange({lblTitle, card1, card2})
        SwitchPanel(pnl)
    End Sub
    
    Private Sub SwitchPanel(newPanel As Panel)
        pnlMain.Controls.Clear()
        newPanel.Dock = DockStyle.Fill
        pnlMain.Controls.Add(newPanel)
    End Sub

    Protected Overrides Sub OnFormClosed(e As FormClosedEventArgs)
        Application.Exit()
    End Sub
End Class
