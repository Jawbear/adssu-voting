Imports System.Drawing
Imports System.Windows.Forms

Public Class frmLogin
    Inherits Form

    Private txtUsername As TextBox
    Private txtPassword As TextBox
    Private btnLogin As Button
    Private lblError As Label
    Private lnkRegister As LinkLabel
    Private lnkForgot As LinkLabel

    Public Sub New()
        InitializeComponent()
    End Sub

    Private Sub InitializeComponent()
        Me.Text = "Login - ADSSU Online Voting System"
        Me.Size = New Size(400, 500)
        Me.StartPosition = FormStartPosition.CenterScreen
        Me.FormBorderStyle = FormBorderStyle.FixedDialog
        Me.MaximizeBox = False
        Me.BackColor = PageBackground
        
        ' Fade in effect
        AddHandler Me.Load, Sub(s, e) ApplyFadeIn(Me)

        ' Main container card
        Dim card As New Panel() With {
            .Size = New Size(340, 420),
            .Location = New Point(20, 20),
            .BackColor = Color.White
        }
        
        ' Header Panel (Green gradient)
        Dim header As New Panel() With {
            .Size = New Size(card.Width, 120),
            .Location = New Point(0, 0)
        }
        AddHandler header.Paint, Sub(s, e)
            Dim rect = New Rectangle(0, 0, header.Width, header.Height)
            Using brush As New Drawing2D.LinearGradientBrush(rect, Brand700, Brand800, Drawing2D.LinearGradientMode.ForwardDiagonal)
                e.Graphics.FillRectangle(brush, rect)
            End Using
            
            Dim sf As New StringFormat() With {.Alignment = StringAlignment.Center, .LineAlignment = StringAlignment.Center}
            e.Graphics.DrawString("ADSSU", BrandTitleFont, New SolidBrush(Gold400), New Rectangle(0, 20, header.Width, 30), sf)
            e.Graphics.DrawString("Online Voting System", BodyBoldFont, Brushes.White, New Rectangle(0, 50, header.Width, 30), sf)
        End Sub
        
        ' Username Label
        Dim lblUsername As New Label() With {
            .Text = "Username", .Font = SmallBoldFont, .ForeColor = Gray700,
            .Location = New Point(20, 140), .AutoSize = True
        }
        
        txtUsername = New TextBox() With {
            .Location = New Point(20, 160),
            .Width = 300
        }
        StyleTextBox(txtUsername)

        ' Password Label
        Dim lblPassword As New Label() With {
            .Text = "Password", .Font = SmallBoldFont, .ForeColor = Gray700,
            .Location = New Point(20, 210), .AutoSize = True
        }
        
        txtPassword = New TextBox() With {
            .Location = New Point(20, 230),
            .Width = 300,
            .PasswordChar = "*"c
        }
        StyleTextBox(txtPassword)

        lblError = CreateErrorLabel()
        lblError.Location = New Point(20, 270)
        lblError.Width = 300
        lblError.TextAlign = ContentAlignment.MiddleCenter

        btnLogin = New Button() With {
            .Text = "Sign In",
            .Location = New Point(20, 300),
            .Width = 300
        }
        StylePrimaryButton(btnLogin)
        AddHandler btnLogin.Click, AddressOf btnLogin_Click

        lnkForgot = New LinkLabel() With {
            .Text = "Forgot password?",
            .Font = SmallFont,
            .LinkColor = Gray600,
            .ActiveLinkColor = Brand700,
            .Location = New Point(20, 350),
            .AutoSize = False,
            .Width = 300,
            .TextAlign = ContentAlignment.MiddleCenter,
            .LinkBehavior = LinkBehavior.HoverUnderline
        }
        AddHandler lnkForgot.LinkClicked, Sub(s, e)
            Dim frm As New frmForgotPassword()
            frm.Show()
            Me.Hide()
        End Sub

        lnkRegister = New LinkLabel() With {
            .Text = "Create new account",
            .Font = SmallBoldFont,
            .LinkColor = Brand600,
            .ActiveLinkColor = Brand800,
            .Location = New Point(20, 380),
            .AutoSize = False,
            .Width = 300,
            .TextAlign = ContentAlignment.MiddleCenter,
            .LinkBehavior = LinkBehavior.NeverUnderline
        }
        AddHandler lnkRegister.LinkClicked, Sub(s, e)
            Dim frm As New frmRegister()
            frm.Show()
            Me.Hide()
        End Sub

        card.Controls.AddRange({header, lblUsername, txtUsername, lblPassword, txtPassword, lblError, btnLogin, lnkForgot, lnkRegister})
        Me.Controls.Add(card)
        AddDropShadow(card)
        Me.AcceptButton = btnLogin
    End Sub

    Private Sub btnLogin_Click(sender As Object, e As EventArgs)
        lblError.Visible = False
        Dim errorMsg As String = ""
        
        If AuthManager.Login(txtUsername.Text.Trim(), txtPassword.Text, errorMsg) Then
            ' Route based on role
            If SessionHelper.IsAdmin() Then
                Dim frm As New frmAdminDashboard()
                frm.Show()
            Else
                Dim frm As New frmDashboard()
                frm.Show()
            End If
            Me.Hide()
        Else
            lblError.Text = errorMsg
            lblError.Visible = True
        End If
    End Sub
    
    Protected Overrides Sub OnFormClosed(e As FormClosedEventArgs)
        Application.Exit()
    End Sub
End Class
