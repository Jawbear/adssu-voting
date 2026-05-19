Imports System.Drawing
Imports System.Windows.Forms

Public Class frmForgotPassword
    Inherits Form

    Private txtEmail As TextBox
    Private btnSend As Button
    Private lblError As Label

    Public Sub New()
        InitializeComponent()
    End Sub

    Private Sub InitializeComponent()
        Me.Text = "Forgot Password - ADSSU Voting System"
        Me.Size = New Size(400, 350)
        Me.StartPosition = FormStartPosition.CenterScreen
        Me.BackColor = PageBackground
        
        AddHandler Me.Load, Sub(s, e) ApplyFadeIn(Me)

        Dim card As New Panel() With {.Size = New Size(340, 250), .Location = New Point(20, 30), .BackColor = Color.White}
        
        Dim lblTitle As New Label() With {.Text = "Reset Password", .Font = TitleFont, .ForeColor = Brand900, .Location = New Point(20, 30), .AutoSize = True}
        Dim lblDesc As New Label() With {.Text = "Enter your school email to receive a code.", .Font = SmallFont, .ForeColor = Gray600, .Location = New Point(20, 60), .AutoSize = True}

        txtEmail = New TextBox() With {.Location = New Point(20, 90), .Width = 300}
        StyleTextBox(txtEmail)

        lblError = CreateErrorLabel()
        lblError.Location = New Point(20, 130)
        lblError.Width = 300

        btnSend = New Button() With {.Text = "Send Verification Code", .Location = New Point(20, 160), .Width = 300}
        StylePrimaryButton(btnSend)
        AddHandler btnSend.Click, AddressOf btnSend_Click

        Dim lnkBack As New LinkLabel() With {.Text = "← Back to Login", .Font = SmallBoldFont, .LinkColor = Gray600, .Location = New Point(20, 210), .Width = 300, .TextAlign = ContentAlignment.MiddleCenter}
        AddHandler lnkBack.LinkClicked, Sub(s, e)
            Dim frm As New frmLogin()
            frm.Show()
            Me.Hide()
        End Sub

        card.Controls.AddRange({lblTitle, lblDesc, txtEmail, lblError, btnSend, lnkBack})
        Me.Controls.Add(card)
    End Sub

    Private Sub btnSend_Click(sender As Object, e As EventArgs)
        lblError.Visible = False
        Dim email = txtEmail.Text.Trim()

        If Not ValidationHelper.IsValidEmailFormat(email) Then
            lblError.Text = "Invalid email format."
            lblError.Visible = True
            Return
        End If

        btnSend.Enabled = False
        btnSend.Text = "Sending..."

        Dim errorMsg As String = ""
        If AuthManager.SendPasswordResetOTP(email, errorMsg) Then
            Dim frm As New frmVerifyOTP(email, Me)
            frm.Show()
            Me.Hide()
        Else
            lblError.Text = errorMsg
            lblError.Visible = True
            btnSend.Enabled = True
            btnSend.Text = "Send Verification Code"
        End If
    End Sub
    
    Protected Overrides Sub OnFormClosed(e As FormClosedEventArgs)
        Application.Exit()
    End Sub
End Class
