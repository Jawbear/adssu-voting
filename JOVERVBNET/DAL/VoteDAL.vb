Imports MySql.Data.MySqlClient
Imports System.Data

Public Class VoteDAL

    Public Shared Function HasVoted(voterId As Integer, electionId As Integer) As Boolean
        Dim query As String = "SELECT COUNT(*) FROM votes WHERE voter_id = @vId AND election_id = @eId"
        Dim prm As New Dictionary(Of String, Object) From {{"@vId", voterId}, {"@eId", electionId}}
        Dim count As Integer = Convert.ToInt32(DatabaseHelper.ExecuteScalar(query, prm))
        Return count > 0
    End Function

    ''' <summary>
    ''' Transactional insert of multiple votes.
    ''' </summary>
    Public Shared Function CastVotes(votes As List(Of VoteModel)) As Boolean
        Using conn As MySqlConnection = DatabaseHelper.GetConnection()
            conn.Open()
            Using txn = conn.BeginTransaction()
                Try
                    Dim query As String = "INSERT INTO votes (voter_id, election_id, position_id, candidate_id) VALUES (@v, @e, @p, @c)"
                    For Each v As VoteModel In votes
                        Using cmd As New MySqlCommand(query, conn, txn)
                            cmd.Parameters.AddWithValue("@v", v.VoterID)
                            cmd.Parameters.AddWithValue("@e", v.ElectionID)
                            cmd.Parameters.AddWithValue("@p", v.PositionID)
                            cmd.Parameters.AddWithValue("@c", v.CandidateID)
                            cmd.ExecuteNonQuery()
                        End Using
                    Next
                    txn.Commit()
                    Return True
                Catch ex As Exception
                    txn.Rollback()
                    Console.WriteLine("Voting transaction failed: " & ex.Message)
                    Return False
                End Try
            End Using
        End Using
    End Function
    
    Public Shared Function GetTotalVotesByElection(electionId As Integer) As Integer
        ' Number of distinct voters who voted in this election
        Dim query As String = "SELECT COUNT(DISTINCT voter_id) FROM votes WHERE election_id = @eId"
        Dim prm As New Dictionary(Of String, Object) From {{"@eId", electionId}}
        Return Convert.ToInt32(DatabaseHelper.ExecuteScalar(query, prm))
    End Function
End Class
