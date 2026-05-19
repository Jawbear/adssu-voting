Imports System.Drawing
Imports System.Drawing.Drawing2D
Imports System.Windows.Forms

''' <summary>
''' Centralized design system matching the Laravel ADSSU Online Voting System UI.
''' Provides colors, fonts, and helper methods for consistent theming across all forms.
''' </summary>
Public Module DesignSystem

    ' ══════════════════════════════════════════════════════════
    ' BRAND COLORS — matches Laravel Tailwind config
    ' ══════════════════════════════════════════════════════════
    Public ReadOnly Brand50 As Color = ColorTranslator.FromHtml("#ECFDF5")
    Public ReadOnly Brand100 As Color = ColorTranslator.FromHtml("#D1FAE5")
    Public ReadOnly Brand200 As Color = ColorTranslator.FromHtml("#A7F3D0")
    Public ReadOnly Brand400 As Color = ColorTranslator.FromHtml("#34D399")
    Public ReadOnly Brand500 As Color = ColorTranslator.FromHtml("#10B981")
    Public ReadOnly Brand600 As Color = ColorTranslator.FromHtml("#059669")
    Public ReadOnly Brand700 As Color = ColorTranslator.FromHtml("#047857")
    Public ReadOnly Brand800 As Color = ColorTranslator.FromHtml("#065F46")
    Public ReadOnly Brand900 As Color = ColorTranslator.FromHtml("#064E3B")

    Public ReadOnly Gold400 As Color = ColorTranslator.FromHtml("#FBBF24")
    Public ReadOnly Gold500 As Color = ColorTranslator.FromHtml("#F59E0B")
    Public ReadOnly Gold600 As Color = ColorTranslator.FromHtml("#D97706")

    Public ReadOnly Danger As Color = ColorTranslator.FromHtml("#EF4444")
    Public ReadOnly DangerDark As Color = ColorTranslator.FromHtml("#DC2626")
    Public ReadOnly Warning As Color = ColorTranslator.FromHtml("#F59E0B")
    Public ReadOnly Info As Color = ColorTranslator.FromHtml("#3B82F6")

    Public ReadOnly Gray50 As Color = ColorTranslator.FromHtml("#F9FAFB")
    Public ReadOnly Gray100 As Color = ColorTranslator.FromHtml("#F3F4F6")
    Public ReadOnly Gray200 As Color = ColorTranslator.FromHtml("#E5E7EB")
    Public ReadOnly Gray300 As Color = ColorTranslator.FromHtml("#D1D5DB")
    Public ReadOnly Gray400 As Color = ColorTranslator.FromHtml("#9CA3AF")
    Public ReadOnly Gray500 As Color = ColorTranslator.FromHtml("#6B7280")
    Public ReadOnly Gray600 As Color = ColorTranslator.FromHtml("#4B5563")
    Public ReadOnly Gray700 As Color = ColorTranslator.FromHtml("#374151")
    Public ReadOnly Gray800 As Color = ColorTranslator.FromHtml("#1F2937")
    Public ReadOnly Gray900 As Color = ColorTranslator.FromHtml("#111827")

    Public ReadOnly CardWhite As Color = Color.FromArgb(250, 250, 250)
    Public ReadOnly PageBackground As Color = ColorTranslator.FromHtml("#F4F6F9")

    ' ══════════════════════════════════════════════════════════
    ' FONTS
    ' ══════════════════════════════════════════════════════════
    Public ReadOnly HeaderFont As New Font("Segoe UI", 18.0F, FontStyle.Bold)
    Public ReadOnly SubHeaderFont As New Font("Segoe UI", 14.0F, FontStyle.Bold)
    Public ReadOnly TitleFont As New Font("Segoe UI", 12.0F, FontStyle.Bold)
    Public ReadOnly BodyFont As New Font("Segoe UI", 10.0F, FontStyle.Regular)
    Public ReadOnly BodyBoldFont As New Font("Segoe UI", 10.0F, FontStyle.Bold)
    Public ReadOnly SmallFont As New Font("Segoe UI", 9.0F, FontStyle.Regular)
    Public ReadOnly SmallBoldFont As New Font("Segoe UI", 9.0F, FontStyle.Bold)
    Public ReadOnly BrandTitleFont As New Font("Segoe UI", 14.0F, FontStyle.Bold)
    Public ReadOnly ButtonFont As New Font("Segoe UI", 10.0F, FontStyle.Bold)
    Public ReadOnly InputFont As New Font("Segoe UI", 10.0F, FontStyle.Regular)

    ' ══════════════════════════════════════════════════════════
    ' UI HELPERS
    ' ══════════════════════════════════════════════════════════

    ''' <summary>
    ''' Creates a rounded rectangle GraphicsPath for custom-drawn panels.
    ''' </summary>
    Public Function RoundedRect(bounds As Rectangle, radius As Integer) As GraphicsPath
        Dim path As New GraphicsPath()
        Dim d As Integer = radius * 2
        If d > bounds.Width Then d = bounds.Width
        If d > bounds.Height Then d = bounds.Height
        path.AddArc(bounds.X, bounds.Y, d, d, 180, 90)
        path.AddArc(bounds.Right - d, bounds.Y, d, d, 270, 90)
        path.AddArc(bounds.Right - d, bounds.Bottom - d, d, d, 0, 90)
        path.AddArc(bounds.X, bounds.Bottom - d, d, d, 90, 90)
        path.CloseFigure()
        Return path
    End Function

    ''' <summary>
    ''' Styles a button with brand green gradient, white text, rounded corners.
    ''' </summary>
    Public Sub StylePrimaryButton(btn As Button)
        btn.FlatStyle = FlatStyle.Flat
        btn.FlatAppearance.BorderSize = 0
        btn.BackColor = Brand600
        btn.ForeColor = Color.White
        btn.Font = ButtonFont
        btn.Cursor = Cursors.Hand
        btn.Height = 42
        AddHandler btn.Paint, Sub(s, e)
                                  Dim b = DirectCast(s, Button)
                                  Dim rect = New Rectangle(0, 0, b.Width, b.Height)
                                  Using brush As New LinearGradientBrush(rect, Brand600, Brand700, LinearGradientMode.Horizontal)
                                      e.Graphics.SmoothingMode = SmoothingMode.AntiAlias
                                      Using rr = RoundedRect(New Rectangle(0, 0, b.Width - 1, b.Height - 1), 12)
                                          e.Graphics.FillPath(brush, rr)
                                      End Using
                                  End Using
                                  Dim sf As New StringFormat() With {.Alignment = StringAlignment.Center, .LineAlignment = StringAlignment.Center}
                                  e.Graphics.DrawString(b.Text, b.Font, Brushes.White, rect, sf)
                              End Sub
        AddHandler btn.MouseEnter, Sub(s, e) btn.BackColor = Brand700
        AddHandler btn.MouseLeave, Sub(s, e) btn.BackColor = Brand600
    End Sub

    ''' <summary>
    ''' Styles a button with danger red coloring.
    ''' </summary>
    Public Sub StyleDangerButton(btn As Button)
        btn.FlatStyle = FlatStyle.Flat
        btn.FlatAppearance.BorderSize = 0
        btn.BackColor = Danger
        btn.ForeColor = Color.White
        btn.Font = ButtonFont
        btn.Cursor = Cursors.Hand
        btn.Height = 42
        AddHandler btn.MouseEnter, Sub(s, e) btn.BackColor = DangerDark
        AddHandler btn.MouseLeave, Sub(s, e) btn.BackColor = Danger
    End Sub

    ''' <summary>
    ''' Styles a button with outline/secondary style.
    ''' </summary>
    Public Sub StyleOutlineButton(btn As Button)
        btn.FlatStyle = FlatStyle.Flat
        btn.FlatAppearance.BorderColor = Brand500
        btn.FlatAppearance.BorderSize = 2
        btn.BackColor = Color.White
        btn.ForeColor = Brand600
        btn.Font = ButtonFont
        btn.Cursor = Cursors.Hand
        btn.Height = 42
        AddHandler btn.MouseEnter, Sub(s, e)
                                       btn.BackColor = Brand50
                                   End Sub
        AddHandler btn.MouseLeave, Sub(s, e)
                                       btn.BackColor = Color.White
                                   End Sub
    End Sub

    ''' <summary>
    ''' Styles a sidebar navigation button.
    ''' </summary>
    Public Sub StyleSidebarButton(btn As Button, Optional isActive As Boolean = False)
        btn.FlatStyle = FlatStyle.Flat
        btn.FlatAppearance.BorderSize = 0
        btn.FlatAppearance.MouseOverBackColor = Color.FromArgb(40, 255, 255, 255)
        btn.FlatAppearance.MouseDownBackColor = Color.FromArgb(60, 255, 255, 255)
        btn.Font = BodyBoldFont
        btn.ForeColor = Color.FromArgb(200, 255, 255, 255)
        btn.TextAlign = ContentAlignment.MiddleLeft
        btn.Padding = New Padding(20, 0, 0, 0)
        btn.Cursor = Cursors.Hand
        btn.Height = 44
        If isActive Then
            btn.BackColor = Color.FromArgb(30, 255, 255, 255)
            btn.ForeColor = Color.White
        Else
            btn.BackColor = Color.Transparent
        End If
    End Sub

    ''' <summary>
    ''' Styles a TextBox with modern look — gray background, rounded feel.
    ''' </summary>
    Public Sub StyleTextBox(txt As TextBox)
        txt.Font = InputFont
        txt.BackColor = Gray50
        txt.BorderStyle = BorderStyle.FixedSingle
        txt.Height = 36
        AddHandler txt.GotFocus, Sub(s, e)
                                     txt.BackColor = Color.White
                                 End Sub
        AddHandler txt.LostFocus, Sub(s, e)
                                      txt.BackColor = Gray50
                                  End Sub
    End Sub

    ''' <summary>
    ''' Styles a ComboBox with consistent look.
    ''' </summary>
    Public Sub StyleComboBox(cmb As ComboBox)
        cmb.Font = InputFont
        cmb.BackColor = Gray50
        cmb.FlatStyle = FlatStyle.Flat
        cmb.DropDownStyle = ComboBoxStyle.DropDownList
        cmb.Height = 36
    End Sub

    ''' <summary>
    ''' Styles a DataGridView with brand-colored headers and clean look.
    ''' </summary>
    Public Sub StyleDataGridView(dgv As DataGridView)
        dgv.BackgroundColor = Color.White
        dgv.BorderStyle = BorderStyle.None
        dgv.CellBorderStyle = DataGridViewCellBorderStyle.SingleHorizontal
        dgv.GridColor = Gray200
        dgv.EnableHeadersVisualStyles = False
        dgv.ColumnHeadersDefaultCellStyle.BackColor = Brand700
        dgv.ColumnHeadersDefaultCellStyle.ForeColor = Color.White
        dgv.ColumnHeadersDefaultCellStyle.Font = SmallBoldFont
        dgv.ColumnHeadersDefaultCellStyle.Padding = New Padding(8, 4, 8, 4)
        dgv.ColumnHeadersHeight = 40
        dgv.ColumnHeadersHeightSizeMode = DataGridViewColumnHeadersHeightSizeMode.DisableResizing
        dgv.DefaultCellStyle.Font = SmallFont
        dgv.DefaultCellStyle.Padding = New Padding(8, 4, 8, 4)
        dgv.DefaultCellStyle.SelectionBackColor = Brand50
        dgv.DefaultCellStyle.SelectionForeColor = Gray900
        dgv.AlternatingRowsDefaultCellStyle.BackColor = Gray50
        dgv.RowHeadersVisible = False
        dgv.AllowUserToAddRows = False
        dgv.AllowUserToDeleteRows = False
        dgv.ReadOnly = True
        dgv.SelectionMode = DataGridViewSelectionMode.FullRowSelect
        dgv.AutoSizeColumnsMode = DataGridViewAutoSizeColumnsMode.Fill
        dgv.RowTemplate.Height = 38
    End Sub

    ''' <summary>
    ''' Applies fade-in animation to a form using Timer + Opacity.
    ''' </summary>
    Public Sub ApplyFadeIn(frm As Form)
        frm.Opacity = 0
        Dim timer As New Timer() With {.Interval = 10}
        AddHandler timer.Tick, Sub(s, e)
                                   If frm.Opacity < 1 Then
                                       frm.Opacity += 0.03
                                   Else
                                       frm.Opacity = 1
                                       timer.Stop()
                                       timer.Dispose()
                                   End If
                               End Sub
        timer.Start()
    End Sub

    ''' <summary>
    ''' Adds a beautiful modern drop shadow to a card or panel.
    ''' </summary>
    Public Sub AddDropShadow(ctrl As Control)
        If ctrl.Parent Is Nothing Then Return
        
        AddHandler ctrl.Parent.Paint, Sub(s, e)
            Dim g As Graphics = e.Graphics
            g.SmoothingMode = SmoothingMode.AntiAlias
            
            Dim rect As Rectangle = ctrl.Bounds
            rect.Inflate(0, 0)
            rect.Offset(1, 2)
            
            ' Draw multiple semi-transparent rectangles to simulate blur
            For i As Integer = 0 To 4
                rect.Inflate(1, 1)
                Dim alpha As Integer = CInt(20 - (i * 4))
                If alpha > 0 Then
                    Using brush As New SolidBrush(Color.FromArgb(alpha, 0, 0, 0))
                        Using path = RoundedRect(rect, 12 + i)
                            g.FillPath(brush, path)
                        End Using
                    End Using
                End If
            Next
        End Sub
    End Sub

    ''' <summary>
    ''' Creates a standard error label styled for field-level errors (red text below input).
    ''' </summary>
    Public Function CreateErrorLabel() As Label
        Dim lbl As New Label()
        lbl.Font = SmallFont
        lbl.ForeColor = Danger
        lbl.AutoSize = False
        lbl.Height = 18
        lbl.Visible = False
        Return lbl
    End Function

    ''' <summary>
    ''' Creates a stat card panel for dashboards.
    ''' </summary>
    Public Function CreateStatCard(title As String, value As String, accentColor As Color) As Panel
        Dim card As New Panel() With {
            .Size = New Size(200, 100),
            .BackColor = Color.White
        }
        AddHandler card.Paint, Sub(s, e)
                                   e.Graphics.SmoothingMode = SmoothingMode.AntiAlias
                                   Using rr = RoundedRect(New Rectangle(0, 0, card.Width - 1, card.Height - 1), 12)
                                       e.Graphics.FillPath(Brushes.White, rr)
                                       Using pen As New Pen(Gray200)
                                           e.Graphics.DrawPath(pen, rr)
                                       End Using
                                   End Using
                                   ' Accent bar
                                   Using brush As New SolidBrush(accentColor)
                                       e.Graphics.FillRectangle(brush, New Rectangle(0, 0, 4, card.Height))
                                   End Using
                               End Sub

        Dim lblTitle As New Label() With {
            .Text = title, .Font = SmallBoldFont, .ForeColor = Gray500,
            .Location = New Point(16, 16), .AutoSize = True
        }
        Dim lblValue As New Label() With {
            .Text = value, .Font = HeaderFont, .ForeColor = Gray900,
            .Location = New Point(16, 44), .AutoSize = True
        }
        card.Controls.AddRange({lblTitle, lblValue})
        Return card
    End Function

    ''' <summary>
    ''' Draws a horizontal progress bar with percentage.
    ''' </summary>
    Public Sub DrawProgressBar(g As Graphics, bounds As Rectangle, percentage As Double, barColor As Color)
        g.SmoothingMode = SmoothingMode.AntiAlias
        ' Background
        Using bgBrush As New SolidBrush(Gray200)
            Using bgPath = RoundedRect(bounds, 6)
                g.FillPath(bgBrush, bgPath)
            End Using
        End Using
        ' Fill
        If percentage > 0 Then
            Dim fillWidth As Integer = CInt(bounds.Width * Math.Min(percentage / 100, 1))
            If fillWidth > 12 Then
                Dim fillRect As New Rectangle(bounds.X, bounds.Y, fillWidth, bounds.Height)
                Using fillBrush As New SolidBrush(barColor)
                    Using fillPath = RoundedRect(fillRect, 6)
                        g.FillPath(fillBrush, fillPath)
                    End Using
                End Using
            End If
        End If
    End Sub

End Module
