Public Class ReportManager

    ''' <summary>
    ''' Gets full results (vote counts) for an election, organized by position.
    ''' </summary>
    Public Shared Function GetElectionResults(electionId As Integer) As List(Of PositionModel)
        Dim positions = ElectionDAL.GetPositionsByElection(electionId)
        
        For Each pos As PositionModel In positions
            pos.Candidates = CandidateDAL.GetCandidateResults(electionId, pos.ID)
        Next
        
        Return positions
    End Function

    ''' <summary>
    ''' Gets turnout statistics.
    ''' </summary>
    Public Shared Function GetTurnoutStats(electionId As Integer) As Tuple(Of Integer, Integer)
        Dim votesCast = VoteDAL.GetTotalVotesByElection(electionId)
        
        ' Rough estimate for eligible voters - total voters for now
        ' A more accurate one would filter by program_id using CheckProgramEligibility
        Dim allVoters = UserDAL.GetAllVoters()
        Dim eligibleCount As Integer = 0
        
        For Each v As UserModel In allVoters
            If v.ProgramID.HasValue AndAlso ElectionDAL.CheckProgramEligibility(electionId, v.ProgramID.Value) Then
                eligibleCount += 1
            ElseIf Not v.ProgramID.HasValue Then
                eligibleCount += 1 ' Open to all
            End If
        Next
        
        Return New Tuple(Of Integer, Integer)(votesCast, eligibleCount)
    End Function

End Class
