Imports System.Text.RegularExpressions
Imports System.Configuration

''' <summary>
''' Common validation logic.
''' </summary>
Public Class ValidationHelper

    Public Shared Function IsValidEmailDomain(email As String) As Boolean
        Dim allowedDomain As String = ConfigurationManager.AppSettings("AllowedDomain")
        If String.IsNullOrEmpty(allowedDomain) Then allowedDomain = "adssu.edu.ph"
        
        If Not email.Contains("@") Then Return False
        Dim parts As String() = email.Split("@"c)
        Return parts(1).ToLower() = allowedDomain.ToLower()
    End Function

    Public Shared Function IsValidEmailFormat(email As String) As Boolean
        Dim regex As New Regex("^[^@\s]+@[^@\s]+\.[^@\s]+$")
        Return regex.IsMatch(email)
    End Function

    Public Shared Function IsValidStudentID(id As String) As Boolean
        ' Checks if it matches 'M-' followed by numbers, or is just numeric
        If String.IsNullOrEmpty(id) Then Return True ' Optional field
        Dim regex As New Regex("^([mM]-)?[0-9]+$")
        Return regex.IsMatch(id)
    End Function

End Class
