''' <summary>
''' Global session manager holding the current logged-in user's state.
''' </summary>
Public Module SessionHelper

    Public CurrentUserID As Integer
    Public CurrentUsername As String
    Public CurrentFullName As String
    Public CurrentRole As String       ' "super_admin", "admin", "voter"
    Public CurrentProgramID As Integer?
    Public CurrentProgramName As String

    Public Sub ClearSession()
        CurrentUserID = 0
        CurrentUsername = String.Empty
        CurrentFullName = String.Empty
        CurrentRole = String.Empty
        CurrentProgramID = Nothing
        CurrentProgramName = String.Empty
    End Sub

    Public Function IsAdmin() As Boolean
        Return CurrentRole = "admin" OrElse CurrentRole = "super_admin"
    End Function

    Public Function IsSuperAdmin() As Boolean
        Return CurrentRole = "super_admin"
    End Function

    Public Function IsVoter() As Boolean
        Return CurrentRole = "voter"
    End Function

End Module
