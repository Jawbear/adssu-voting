Imports System.Drawing
Imports System.Windows.Forms

Public Class frmAuditLog
    Inherits Form

    Public Function GetMainPanel() As Panel
        Dim pnl As New Panel() With {.Dock = DockStyle.Fill, .Padding = New Padding(40)}
        
        Dim lblTitle As New Label() With {.Text = "Audit Log", .Font = HeaderFont, .ForeColor = Brand900, .Location = New Point(40, 40), .AutoSize = True}

        Dim dgv As New DataGridView() With {
            .Location = New Point(40, 100),
            .Size = New Size(710, 400)
        }
        StyleDataGridView(dgv)
        
        ' Bind data
        Dim query As String = "SELECT a.id, u.username, a.action, a.details, a.created_at FROM audit_log a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC LIMIT 100"
        Dim dt = DatabaseHelper.FillDataTable(query)
        dgv.DataSource = dt
        
        pnl.Controls.AddRange({lblTitle, dgv})
        Return pnl
    End Function

End Class
