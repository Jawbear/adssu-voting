Imports System.Data

''' <summary>
''' Entity class for a Vote.
''' Maps to the 'votes' table.
''' </summary>
Public Class VoteModel
    Public Property ID As Integer
    Public Property VoterID As Integer
    Public Property ElectionID As Integer
    Public Property PositionID As Integer
    Public Property CandidateID As Integer
    Public Property VotedAt As DateTime

    Public Sub New()
    End Sub

    Public Sub New(row As DataRow)
        Me.ID = Convert.ToInt32(row("id"))
        Me.VoterID = Convert.ToInt32(row("voter_id"))
        Me.ElectionID = Convert.ToInt32(row("election_id"))
        Me.PositionID = Convert.ToInt32(row("position_id"))
        Me.CandidateID = Convert.ToInt32(row("candidate_id"))
        Me.VotedAt = If(IsDBNull(row("voted_at")), DateTime.MinValue, Convert.ToDateTime(row("voted_at")))
    End Sub
End Class
