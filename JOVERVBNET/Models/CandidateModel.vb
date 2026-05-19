Imports System.Data

''' <summary>
''' Entity class for a Candidate.
''' Maps to the 'candidates' table.
''' </summary>
Public Class CandidateModel
    Public Property ID As Integer
    Public Property PositionID As Integer
    Public Property FullName As String
    Public Property Party As String
    Public Property Platform As String
    Public Property PhotoUrl As String
    Public Property CreatedAt As DateTime

    ' Helper properties (joined)
    Public Property VoteCount As Integer = 0
    Public Property PositionName As String
    
    Public Sub New()
    End Sub

    Public Sub New(row As DataRow)
        Me.ID = Convert.ToInt32(row("id"))
        Me.PositionID = Convert.ToInt32(row("position_id"))
        Me.FullName = Convert.ToString(row("full_name"))
        Me.Party = If(IsDBNull(row("party")), Nothing, Convert.ToString(row("party")))
        Me.Platform = If(IsDBNull(row("platform")), Nothing, Convert.ToString(row("platform")))
        Me.PhotoUrl = If(IsDBNull(row("photo_url")), Nothing, Convert.ToString(row("photo_url")))
        Me.CreatedAt = If(IsDBNull(row("created_at")), DateTime.MinValue, Convert.ToDateTime(row("created_at")))

        If row.Table.Columns.Contains("vote_count") Then
            Me.VoteCount = Convert.ToInt32(row("vote_count"))
        End If
        If row.Table.Columns.Contains("position_name") Then
            Me.PositionName = Convert.ToString(row("position_name"))
        End If
    End Sub
End Class
