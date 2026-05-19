Imports System.Configuration

Public Class AuthManager

    ''' <summary>
    ''' Attempts to log in a user and establishes the session.
    ''' </summary>
    Public Shared Function Login(username As String, password As String, ByRef errorMessage As String) As Boolean
        If String.IsNullOrEmpty(username) OrElse String.IsNullOrEmpty(password) Then
            errorMessage = "Username and password are required."
            Return False
        End If

        Dim user As UserModel = UserDAL.GetUserByUsername(username)
        If user Is Nothing Then
            errorMessage = "Invalid username or password."
            Return False
        End If

        If user.Status = "inactive" Then
            errorMessage = "This account has been deactivated."
            Return False
        End If

        If PasswordHelper.VerifyPassword(password, user.Password) Then
            ' Set Session
            SessionHelper.CurrentUserID = user.ID
            SessionHelper.CurrentUsername = user.Username
            SessionHelper.CurrentFullName = user.FullName
            SessionHelper.CurrentRole = user.Role
            SessionHelper.CurrentProgramID = user.ProgramID
            SessionHelper.CurrentProgramName = user.ProgramName

            AuditDAL.Log(user.ID, "Login", "User logged into desktop application.")
            Return True
        Else
            errorMessage = "Invalid username or password."
            Return False
        End If
    End Function

    ''' <summary>
    ''' Handles voter registration validation and creation.
    ''' </summary>
    Public Shared Function Register(user As UserModel, ByRef errorMessage As String) As Boolean
        If Not ValidationHelper.IsValidEmailDomain(user.Email) Then
            Dim allowed As String = ConfigurationManager.AppSettings("AllowedDomain")
            errorMessage = $"Only institutional emails ending in @{allowed} are allowed."
            Return False
        End If

        If UserDAL.GetUserByUsername(user.Username) IsNot Nothing Then
            errorMessage = "Username is already taken."
            Return False
        End If

        If UserDAL.GetUserByEmail(user.Email) IsNot Nothing Then
            errorMessage = "Email is already registered."
            Return False
        End If

        user.Password = PasswordHelper.HashPassword(user.Password)
        user.Role = "voter"
        user.Status = "active"

        Dim result As Integer = UserDAL.InsertUser(user)
        If result > 0 Then
            ' Get inserted ID and log
            Dim insertedUser = UserDAL.GetUserByUsername(user.Username)
            If insertedUser IsNot Nothing Then
                AuditDAL.Log(insertedUser.ID, "Register", "New voter account created.")
            End If
            Return True
        End If
        
        errorMessage = "Registration failed due to a database error."
        Return False
    End Function

    ''' <summary>
    ''' Generates and sends OTP for password reset.
    ''' </summary>
    Public Shared Function SendPasswordResetOTP(email As String, ByRef errorMessage As String) As Boolean
        Dim user = UserDAL.GetUserByEmail(email)
        If user Is Nothing Then
            errorMessage = "No account found with that email address."
            Return False
        End If

        Dim otp As String = EmailHelper.GenerateOTP()
        
        ' Store OTP in DB (Needs OTP DAL/table implementation, simulating for now)
        Dim query As String = "INSERT INTO otp_verifications (email, otp, form_data, expires_at) VALUES (@e, @o, @f, DATE_ADD(NOW(), INTERVAL 10 MINUTE))"
        Dim prm As New Dictionary(Of String, Object) From {
            {"@e", email},
            {"@o", otp},
            {"@f", "password_reset"}
        }
        DatabaseHelper.ExecuteNonQuery(query, prm)

        If Not EmailHelper.SendOTP(email, user.FullName, otp) Then
            errorMessage = "Failed to send email. Please check your internet connection."
            Return False
        End If

        Return True
    End Function

    ''' <summary>
    ''' Verifies OTP from database.
    ''' </summary>
    Public Shared Function VerifyOTP(email As String, otp As String, ByRef errorMessage As String) As Boolean
        Dim query As String = "SELECT otp, expires_at FROM otp_verifications WHERE email = @e ORDER BY id DESC LIMIT 1"
        Dim prm As New Dictionary(Of String, Object) From {{"@e", email}}
        Dim dt = DatabaseHelper.FillDataTable(query, prm)

        If dt.Rows.Count = 0 Then
            errorMessage = "No verification code found."
            Return False
        End If

        Dim recordOtp As String = dt.Rows(0)("otp").ToString()
        Dim expiresAt As DateTime = Convert.ToDateTime(dt.Rows(0)("expires_at"))

        If DateTime.Now > expiresAt Then
            errorMessage = "Verification code has expired."
            Return False
        End If

        If recordOtp <> otp Then
            errorMessage = "Invalid verification code."
            Return False
        End If

        Return True
    End Function
    
    ''' <summary>
    ''' Resets the password.
    ''' </summary>
    Public Shared Function ResetPassword(email As String, newPassword As String) As Boolean
        Dim user = UserDAL.GetUserByEmail(email)
        If user Is Nothing Then Return False
        
        Dim hashed = PasswordHelper.HashPassword(newPassword)
        Dim result = UserDAL.UpdatePassword(user.ID, hashed)
        
        If result > 0 Then
            AuditDAL.Log(user.ID, "Password Reset", "User reset their password via OTP.")
            Return True
        End If
        Return False
    End Function
End Class
