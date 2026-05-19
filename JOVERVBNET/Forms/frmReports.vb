Imports System.Drawing
Imports System.Windows.Forms

Public Class frmReports
    Inherits Form

    Public Function GetMainPanel() As Panel
        Dim pnl As New Panel() With {.Dock = DockStyle.Fill, .Padding = New Padding(40)}
        
        Dim lblTitle As New Label() With {.Text = "Generate Reports", .Font = HeaderFont, .ForeColor = Brand900, .Location = New Point(40, 40), .AutoSize = True}

        Dim btnExportVoters As New Button() With {.Text = "Export Voters List (CSV)", .Location = New Point(40, 100), .Width = 250}
        StyleOutlineButton(btnExportVoters)

        Dim btnExportResults As New Button() With {.Text = "Export Full Results (CSV)", .Location = New Point(40, 160), .Width = 250}
        StylePrimaryButton(btnExportResults)
        
        Dim btnExportAudit As New Button() With {.Text = "Export Audit Log (CSV)", .Location = New Point(40, 220), .Width = 250}
        StyleOutlineButton(btnExportAudit)

        pnl.Controls.AddRange({lblTitle, btnExportVoters, btnExportResults, btnExportAudit})
        Return pnl
    End Function

End Class
