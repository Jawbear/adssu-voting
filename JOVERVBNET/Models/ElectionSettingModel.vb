Imports System.Data

''' <summary>
''' Entity class for an Election.
''' Maps to the 'elections' table.
''' </summary>
Public Class ElectionSettingModel
    Public Property ID As Integer
    Public Property Title As String
    Public Property Description As String
    Public Property StartDate As DateTime
    Public Property EndDate As DateTime
    Public Property Status As String ' pending, active, closed
    Public Property CreatedAt As DateTime

    ' Joined data
    Public Property EligiblePrograms As New List(Of Integer)

    Public Sub New()
    End Sub

    Public Sub New(row As DataRow)
        Me.ID = Convert.ToInt32(row("id"))
        Me.Title = Convert.ToString(row("title"))
        Me.Description = If(IsDBNull(row("description")), Nothing, Convert.ToString(row("description")))
        Me.StartDate = Convert.ToDateTime(row("start_date"))
        Me.EndDate = Convert.ToDateTime(row("end_date"))
        Me.Status = Convert.ToString(row("status"))
        Me.CreatedAt = If(IsDBNull(row("created_at")), DateTime.MinValue, Convert.ToDateTime(row("created_at")))
    End Sub

    Public Function IsActive() As Boolean
        Return Status = "active"
    End Function

    Public Function IsClosed() As Boolean
        Return Status = "closed"
    End Function
End Class
