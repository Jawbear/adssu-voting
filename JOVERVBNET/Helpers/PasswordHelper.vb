Imports System.Security.Cryptography
Imports System.Text

''' <summary>
''' Password hashing and strength validation.
''' Uses SHA256 as a fallback until BCrypt.Net-Next NuGet is installed.
''' Also handles legacy plain-text passwords for dev testing.
''' </summary>
Public Class PasswordHelper

    ''' <summary>
    ''' Hashes a password using SHA256 (fallback).
    ''' Replace this with BCrypt.Net.BCrypt.HashPassword once NuGet is added.
    ''' </summary>
    Public Shared Function HashPassword(password As String) As String
        Using sha256 As SHA256 = SHA256.Create()
            Dim bytes As Byte() = sha256.ComputeHash(Encoding.UTF8.GetBytes(password))
            Dim builder As New StringBuilder()
            For i As Integer = 0 To bytes.Length - 1
                builder.Append(bytes(i).ToString("x2"))
            Next
            Return builder.ToString()
        End Using
    End Function

    ''' <summary>
    ''' Verifies a password. Handles BCrypt (Laravel default), SHA256 fallback, and plain text.
    ''' </summary>
    Public Shared Function VerifyPassword(password As String, hash As String) As Boolean
        ' 1. Check if it's plain text (for seeded dev accounts like admin123)
        If password = hash Then Return True

        ' 2. Check SHA256 fallback
        If HashPassword(password) = hash Then Return True

        ' 3. Handle true BCrypt hashes from the Laravel seed (e.g. $2y$10$...)
        Try
            Return BCrypt.Net.BCrypt.Verify(password, hash)
        Catch ex As Exception
            Return False
        End Try
    End Function

    ''' <summary>
    ''' Returns a score from 0-4 for password strength.
    ''' </summary>
    Public Shared Function GetPasswordStrength(password As String) As Integer
        Dim score As Integer = 0
        If String.IsNullOrEmpty(password) Then Return 0
        If password.Length >= 8 Then score += 1
        If password.Any(Function(c) Char.IsUpper(c)) Then score += 1
        If password.Any(Function(c) Char.IsDigit(c)) Then score += 1
        If password.Any(Function(c) Not Char.IsLetterOrDigit(c)) Then score += 1
        Return score
    End Function

End Class
