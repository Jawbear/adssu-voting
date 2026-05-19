Imports System.Data

Public Class CandidateDAL

    Public Shared Function GetCandidatesByPosition(positionId As Integer) As List(Of CandidateModel)
        Dim query As String = "SELECT * FROM candidates WHERE position_id = @positionId"
        Dim prm As New Dictionary(Of String, Object) From {{"@positionId", positionId}}
        Dim dt As DataTable = DatabaseHelper.FillDataTable(query, prm)
        Dim list As New List(Of CandidateModel)
        For Each row As DataRow In dt.Rows
            list.Add(New CandidateModel(row))
        Next
        Return list
    End Function

    Public Shared Function GetCandidateResults(electionId As Integer, positionId As Integer) As List(Of CandidateModel)
        Dim query As String = "SELECT c.*, (SELECT COUNT(*) FROM votes v WHERE v.candidate_id = c.id AND v.election_id = @electionId) as vote_count FROM candidates c WHERE c.position_id = @positionId ORDER BY vote_count DESC"
        Dim prm As New Dictionary(Of String, Object) From {
            {"@electionId", electionId},
            {"@positionId", positionId}
        }
        Dim dt As DataTable = DatabaseHelper.FillDataTable(query, prm)
        Dim list As New List(Of CandidateModel)
        For Each row As DataRow In dt.Rows
            list.Add(New CandidateModel(row))
        Next
        Return list
    End Function

    Public Shared Function InsertCandidate(c As CandidateModel) As Integer
        Dim query As String = "INSERT INTO candidates (position_id, full_name, party, platform, photo_url) VALUES (@pos, @name, @party, @plat, @photo)"
        Dim prm As New Dictionary(Of String, Object) From {
            {"@pos", c.PositionID},
            {"@name", c.FullName},
            {"@party", If(String.IsNullOrEmpty(c.Party), DBNull.Value, c.Party)},
            {"@plat", If(String.IsNullOrEmpty(c.Platform), DBNull.Value, c.Platform)},
            {"@photo", If(String.IsNullOrEmpty(c.PhotoUrl), DBNull.Value, c.PhotoUrl)}
        }
        Return DatabaseHelper.ExecuteNonQuery(query, prm)
    End Function
End Class
