Imports System.Drawing
Imports System.Windows.Forms

Public Class frmVerifyOTP
    Inherits Form

    Private txtOTP As TextBox
    Private btnVerify As Button
    Private lblTimer As Label
    Private lnkResend As LinkLabel
    Private lblError As Label
    Private _timer As Timer
    Private _timeLeft As Integer = 600 ' 10 mins

    Private _email As String
    Private _returnForm As Form

    Public Sub New(email As String, returnForm As Form)
        _email = email
        _returnForm = returnForm
        InitializeComponent()
    End Sub

    Private Sub InitializeComponent()
        Me.Text = "Verify Code - ADSSU Voting System"
        Me.Size = New Size(400, 450)
        Me.StartPosition = FormStartPosition.CenterScreen
        Me.BackColor = PageBackground
        
        AddHandler Me.Load, Sub(s, e) ApplyFadeIn(Me)

        Dim card As New Panel() With {.Size = New Size(340, 350), .Location = New Point(20, 30), .BackColor = Color.White}
        
        Dim lblTitle As New Label() With {.Text = "Verify Your Email", .Font = TitleFont, .ForeColor = Brand900, .Location = New Point(20, 30), .AutoSize = True}
        Dim lblDesc As New Label() With {.Text = $"We sent a 6-digit code to {_email}. Enter it below.", .Font = SmallFont, .ForeColor = Gray600, .Location = New Point(20, 60), .Size = New Size(300, 40)}

        txtOTP = New TextBox() With {.Location = New Point(20, 110), .Width = 300, .Font = New Font("Segoe UI", 18, FontStyle.Bold), .TextAlign = HorizontalAlignment.Center, .MaxLength = 6}
        StyleTextBox(txtOTP)

        lblError = CreateErrorLabel()
        lblError.Location = New Point(20, 160)
        lblError.Width = 300
        lblError.TextAlign = ContentAlignment.MiddleCenter

        btnVerify = New Button() With {.Text = "Verify Code", .Location = New Point(20, 190), .Width = 300}
        StylePrimaryButton(btnVerify)
        AddHandler btnVerify.Click, AddressOf btnVerify_Click

        lblTimer = New Label() With {.Text = "Expires in 10:00", .Font = SmallFont, .ForeColor = Gray500, .Location = New Point(20, 250), .Width = 300, .TextAlign = ContentAlignment.MiddleCenter}
        
        lnkResend = New LinkLabel() With {.Text = "Resend Code", .Font = SmallBoldFont, .LinkColor = Brand600, .Location = New Point(20, 275), .Width = 300, .TextAlign = ContentAlignment.MiddleCenter, .Visible = False}
        AddHandler lnkResend.LinkClicked, Sub(s, e)
            ' Simulation of resend
            MessageBox.Show("New code sent!")
            _timeLeft = 600
            lnkResend.Visible = False
            _timer.Start()
        End Sub

        Dim lnkBack As New LinkLabel() With {.Text = "← Back", .Font = SmallFont, .LinkColor = Gray500, .Location = New Point(20, 310), .Width = 300, .TextAlign = ContentAlignment.MiddleCenter}
        AddHandler lnkBack.LinkClicked, Sub(s, e)
            _returnForm.Show()
            Me.Close()
        End Sub

        card.Controls.AddRange({lblTitle, lblDesc, txtOTP, lblError, btnVerify, lblTimer, lnkResend, lnkBack})
        Me.Controls.Add(card)

        _timer = New Timer() With {.Interval = 1000}
        AddHandler _timer.Tick, Sub(s, e)
            _timeLeft -= 1
            Dim mins = _timeLeft \ 60
            Dim secs = _timeLeft Mod 60
            lblTimer.Text = $"Expires in {mins:D2}:{secs:D2}"
            If _timeLeft <= 0 Then
                _timer.Stop()
                lblTimer.Text = "Code expired."
                lblTimer.ForeColor = Danger
                lnkResend.Visible = True
                btnVerify.Enabled = False
            End If
        End Sub
        _timer.Start()
    End Sub

    Private Sub btnVerify_Click(sender As Object, e As EventArgs)
        lblError.Visible = False
        Dim otp = txtOTP.Text.Trim()
        
        If otp.Length <> 6 Then
            lblError.Text = "Please enter a 6-digit code."
            lblError.Visible = True
            Return
        End If

        Dim errorMsg As String = ""
        If AuthManager.VerifyOTP(_email, otp, errorMsg) Then
            _timer.Stop()
            
            ' Determine context (Registration or Reset)
            If TypeOf _returnForm Is frmRegister Then
                MessageBox.Show("Email verified! Registration complete.", "Success", MessageBoxButtons.OK, MessageBoxIcon.Information)
                Dim frm As New frmLogin()
                frm.Show()
                _returnForm.Dispose()
                Me.Dispose()
            ElseIf TypeOf _returnForm Is frmForgotPassword Then
                Dim frm As New frmResetPassword(_email)
                frm.Show()
                _returnForm.Dispose()
                Me.Dispose()
            End If
        Else
            lblError.Text = errorMsg
            lblError.Visible = True
        End If
    End Sub
End Class
