Public Class VotingManager

    ''' <summary>
    ''' Validates if the current user can vote in the specified election.
    ''' </summary>
    Public Shared Function CanVote(electionId As Integer, ByRef errorMessage As String) As Boolean
        ' 1. Check if election is active
        Dim elections = ElectionDAL.GetActiveElections()
        Dim election = elections.FirstOrDefault(Function(e) e.ID = electionId)
        If election Is Nothing Then
            errorMessage = "This election is not currently active."
            Return False
        End If

        ' 2. Check if already voted
        If VoteDAL.HasVoted(SessionHelper.CurrentUserID, electionId) Then
            errorMessage = "You have already cast your vote in this election."
            Return False
        End If

        ' 3. Check program eligibility
        If SessionHelper.CurrentProgramID.HasValue Then
            If Not ElectionDAL.CheckProgramEligibility(electionId, SessionHelper.CurrentProgramID.Value) Then
                errorMessage = "Your academic program is not eligible for this election."
                Return False
            End If
        End If

        Return True
    End Function

    ''' <summary>
    ''' Submits the cast votes transactionally.
    ''' </summary>
    Public Shared Function SubmitVotes(votes As List(Of VoteModel), ByRef errorMessage As String) As Boolean
        If votes Is Nothing OrElse votes.Count = 0 Then
            errorMessage = "No votes to submit."
            Return False
        End If

        Dim electionId = votes(0).ElectionID

        ' Re-validate before submission
        If Not CanVote(electionId, errorMessage) Then
            Return False
        End If

        ' Execute transaction
        If VoteDAL.CastVotes(votes) Then
            AuditDAL.Log(SessionHelper.CurrentUserID, "Cast Vote", $"Voted in Election ID {electionId}")
            Return True
        Else
            errorMessage = "A database error occurred while submitting your vote. Please try again."
            Return False
        End If
    End Function

End Class
