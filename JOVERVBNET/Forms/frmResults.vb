Imports System.Drawing
Imports System.Windows.Forms

Public Class frmResults
    Inherits Form

    Public Function GetMainPanel() As Panel
        Dim pnl As New Panel() With {.Dock = DockStyle.Fill, .Padding = New Padding(40)}
        
        Dim lblTitle As New Label() With {.Text = "Election Results", .Font = HeaderFont, .ForeColor = Brand900, .Location = New Point(40, 40), .AutoSize = True}

        Dim dgv As New DataGridView() With {
            .Location = New Point(40, 100),
            .Size = New Size(710, 400)
        }
        StyleDataGridView(dgv)
        
        ' Bind data
        Dim query As String = "SELECT e.title as Election, p.title as Position, c.full_name as Candidate, COUNT(v.id) as Votes FROM candidates c JOIN positions p ON c.position_id = p.id JOIN elections e ON p.election_id = e.id LEFT JOIN votes v ON v.candidate_id = c.id GROUP BY c.id ORDER BY p.display_order, Votes DESC"
        Dim dt = DatabaseHelper.FillDataTable(query)
        dgv.DataSource = dt
        
        pnl.Controls.AddRange({lblTitle, dgv})
        Return pnl
    End Function

End Class
