Imports System.Drawing
Imports System.Windows.Forms

Public Class frmManageElection
    Inherits Form

    Public Function GetMainPanel() As Panel
        Dim pnl As New Panel() With {.Dock = DockStyle.Fill, .Padding = New Padding(40)}
        
        Dim lblTitle As New Label() With {.Text = "Manage Elections", .Font = HeaderFont, .ForeColor = Brand900, .Location = New Point(40, 40), .AutoSize = True}
        
        Dim btnNew As New Button() With {.Text = "+ New Election", .Location = New Point(600, 40), .Width = 150}
        StylePrimaryButton(btnNew)
        AddHandler btnNew.Click, Sub(s, e) MessageBox.Show("Create Election form stub.")

        Dim dgv As New DataGridView() With {
            .Location = New Point(40, 100),
            .Size = New Size(710, 400)
        }
        StyleDataGridView(dgv)
        
        ' Bind data
        Dim elections = ElectionDAL.GetAllElections()
        dgv.DataSource = elections
        
        pnl.Controls.AddRange({lblTitle, btnNew, dgv})
        Return pnl
    End Function

End Class
