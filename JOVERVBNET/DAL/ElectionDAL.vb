Imports System.Data

Public Class ElectionDAL

    Public Shared Function GetActiveElections() As List(Of ElectionSettingModel)
        Dim query As String = "SELECT * FROM elections WHERE status = 'active'"
        Dim dt As DataTable = DatabaseHelper.FillDataTable(query)
        Dim list As New List(Of ElectionSettingModel)
        For Each row As DataRow In dt.Rows
            list.Add(New ElectionSettingModel(row))
        Next
        Return list
    End Function
    
    Public Shared Function GetAllElections() As List(Of ElectionSettingModel)
        Dim query As String = "SELECT * FROM elections ORDER BY created_at DESC"
        Dim dt As DataTable = DatabaseHelper.FillDataTable(query)
        Dim list As New List(Of ElectionSettingModel)
        For Each row As DataRow In dt.Rows
            list.Add(New ElectionSettingModel(row))
        Next
        Return list
    End Function

    Public Shared Function GetPositionsByElection(electionId As Integer) As List(Of PositionModel)
        Dim query As String = "SELECT * FROM positions WHERE election_id = @eId ORDER BY display_order ASC"
        Dim prm As New Dictionary(Of String, Object) From {{"@eId", electionId}}
        Dim dt As DataTable = DatabaseHelper.FillDataTable(query, prm)
        Dim list As New List(Of PositionModel)
        For Each row As DataRow In dt.Rows
            list.Add(New PositionModel(row))
        Next
        Return list
    End Function

    Public Shared Function CheckProgramEligibility(electionId As Integer, programId As Integer) As Boolean
        ' 1. Check if election has any specific programs assigned
        Dim countQuery As String = "SELECT COUNT(*) FROM election_program WHERE election_id = @eId"
        Dim prm As New Dictionary(Of String, Object) From {{"@eId", electionId}}
        Dim count As Integer = Convert.ToInt32(DatabaseHelper.ExecuteScalar(countQuery, prm))
        
        If count = 0 Then Return True ' Open to all programs

        ' 2. Check if the specific program is assigned
        Dim checkQuery As String = "SELECT COUNT(*) FROM election_program WHERE election_id = @eId AND program_id = @pId"
        prm.Add("@pId", programId)
        Dim match As Integer = Convert.ToInt32(DatabaseHelper.ExecuteScalar(checkQuery, prm))
        Return match > 0
    End Function
End Class
