Imports System.Drawing
Imports System.Windows.Forms

Public Class frmResetPassword
    Inherits Form

    Private _email As String
    Private txtPass As TextBox
    Private txtConfirm As TextBox
    Private btnReset As Button
    Private lblError As Label

    Public Sub New(email As String)
        _email = email
        InitializeComponent()
    End Sub

    Private Sub InitializeComponent()
        Me.Text = "Create New Password - ADSSU Voting System"
        Me.Size = New Size(400, 400)
        Me.StartPosition = FormStartPosition.CenterScreen
        Me.BackColor = PageBackground
        
        AddHandler Me.Load, Sub(s, e) ApplyFadeIn(Me)

        Dim card As New Panel() With {.Size = New Size(340, 300), .Location = New Point(20, 30), .BackColor = Color.White}
        
        Dim lblTitle As New Label() With {.Text = "New Password", .Font = TitleFont, .ForeColor = Brand900, .Location = New Point(20, 20), .AutoSize = True}
        
        Dim lblP1 As New Label() With {.Text = "New Password", .Font = SmallBoldFont, .ForeColor = Gray700, .Location = New Point(20, 60), .AutoSize = True}
        txtPass = New TextBox() With {.Location = New Point(20, 80), .Width = 300, .PasswordChar = "*"c}
        StyleTextBox(txtPass)

        Dim lblP2 As New Label() With {.Text = "Confirm Password", .Font = SmallBoldFont, .ForeColor = Gray700, .Location = New Point(20, 120), .AutoSize = True}
        txtConfirm = New TextBox() With {.Location = New Point(20, 140), .Width = 300, .PasswordChar = "*"c}
        StyleTextBox(txtConfirm)

        lblError = CreateErrorLabel()
        lblError.Location = New Point(20, 180)
        lblError.Width = 300

        btnReset = New Button() With {.Text = "Reset Password", .Location = New Point(20, 210), .Width = 300}
        StylePrimaryButton(btnReset)
        AddHandler btnReset.Click, AddressOf btnReset_Click

        card.Controls.AddRange({lblTitle, lblP1, txtPass, lblP2, txtConfirm, lblError, btnReset})
        Me.Controls.Add(card)
    End Sub

    Private Sub btnReset_Click(sender As Object, e As EventArgs)
        lblError.Visible = False

        If txtPass.Text.Length < 8 Then
            lblError.Text = "Password must be at least 8 characters."
            lblError.Visible = True
            Return
        End If

        If txtPass.Text <> txtConfirm.Text Then
            lblError.Text = "Passwords do not match."
            lblError.Visible = True
            Return
        End If

        If AuthManager.ResetPassword(_email, txtPass.Text) Then
            MessageBox.Show("Password reset successful. You can now login.", "Success", MessageBoxButtons.OK, MessageBoxIcon.Information)
            Dim frm As New frmLogin()
            frm.Show()
            Me.Dispose()
        Else
            lblError.Text = "Failed to reset password."
            lblError.Visible = True
        End If
    End Sub
    
    Protected Overrides Sub OnFormClosed(e As FormClosedEventArgs)
        Application.Exit()
    End Sub
End Class
