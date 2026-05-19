Imports System.Drawing
Imports System.Windows.Forms

Public Class frmManageVoters
    Inherits Form

    Public Function GetMainPanel() As Panel
        Dim pnl As New Panel() With {.Dock = DockStyle.Fill, .Padding = New Padding(40)}
        
        Dim lblTitle As New Label() With {.Text = "Manage Voters", .Font = HeaderFont, .ForeColor = Brand900, .Location = New Point(40, 40), .AutoSize = True}

        Dim dgv As New DataGridView() With {
            .Location = New Point(40, 100),
            .Size = New Size(710, 400)
        }
        StyleDataGridView(dgv)
        
        ' Bind data
        Dim voters = UserDAL.GetAllVoters()
        dgv.DataSource = voters
        
        pnl.Controls.AddRange({lblTitle, dgv})
        Return pnl
    End Function

End Class
