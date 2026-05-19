Public Class AuditDAL

    Public Shared Sub Log(userId As Integer, action As String, details As String)
        Try
            Dim query As String = "INSERT INTO audit_log (user_id, action, details) VALUES (@u, @a, @d)"
            Dim prm As New Dictionary(Of String, Object) From {
                {"@u", userId},
                {"@a", action},
                {"@d", details}
            }
            DatabaseHelper.ExecuteNonQuery(query, prm)
        Catch ex As Exception
            ' Don't let audit log failures crash the application
            Console.WriteLine("Audit Log Failed: " & ex.Message)
        End Try
    End Sub

End Class
