Imports System.Windows.Forms

''' <summary>
''' Entry point for the ADSSU Online Voting System.
''' Launches the login form as the main application window.
''' </summary>
Module Program

    <STAThread()>
    Sub Main()
        Application.EnableVisualStyles()
        Application.SetCompatibleTextRenderingDefault(False)
        Application.Run(New frmLogin())
    End Sub

End Module
