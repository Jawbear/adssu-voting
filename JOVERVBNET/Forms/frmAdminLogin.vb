Imports System.Drawing
Imports System.Windows.Forms

Public Class frmAdminLogin
    Inherits Form

    ' We can actually reuse frmLogin since it checks role and routes accordingly.
    ' This file is maintained for architectural parity, but we'll just redirect to frmLogin.
    
    Public Sub New()
        ' In a real scenario you might have a distinct admin URL or form, 
        ' but since it's the same DB and same auth logic, we just use frmLogin.
        Dim frm As New frmLogin()
        frm.Show()
        Me.Close()
    End Sub

End Class
