Imports System.Drawing
Imports System.Windows.Forms
Imports System.Data

Public Class frmRegister
    Inherits Form

    Private txtFullName As TextBox
    Private txtStudentID As TextBox
    Private txtEmail As TextBox
    Private cmbProgram As ComboBox
    Private txtUsername As TextBox
    Private txtPassword As TextBox
    Private btnRegister As Button
    Private lnkBack As LinkLabel
    Private lblError As Label
    
    Private _programs As DataTable

    Public Sub New()
        InitializeComponent()
        LoadPrograms()
    End Sub

    Private Sub InitializeComponent()
        Me.Text = "Register - ADSSU Online Voting System"
        Me.Size = New Size(450, 650)
        Me.StartPosition = FormStartPosition.CenterScreen
        Me.FormBorderStyle = FormBorderStyle.FixedDialog
        Me.MaximizeBox = False
        Me.BackColor = PageBackground
        
        AddHandler Me.Load, Sub(s, e) ApplyFadeIn(Me)

        Dim card As New Panel() With {
            .Size = New Size(390, 580),
            .Location = New Point(20, 15),
            .BackColor = Color.White
        }
        
        Dim lblTitle As New Label() With {
            .Text = "Voter Registration", .Font = TitleFont, .ForeColor = Brand900,
            .Location = New Point(20, 20), .AutoSize = True
        }
        
        Dim lblInfo As New Label() With {
            .Text = "Only @adssu.edu.ph institutional emails are allowed.", 
            .Font = SmallFont, .ForeColor = Gray500,
            .Location = New Point(20, 50), .AutoSize = True
        }

        Dim y As Integer = 80
        
        ' Full Name
        Dim lblName As New Label() With {.Text = "Full Name", .Font = SmallBoldFont, .ForeColor = Gray700, .Location = New Point(20, y), .AutoSize = True}
        y += 20
        txtFullName = New TextBox() With {.Location = New Point(20, y), .Width = 350}
        StyleTextBox(txtFullName)
        y += 50
        
        ' Student ID
        Dim lblSID As New Label() With {.Text = "Student ID (Optional)", .Font = SmallBoldFont, .ForeColor = Gray700, .Location = New Point(20, y), .AutoSize = True}
        y += 20
        txtStudentID = New TextBox() With {.Location = New Point(20, y), .Width = 350}
        StyleTextBox(txtStudentID)
        y += 50
        
        ' Email
        Dim lblEmail As New Label() With {.Text = "School Email", .Font = SmallBoldFont, .ForeColor = Gray700, .Location = New Point(20, y), .AutoSize = True}
        y += 20
        txtEmail = New TextBox() With {.Location = New Point(20, y), .Width = 350}
        StyleTextBox(txtEmail)
        y += 50

        ' Program
        Dim lblProg As New Label() With {.Text = "Program / Course", .Font = SmallBoldFont, .ForeColor = Gray700, .Location = New Point(20, y), .AutoSize = True}
        y += 20
        cmbProgram = New ComboBox() With {.Location = New Point(20, y), .Width = 350}
        StyleComboBox(cmbProgram)
        y += 50

        ' Username
        Dim lblUser As New Label() With {.Text = "Username", .Font = SmallBoldFont, .ForeColor = Gray700, .Location = New Point(20, y), .AutoSize = True}
        y += 20
        txtUsername = New TextBox() With {.Location = New Point(20, y), .Width = 350}
        StyleTextBox(txtUsername)
        y += 50

        ' Password
        Dim lblPass As New Label() With {.Text = "Password", .Font = SmallBoldFont, .ForeColor = Gray700, .Location = New Point(20, y), .AutoSize = True}
        y += 20
        txtPassword = New TextBox() With {.Location = New Point(20, y), .Width = 350, .PasswordChar = "*"c}
        StyleTextBox(txtPassword)
        y += 50
        
        lblError = CreateErrorLabel()
        lblError.Location = New Point(20, y)
        lblError.Width = 350
        lblError.TextAlign = ContentAlignment.MiddleCenter
        y += 20

        btnRegister = New Button() With {.Text = "Complete Registration", .Location = New Point(20, y), .Width = 350}
        StylePrimaryButton(btnRegister)
        AddHandler btnRegister.Click, AddressOf btnRegister_Click
        y += 55

        lnkBack = New LinkLabel() With {
            .Text = "← Back to Login", .Font = SmallBoldFont, .LinkColor = Gray600,
            .Location = New Point(20, y), .AutoSize = False, .Width = 350, .TextAlign = ContentAlignment.MiddleCenter,
            .LinkBehavior = LinkBehavior.HoverUnderline
        }
        AddHandler lnkBack.LinkClicked, Sub(s, e)
            Dim frm As New frmLogin()
            frm.Show()
            Me.Hide()
        End Sub

        card.Controls.AddRange({lblTitle, lblInfo, lblName, txtFullName, lblSID, txtStudentID, 
                              lblEmail, txtEmail, lblProg, cmbProgram, lblUser, txtUsername, 
                              lblPass, txtPassword, lblError, btnRegister, lnkBack})
        Me.Controls.Add(card)
        AddDropShadow(card)
    End Sub

    Private Sub LoadPrograms()
        ' Fetch from DB
        Dim query As String = "SELECT id, CONCAT(abbreviation, ' - ', name) as display_name FROM programs ORDER BY college, name"
        _programs = DatabaseHelper.FillDataTable(query)
        
        cmbProgram.DisplayMember = "display_name"
        cmbProgram.ValueMember = "id"
        cmbProgram.DataSource = _programs
    End Sub

    Private Sub btnRegister_Click(sender As Object, e As EventArgs)
        lblError.Visible = False

        ' Basic validation
        If String.IsNullOrWhiteSpace(txtFullName.Text) OrElse String.IsNullOrWhiteSpace(txtEmail.Text) OrElse String.IsNullOrWhiteSpace(txtUsername.Text) OrElse String.IsNullOrWhiteSpace(txtPassword.Text) Then
            lblError.Text = "All required fields must be filled."
            lblError.Visible = True
            Return
        End If

        Dim newUser As New UserModel() With {
            .FullName = txtFullName.Text.Trim(),
            .StudentID = txtStudentID.Text.Trim(),
            .Email = txtEmail.Text.Trim(),
            .Username = txtUsername.Text.Trim(),
            .Password = txtPassword.Text,
            .ProgramID = Convert.ToInt32(cmbProgram.SelectedValue)
        }

        Dim errorMsg As String = ""
        If AuthManager.Register(newUser, errorMsg) Then
            MessageBox.Show("Registration successful! You can now log in.", "Success", MessageBoxButtons.OK, MessageBoxIcon.Information)
            Dim frm As New frmLogin()
            frm.Show()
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
