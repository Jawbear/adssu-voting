Imports System.Net
Imports System.Net.Mail
Imports System.Configuration

''' <summary>
''' Handles sending OTP emails via SMTP (Gmail).
''' </summary>
Public Class EmailHelper

    Public Shared Function SendOTP(toEmail As String, fullName As String, otp As String) As Boolean
        Try
            Dim host As String = ConfigurationManager.AppSettings("SMTPHost")
            Dim port As Integer = Integer.Parse(ConfigurationManager.AppSettings("SMTPPort"))
            Dim fromEmail As String = ConfigurationManager.AppSettings("SMTPEmail")
            Dim appPassword As String = ConfigurationManager.AppSettings("SMTPPassword")

            Dim mail As New MailMessage()
            mail.From = New MailAddress(fromEmail, "ADSSU Voting System")
            mail.To.Add(toEmail)
            mail.Subject = "Your ADSSU Voting System Verification Code"
            mail.IsBodyHtml = True
            
            mail.Body = $"
                <div style='font-family: sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 10px;'>
                    <h2 style='color: #064E3B; text-align: center;'>ADSSU Online Voting System</h2>
                    <p>Hello {fullName},</p>
                    <p>Your verification code is:</p>
                    <div style='background-color: #f4f6f9; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 5px; color: #059669; border-radius: 5px;'>
                        {otp}
                    </div>
                    <p style='color: #666; font-size: 12px; margin-top: 20px;'>This code will expire in 10 minutes. Please do not share this with anyone.</p>
                </div>"

            Using smtp As New SmtpClient(host, port)
                smtp.Credentials = New NetworkCredential(fromEmail, appPassword)
                smtp.EnableSsl = True
                smtp.Send(mail)
            End Using

            Return True
        Catch ex As Exception
            ' Log error or handle it
            Console.WriteLine("Email error: " & ex.Message)
            Return False
        End Try
    End Function

    Public Shared Function GenerateOTP() As String
        Dim rnd As New Random()
        Return rnd.Next(0, 999999).ToString("D6")
    End Function

End Class
