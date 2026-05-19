Imports System.Data

''' <summary>
''' Entity class for an Election Position.
''' Maps to the 'positions' table.
''' </summary>
Public Class PositionModel
    Public Property ID As Integer
    Public Property ElectionID As Integer
    Public Property Title As String
    Public Property Description As String
    Public Property MaxVotes As Integer
    Public Property DisplayOrder As Integer
    Public Property CreatedAt As DateTime

    ' Joined data
    Public Property Candidates As New List(Of CandidateModel)

    Public Sub New()
    End Sub

    Public Sub New(row As DataRow)
        Me.ID = Convert.ToInt32(row("id"))
        Me.ElectionID = Convert.ToInt32(row("election_id"))
        Me.Title = Convert.ToString(row("title"))
        Me.Description = If(IsDBNull(row("description")), Nothing, Convert.ToString(row("description")))
        Me.MaxVotes = Convert.ToInt32(row("max_votes"))
        Me.DisplayOrder = Convert.ToInt32(row("display_order"))
        Me.CreatedAt = If(IsDBNull(row("created_at")), DateTime.MinValue, Convert.ToDateTime(row("created_at")))
    End Sub
End Class
