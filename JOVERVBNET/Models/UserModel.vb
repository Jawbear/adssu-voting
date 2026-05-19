Imports System.Data

''' <summary>
''' Entity class for a User in the system.
''' Maps to the 'users' table.
''' </summary>
Public Class UserModel
    Public Property ID As Integer
    Public Property Username As String
    Public Property Password As String
    Public Property FullName As String
    Public Property Email As String
    Public Property StudentID As String
    Public Property ProgramID As Integer?
    Public Property Role As String       ' super_admin, admin, voter
    Public Property Status As String     ' active, inactive
    Public Property CreatedAt As DateTime

    ' Navigational/Helper properties
    Public Property ProgramName As String ' Joined from programs table

    Public Sub New()
    End Sub

    Public Sub New(row As DataRow)
        Me.ID = Convert.ToInt32(row("id"))
        Me.Username = Convert.ToString(row("username"))
        Me.Password = Convert.ToString(row("password"))
        Me.FullName = Convert.ToString(row("full_name"))
        Me.Email = Convert.ToString(row("email"))
        Me.StudentID = If(IsDBNull(row("student_id")), Nothing, Convert.ToString(row("student_id")))
        Me.ProgramID = If(IsDBNull(row("program_id")), CType(Nothing, Integer?), Convert.ToInt32(row("program_id")))
        Me.Role = Convert.ToString(row("role"))
        Me.Status = Convert.ToString(row("status"))
        Me.CreatedAt = If(IsDBNull(row("created_at")), DateTime.MinValue, Convert.ToDateTime(row("created_at")))
        
        If row.Table.Columns.Contains("program_name") Then
            Me.ProgramName = If(IsDBNull(row("program_name")), Nothing, Convert.ToString(row("program_name")))
        End If
    End Sub
End Class
