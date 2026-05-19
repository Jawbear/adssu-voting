Public Class ElectionManager

    Public Shared Function GetDashboardElections() As List(Of ElectionSettingModel)
        Dim all = ElectionDAL.GetActiveElections()
        Dim filtered As New List(Of ElectionSettingModel)

        ' Filter based on logged in user's program
        If SessionHelper.IsVoter() AndAlso SessionHelper.CurrentProgramID.HasValue Then
            For Each el As ElectionSettingModel In all
                If ElectionDAL.CheckProgramEligibility(el.ID, SessionHelper.CurrentProgramID.Value) Then
                    filtered.Add(el)
                End If
            Next
            Return filtered
        End If

        ' Admins see all active
        Return all
    End Function

    Public Shared Function GetBallotPositions(electionId As Integer) As List(Of PositionModel)
        Dim positions = ElectionDAL.GetPositionsByElection(electionId)
        
        ' Load candidates for each position
        For Each pos As PositionModel In positions
            pos.Candidates = CandidateDAL.GetCandidatesByPosition(pos.ID)
        Next
        
        Return positions
    End Function

End Class
