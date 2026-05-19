Imports System.Drawing
Imports System.Windows.Forms

Public Class frmManagePositions
    Inherits Form

    Public Function GetMainPanel() As Panel
        Dim pnl As New Panel() With {.Dock = DockStyle.Fill, .Padding = New Padding(40)}
        
        Dim lblTitle As New Label() With {.Text = "Manage Positions", .Font = HeaderFont, .ForeColor = Brand900, .Location = New Point(40, 40), .AutoSize = True}

        Dim btnNew As New Button() With {.Text = "+ Add Position", .Location = New Point(600, 40), .Width = 150}
        StylePrimaryButton(btnNew)

        Dim dgv As New DataGridView() With {
            .Location = New Point(40, 100),
            .Size = New Size(710, 400)
        }
        StyleDataGridView(dgv)
        
        ' Bind data
        Dim query As String = "SELECT id, title, max_votes, display_order FROM positions ORDER BY display_order"
        Dim dt = DatabaseHelper.FillDataTable(query)
        dgv.DataSource = dt
        
        pnl.Controls.AddRange({lblTitle, btnNew, dgv})
        Return pnl
    End Function

End Class
