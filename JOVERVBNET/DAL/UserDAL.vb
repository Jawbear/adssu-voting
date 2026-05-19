Imports System.Data

Public Class UserDAL

    Public Shared Function GetUserByUsername(username As String) As UserModel
        Dim query As String = "SELECT u.*, p.name as program_name FROM users u LEFT JOIN programs p ON u.program_id = p.id WHERE u.username = @username"
        Dim prm As New Dictionary(Of String, Object) From {{"@username", username}}
        Dim dt As DataTable = DatabaseHelper.FillDataTable(query, prm)
        If dt.Rows.Count > 0 Then Return New UserModel(dt.Rows(0))
        Return Nothing
    End Function

    Public Shared Function GetUserByEmail(email As String) As UserModel
        Dim query As String = "SELECT u.*, p.name as program_name FROM users u LEFT JOIN programs p ON u.program_id = p.id WHERE u.email = @email"
        Dim prm As New Dictionary(Of String, Object) From {{"@email", email}}
        Dim dt As DataTable = DatabaseHelper.FillDataTable(query, prm)
        If dt.Rows.Count > 0 Then Return New UserModel(dt.Rows(0))
        Return Nothing
    End Function
    
    Public Shared Function InsertUser(user As UserModel) As Integer
        Dim query As String = "INSERT INTO users (username, password, full_name, email, student_id, program_id, role, status) VALUES (@username, @password, @full_name, @email, @student_id, @program_id, @role, @status)"
        Dim prm As New Dictionary(Of String, Object) From {
            {"@username", user.Username},
            {"@password", user.Password},
            {"@full_name", user.FullName},
            {"@email", user.Email},
            {"@student_id", If(String.IsNullOrEmpty(user.StudentID), DBNull.Value, user.StudentID)},
            {"@program_id", If(user.ProgramID.HasValue, user.ProgramID.Value, DBNull.Value)},
            {"@role", user.Role},
            {"@status", user.Status}
        }
        Return DatabaseHelper.ExecuteNonQuery(query, prm)
    End Function

    Public Shared Function UpdatePassword(userId As Integer, newPasswordHash As String) As Integer
        Dim query As String = "UPDATE users SET password = @password WHERE id = @id"
        Dim prm As New Dictionary(Of String, Object) From {{"@password", newPasswordHash}, {"@id", userId}}
        Return DatabaseHelper.ExecuteNonQuery(query, prm)
    End Function

    Public Shared Function GetAllVoters() As List(Of UserModel)
        Dim query As String = "SELECT u.*, p.name as program_name FROM users u LEFT JOIN programs p ON u.program_id = p.id WHERE role = 'voter'"
        Dim dt As DataTable = DatabaseHelper.FillDataTable(query)
        Dim list As New List(Of UserModel)
        For Each row As DataRow In dt.Rows
            list.Add(New UserModel(row))
        Next
        Return list
    End Function
End Class
