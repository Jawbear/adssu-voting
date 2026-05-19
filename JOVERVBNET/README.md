# ADSSU Online Voting System — Desktop Client

A complete VB.NET Windows Forms port of the Laravel-based ADSSU Online Voting System.

## Features
- **3-Tier Architecture** (DAL, BLL, Forms)
- **Programmatic UI** — Cleanly separated from Designer bugs
- **Design System** — Beautiful Emerald & Gold UI matching the web version
- **Database Reuse** — Connects to the same `online_voting_system` MySQL database

## Setup Instructions

1. **Database**
   - Run `adssu_voting_db.sql` on your MySQL server (or reuse the existing one, it will only add the missing OTP and Audit log tables)

2. **Configuration**
   - Open `App.config`
   - Set the `Server=localhost;Uid=root;Pwd=;` in the connection string to match your XAMPP/MySQL setup.
   - Configure Gmail SMTP credentials (`SMTPPassword`) to enable OTP emails.

3. **Dependencies**
   - Requires `MySql.Data.dll` (usually added via NuGet or explicitly referenced)
   - To use proper BCrypt (matching the Laravel hashes), install the `BCrypt.Net-Next` package via NuGet and uncomment the code in `Helpers/PasswordHelper.vb`.

## Default Accounts
- **Super Admin**: superadmin / admin123
- **Admin**: admin / admin123
- **Voter**: voter1 / voter123
