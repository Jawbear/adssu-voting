# ADSSU ONLINE VOTING SYSTEM — TECHNICAL DOCUMENTATION

---

## TABLE OF CONTENTS

- Cover Page — i
- Table of Contents — ii
- Preliminaries — iii
- List of Figures — iv
- List of Tables — v
- Appendices — vi

### CHAPTER 1: System Overview
- 1.1 System Name and Description — 1
- 1.2 Target Users of the System — 1
- 1.3 Objectives of the System — 2
- 1.4 Scope of the System — 3
- 1.5 Technology Stack — 4

### CHAPTER 2: System Architecture
- 2.1 Overview — 5
- 2.2 Client-Server Description — 5
- 2.3 Application Server Details — 6
- 2.4 Database Server Details — 7
- 2.5 Architecture Diagram — 8

### CHAPTER 3: UML — Use Case Diagram
- 3.1 Purpose and Actors — 9
- 3.2 Use Case Diagram — 10
- 3.3 Use Case Descriptions (READ & CREATE) — 11

### CHAPTER 4: UML — Sequence Diagrams
- 4.1 Overview and Purpose — 17
- 4.2 Describe Interactions — 17
- 4.3 Sequence Diagrams per Use Case — 18

### CHAPTER 5: Entity Relationship Diagram
- 5.1 Overview and Entities — 31
- 5.2 Database Schema and Data Dictionary — 31
- 5.3 ERD Diagram — 34
- 5.4 Relationship Descriptions — 34

### CHAPTER 6: Data Entry & Implementation
- 6.1 Data Entry Forms — 35
- 6.2 Code Flow — CREATE: Voter Registration — 37
- 6.3 Code Flow — CREATE: Create Election by Admin — 39

### CHAPTER 7: Deployment & Production Infrastructure
- 7.1 Deployment Platform — 40
- 7.2 Docker Configuration — 40
- 7.3 Railway Nixpacks Configuration — 41
- 7.4 Environment Variables — 41

---

## PRELIMINARIES

This document presents the complete technical and functional documentation of the **ADSSU Online Voting System (OVS)**, a web-based application developed to digitize and streamline the conduct of student elections at Agusan Del Sur State University. The document is organized into seven (7) chapters covering the system overview, architecture, UML diagrams, entity-relationship model, data entry implementation, and deployment infrastructure.

The system was developed using a modern web technology stack: **Laravel 10.x (PHP 8.x)** as the full-stack application framework, **Blade** templating with **Tailwind CSS** for the front-end interface, and **MySQL 8.x** as the relational database engine. **Google OAuth 2.0** is integrated for institutional authentication. The application supports three distinct user roles — **Super Admin**, **Admin**, and **Voter** — each with their own dashboard and set of privileges. The system enforces a **one-time program selection** policy for voters, where once a voter selects their academic program, it is permanently locked and can only be changed by an administrator.

The application is deployed to **Railway** using Docker containerization for production hosting, with automated database migrations and program seeding on startup.

This documentation is submitted in partial fulfillment of the requirements for **ITCC 104 — Relational Database Management System** under the supervision of **Bernie S. Balighot, LPT, MIT, IT Chairperson**.

---

## LIST OF FIGURES

- Figure 1: System Architecture Diagram
- Figure 2: Use Case Diagram — Online Voting System
- Figure 3: Sequence Diagram — Voter Registration (CREATE)
- Figure 4: Sequence Diagram — Login as Voter (READ/AUTH)
- Figure 5: Sequence Diagram — Cast Vote (CREATE)
- Figure 6: Sequence Diagram — View Results (READ)
- Figure 7: Sequence Diagram — Edit Profile (UPDATE)
- Figure 8: Sequence Diagram — Logout as Voter
- Figure 9: Sequence Diagram — Login as Admin (READ/AUTH)
- Figure 10: Sequence Diagram — Create Election (CREATE)
- Figure 11: Sequence Diagram — Manage Positions & Candidates (CREATE)
- Figure 12: Sequence Diagram — Manage Election Programs (UPDATE)
- Figure 13: Sequence Diagram — Logout as Admin
- Figure 14: Entity Relationship Diagram — online_voting_system
- Figure 15: Deployment Architecture — Railway + Docker

---

## LIST OF TABLES

- Table 1: Technology Stack Summary
- Table 2: Use Case Description — Voter Registration (CREATE)
- Table 3: Use Case Description — Admin Login (READ/AUTH)
- Table 4: Use Case Description — Voter Login (READ/AUTH)
- Table 5: Use Case Description — Google OAuth Login (READ/AUTH)
- Table 6: Use Case Description — Create Election (CREATE)
- Table 7: Use Case Description — Cast Vote (CREATE)
- Table 8: Use Case Description — View Results (READ)
- Table 9: Use Case Description — Manage Users (READ/CREATE/UPDATE/DELETE)
- Table 10: Use Case Description — Edit Profile (UPDATE)
- Table 11: Use Case Description — Logout as Voter
- Table 12: Use Case Description — Logout as Admin
- Table 13: Data Dictionary — users
- Table 14: Data Dictionary — elections
- Table 15: Data Dictionary — programs
- Table 16: Data Dictionary — election_program
- Table 17: Data Dictionary — positions
- Table 18: Data Dictionary — candidates
- Table 19: Data Dictionary — votes
- Table 20: Environment Variables — Production Deployment

---

## APPENDICES

**Appendix A: Laravel Controllers**
- AuthController.php — Handles login, registration, Google OAuth, and logout
- ElectionController.php — CRUD operations for elections with program restriction
- VoteController.php — Ballot display, vote submission, and results
- UserController.php — User management (Super Admin only)
- ProfileController.php — Profile viewing and updating
- PositionController.php — Position CRUD within elections
- CandidateController.php — Candidate CRUD within positions

**Appendix B: Blade Views**
- auth/login.blade.php — Login page with Google OAuth
- auth/register.blade.php — Voter registration form with program selection
- auth/access-denied.blade.php — Access denied page for non-institutional emails
- elections/index.blade.php — Admin election management dashboard
- elections/voter-index.blade.php — Voter election listing (filtered by program)
- elections/show.blade.php — Admin election detail with positions and candidates management
- elections/vote.blade.php — Voting ballot page
- elections/results-index.blade.php — Election results listing page
- elections/results.blade.php — Detailed election results with statistics
- users/index.blade.php — User management with program assignment
- profile/show.blade.php — User profile editing page with one-time program lock
- layouts/app.blade.php — Main application layout with sidebar navigation

**Appendix C: Database**
- Name: online_voting_system | Type: MySQL 8.x | Engine: InnoDB
- 7 Tables: users, elections, programs, election_program, positions, candidates, votes

**Appendix D: Deployment Files**
- Dockerfile — Docker container configuration for PHP 8.2 with MySQL extensions
- nixpacks.toml — Railway Nixpacks build configuration
- docker-entrypoint.sh — Container startup script
- .env — Environment variable configuration (production secrets excluded)

---

## CHAPTER 1: SYSTEM OVERVIEW

### 1.1 System Name and Description

The **ADSSU Online Voting System (OVS)** is a web-based application that enables Agusan Del Sur State University to conduct secure, transparent, and organized student elections digitally. It was built using **Laravel 10.x (PHP 8.x)**, **Blade templates with Tailwind CSS**, **Alpine.js**, and **MySQL 8.x** as a school project for ITCC 104.

There are three types of users: the **Super Admin**, the **Admin**, and the **Voter**. The Super Admin can manage users, elections, positions, candidates, and program restrictions. The Admin can create and manage elections, positions, and candidates. The Voter can register, select their program (one-time only — locked after first selection), browse active elections (filtered by their program), cast votes, view results, and manage their profile. The system enforces that students can only vote in elections designated for their specific academic program, while supporting school-wide elections accessible to all programs. A **one-time program selection** policy prevents voters from switching programs to access restricted elections; only administrators can change a voter's program after it has been set. This document covers the READ and CREATE functionalities of the system.

### 1.2 Target Users of the System

**Super Administrator (Super Admin)**
- Can perform all Admin functions plus manage user accounts
- Can create, edit, and delete user accounts with role assignment
- Can assign or change a user's program
- All actions are tracked within the system

**Administrator (Admin)**
- Can create, edit, and delete elections
- Can add positions and candidates to elections
- Can assign specific programs to elections (program restriction)
- Can activate or close elections
- Can view election results with turnout statistics

**Voter (Student)**
- Can register using an institutional @adssu.edu.ph email or sign in with Google OAuth
- Must select their academic program during registration (one-time selection — locked permanently after first choice)
- Can view only elections that are open to their program or are school-wide
- Can cast one vote per position in each eligible election
- Can view election results after an election closes
- Can edit their profile to update their name, student ID, and password
- **Cannot** change their program after initial selection — must contact an administrator

### 1.3 Objectives of the System

**Objective 1:** To provide a secure and transparent digital platform for conducting student elections at ADSSU, replacing manual paper-based voting methods and reducing administrative workload.

**Objective 2:** To implement program-based voting restrictions that ensure students can only participate in elections designated for their specific academic program, while maintaining support for school-wide elections accessible to all students.

**Objective 3:** To enable real-time vote tallying and results display with turnout statistics, promoting election transparency and accountability.

**Objective 4:** To maintain an accurate and persistent election database that links users, elections, programs, positions, candidates, and votes in a relational structure, ensuring data integrity and enabling future reporting features.

**Objective 5:** To enforce a structured voting workflow where a voter can only cast a ballot if they have a valid account with a matching program, ensuring that all votes are associated with eligible students.

**Objective 6:** To implement secure authentication for all users using bcrypt password hashing and Google OAuth 2.0, protecting user credentials and restricting access to @adssu.edu.ph institutional emails only.

**Objective 7:** To prevent election fraud through a one-time program selection mechanism for voters. Once a voter selects their academic program, the choice is permanently locked and can only be changed by a Super Admin, ensuring students cannot switch programs to gain unauthorized access to program-restricted elections.

### 1.4 Scope of the System

**Super Admin Privileges**
- Log in to the system using registered super admin credentials.
- Manage all user accounts — create, edit program assignment, and delete users.
- Perform all Admin privileges listed below.
- Log out.

**Admin Privileges**
- Log in to the Admin Dashboard using registered admin credentials.
- Create new elections with title, description, start/end dates, and program restrictions.
- Add positions (President, Vice President, Secretary, etc.) to elections.
- Add candidates to each position with name, party, and platform.
- Assign specific programs to elections or leave open for all programs.
- Activate, close, or reopen elections by changing their status.
- View election results with vote counts, winner indicators, eligible voters, and turnout percentage.
- Log out.

**Voter Privileges**
- Register using full name, student ID, email (@adssu.edu.ph), program selection, username, and password.
- Alternatively, sign in using Google OAuth with an @adssu.edu.ph account.
- Select their academic program once (first-time selection only — **permanently locked after initial choice**).
- View active elections filtered by their assigned program (only eligible elections shown).
- Cast one vote per position in an eligible election.
- View election results after an election is closed.
- Edit their profile to update their name, student ID, and password.
- **Cannot** change their program after initial selection — must contact an administrator for program reassignment.
- Log out.

### 1.5 Technology Stack

| Component | Technology | Version | Description |
|---|---|---|---|
| Framework | Laravel | 10.x | Full-stack PHP web application framework with MVC architecture |
| Backend Language | PHP | 8.x | Server-side scripting language |
| Frontend Templating | Blade | (Laravel built-in) | Laravel's templating engine for views |
| CSS Framework | Tailwind CSS | 3.x (CDN) | Utility-first CSS framework for responsive design |
| JavaScript Framework | Alpine.js | 3.x (CDN) | Lightweight reactive framework for UI interactions |
| Database | MySQL | 8.x | Relational Database Management System |
| Authentication | Laravel Auth + Socialite | - | Session-based auth with Google OAuth 2.0 |
| Web Server | PHP Built-in Server | - | Development server via `php artisan serve` |
| ORM | Eloquent | (Laravel built-in) | Object-Relational Mapping for database queries |

*Table 1: Technology Stack Summary*

---

## CHAPTER 2: SYSTEM ARCHITECTURE

### 2.1 Overview

The ADSSU Online Voting System follows the **Model-View-Controller (MVC)** architectural pattern provided by the Laravel framework. The system operates on a client-server model where the user's browser (client) communicates with the Laravel application server, which in turn communicates with the MySQL database server.

### 2.2 Client-Server Description

**Client Side (Browser)**
The client is any modern web browser (Chrome, Firefox, Edge) that sends HTTP requests to the server and displays the HTML responses. The frontend uses Tailwind CSS for styling and Alpine.js for reactive UI components such as modals and sidebar toggles. No heavy JavaScript framework is needed because Laravel's Blade templating handles server-side rendering.

**Server Side (Laravel Application)**
The Laravel application receives HTTP requests through defined routes (`routes/web.php`), passes them to the appropriate Controller, which interacts with Eloquent Models to query or modify the MySQL database, and returns a rendered Blade View as the HTML response. Laravel's middleware system handles authentication (`auth`) and role-based access control (`role:super_admin,admin`).

### 2.3 Application Server Details

The application server is a Laravel 10.x PHP application with the following structure:

- **Routes** (`routes/web.php`) — Defines all URL endpoints grouped by authentication and role middleware.
- **Controllers** (`app/Http/Controllers/`) — Contains 7 controllers: AuthController, ElectionController, VoteController, UserController, ProfileController, PositionController, CandidateController.
- **Models** (`app/Models/`) — Contains 6 Eloquent models: User, Election, Program, Position, Candidate, Vote. Each model defines relationships (hasMany, belongsTo, belongsToMany) and helper methods.
- **Middleware** (`app/Http/Middleware/`) — CheckRole middleware enforces role-based access (super_admin, admin, voter).
- **Views** (`resources/views/`) — Blade templates organized by feature: auth/, elections/, users/, profile/, layouts/.

### 2.4 Database Server Details

The database server is MySQL 8.x with the database named `online_voting_system`. It contains **7 tables** using the InnoDB engine:

| Table | Records | Description |
|---|---|---|
| users | Dynamic | Stores user accounts with roles and program assignments |
| elections | Dynamic | Stores election campaigns with dates and status |
| programs | 27 (seeded) | Stores all ADSSU academic programs by college |
| election_program | Dynamic | Pivot table linking elections to eligible programs |
| positions | Dynamic | Stores positions within elections (e.g., President) |
| candidates | Dynamic | Stores candidates running for positions |
| votes | Dynamic | Stores individual votes cast by voters |

All passwords are stored in hashed form using bcrypt (`Hash::make()`).

### 2.5 Architecture Diagram

**Prompt for app.diagrams.net:**

> Create a 3-tier architecture diagram for a Laravel web application called "ADSSU Online Voting System" with the following layers:
>
> **Tier 1 - Client (Browser):** Show a browser icon labeled "Web Browser (Chrome/Firefox/Edge)" with sub-items: "HTML5 + Tailwind CSS 3.x", "Alpine.js 3.x", "Google OAuth 2.0 Redirect". Arrow labeled "HTTP Request/Response" going down.
>
> **Tier 2 - Application Server (Laravel 10.x / PHP 8.x):** Show a server box with internal components: "Routes (web.php)" → "Middleware (auth, role)" → "Controllers (Auth, Election, Vote, User, Profile, Position, Candidate)" → "Eloquent Models (User, Election, Program, Position, Candidate, Vote)" → "Blade Views". Also show "Laravel Socialite (Google OAuth)" as a side component. Arrow labeled "Eloquent Queries (SQL)" going down.
>
> **Tier 3 - Database Server (MySQL 8.x):** Show a database cylinder labeled "online_voting_system" with 7 tables listed: users, elections, programs, election_program, positions, candidates, votes.
>
> Use green/emerald color theme (#047857, #059669, #10B981) to match the ADSSU branding.

---

## CHAPTER 3: UML — USE CASE DIAGRAM

### 3.1 Purpose and Actors

The Use Case Diagram provides a high-level view of the functional requirements of the ADSSU Online Voting System. It identifies the actors (users) and the actions (use cases) they can perform within the system.

**Actors:**
- **Voter (Student)** — A registered student who can register, log in, edit their profile, view elections, cast votes, and view results.
- **Admin** — A system administrator who can manage elections, positions, candidates, and program restrictions.
- **Super Admin** — Has all Admin privileges plus user management capabilities.

### 3.2 Use Case Diagram

**Prompt for app.diagrams.net:**

> Create a UML Use Case Diagram for the "ADSSU Online Voting System" with three actors and their use cases:
>
> **Actor 1 - Voter (left side):**
> - Register Account
> - Login (Manual / Google OAuth)
> - Edit Profile (Update Program)
> - View Active Elections (Filtered by Program)
> - Cast Vote
> - View Results
> - Logout
>
> **Actor 2 - Admin (right side):**
> - Login
> - Create Election
> - Add Position to Election
> - Add Candidate to Position
> - Manage Election Programs (Assign/Remove)
> - Activate/Close Election
> - View Results & Statistics
> - Logout
>
> **Actor 3 - Super Admin (right side, extends Admin):**
> - All Admin use cases (use <<extend>> or inheritance arrow)
> - Manage Users (Create, Edit Program, Delete)
>
> **System boundary:** Draw a rectangle labeled "ADSSU Online Voting System" containing all use cases. Use include relationships:
> - "Cast Vote" <<include>> "Check Program Eligibility"
> - "View Active Elections" <<include>> "Filter by Program"
>
> Use green/emerald color theme to match ADSSU branding.

### 3.3 Use Case Descriptions

The following tables provide detailed descriptions for each identified use case in the ADSSU Online Voting System:

---

**Table 2: Use Case Description — Voter Registration (CREATE)**

| Field | Description |
|---|---|
| Use Case Name | Voter Registration |
| Actor | Voter (Student) |
| Description | A student creates a new voter account by providing their personal information and selecting their academic program |
| Pre-conditions | The student must have a valid @adssu.edu.ph institutional email address |
| Main Flow | 1. Student navigates to the registration page. 2. Student selects "Manual Registration". 3. Student fills in: Full Name, Student ID, Email (@adssu.edu.ph), Program/Course (dropdown grouped by college), Username, and Password. 4. System validates all inputs and checks email domain. 5. System creates the user account with role "voter" and the selected program. 6. System redirects to the login page with a success message. |
| Post-conditions | A new user record is created in the `users` table with `role = 'voter'` and the selected `program_id` |
| Alternative Flow | If the email is not @adssu.edu.ph, the system rejects registration with an error message. If the username or email already exists, validation error is shown. |

---

**Table 3: Use Case Description — Admin Login (READ/AUTH)**

| Field | Description |
|---|---|
| Use Case Name | Admin Login |
| Actor | Admin / Super Admin |
| Description | An admin or super admin authenticates using username and password |
| Pre-conditions | The admin account must already exist in the users table with role 'admin' or 'super_admin' |
| Main Flow | 1. Admin navigates to the login page. 2. Admin enters username and password. 3. System verifies credentials using bcrypt hash comparison. 4. System creates an authenticated session. 5. System redirects to the Elections Management dashboard. |
| Post-conditions | The admin is authenticated and has access to management features |
| Alternative Flow | If credentials are invalid, system shows "Invalid username or password" error. If the account uses Google-only auth, system prompts to use Google Sign-In. |

---

**Table 4: Use Case Description — Voter Login (READ/AUTH)**

| Field | Description |
|---|---|
| Use Case Name | Voter Login |
| Actor | Voter (Student) |
| Description | A voter authenticates using username/password or Google OAuth |
| Pre-conditions | The voter account must exist in the users table |
| Main Flow | 1. Voter navigates to the login page. 2. Voter enters username and password, OR clicks "Sign in with Google". 3. For manual login: System verifies credentials. For Google OAuth: System redirects to Google, verifies @adssu.edu.ph domain, and finds or creates the user account. 4. System creates an authenticated session. 5. System redirects to the Vote Now dashboard showing eligible elections. |
| Post-conditions | The voter is authenticated and sees only elections matching their program |
| Alternative Flow | Google OAuth with non-@adssu.edu.ph email redirects to Access Denied page. |

---

**Table 5: Use Case Description — Google OAuth Login (READ/AUTH)**

| Field | Description |
|---|---|
| Use Case Name | Google OAuth Login |
| Actor | Voter / Admin |
| Description | A user authenticates using their institutional Google account |
| Pre-conditions | User must have a valid @adssu.edu.ph Google account |
| Main Flow | 1. User clicks "Sign in with Google". 2. System redirects to Google OAuth consent screen restricted to adssu.edu.ph domain. 3. User authorizes the application. 4. System receives user info (name, email, avatar, Google ID). 5. System checks if user exists by Google ID or email. 6. If existing: links Google ID and updates avatar. If new: creates voter account with auto-generated username. 7. System authenticates the user. |
| Post-conditions | User is logged in. New Google users may need to set their program via Profile page. |
| Alternative Flow | Non-institutional email → Access Denied page with explanation. |

---

**Table 6: Use Case Description — Create Election (CREATE)**

| Field | Description |
|---|---|
| Use Case Name | Create Election |
| Actor | Admin / Super Admin |
| Description | An admin creates a new election campaign with optional program restrictions |
| Pre-conditions | Admin must be authenticated with role 'admin' or 'super_admin' |
| Main Flow | 1. Admin clicks "New Election" button. 2. Modal form appears with fields: Title, Description, Start Date, End Date. 3. Admin optionally selects eligible programs from checkbox list (grouped by college). 4. Admin clicks "Save Election". 5. System validates input and creates election with status 'pending'. 6. System attaches selected programs to election_program pivot table. 7. System redirects with success message. |
| Post-conditions | A new election record exists. If programs were selected, only students from those programs can vote. If no programs selected, all students can vote. |
| Alternative Flow | Validation errors shown if required fields are missing or dates are invalid. |

---

**Table 7: Use Case Description — Cast Vote (CREATE)**

| Field | Description |
|---|---|
| Use Case Name | Cast Vote |
| Actor | Voter (Student) |
| Description | A voter casts their ballot in an eligible election |
| Pre-conditions | Election must be active. Voter must not have already voted. Voter's program must match the election's allowed programs (or election is open to all). |
| Main Flow | 1. Voter clicks on an active election from the Vote Now page. 2. System checks program eligibility — if voter's program is not in the election's allowed programs, access is denied. 3. System checks if voter has already voted — if yes, shows "Thank You" page. 4. System displays ballot with all positions and their candidates. 5. Voter selects one candidate per position using radio buttons. 6. Voter clicks "Submit My Vote" and confirms. 7. System creates vote records in a database transaction (one per position). 8. System shows success message. |
| Post-conditions | Vote records are created in the `votes` table. Voter cannot vote again in this election. |
| Alternative Flow | If voter tries to access a restricted election, they are redirected with error message. If voter has already voted, they see the "Thank You" confirmation instead of the ballot. |

---

**Table 8: Use Case Description — View Results (READ)**

| Field | Description |
|---|---|
| Use Case Name | View Results |
| Actor | Voter / Admin / Super Admin |
| Description | A user views the tallied results of an election |
| Pre-conditions | For voters: election must be closed and voter's program must be eligible. For admins: election must be active or closed. |
| Main Flow | 1. User navigates to the Results page. 2. System lists elections with program badges. 3. User clicks "View Results" on an election. 4. System queries vote counts grouped by position and candidate. 5. System calculates program-aware eligible voter count and turnout percentage. 6. System displays results with progress bars, winner badges, and statistics cards. |
| Post-conditions | Results are displayed. No data is modified. |
| Alternative Flow | Admins can print the results report. Voters can only view results for closed elections they have program access to. |

---

**Table 9: Use Case Description — Manage Users (READ/CREATE/UPDATE/DELETE)**

| Field | Description |
|---|---|
| Use Case Name | Manage Users |
| Actor | Super Admin |
| Description | Super Admin manages all user accounts in the system |
| Pre-conditions | User must be authenticated with role 'super_admin' |
| Main Flow | 1. Super Admin navigates to Users page. 2. System shows all users with columns: Name, Email, Program, Role, Status. 3. To create: clicks "New User", fills form with program dropdown, selects role. 4. To edit program: clicks edit icon on a user row, selects new program from dropdown. 5. To delete: clicks delete icon, confirms deletion. |
| Post-conditions | User record is created, updated, or deleted accordingly |
| Alternative Flow | Search bar filters users by name, email, or username in real-time. |

---

**Table 10: Use Case Description — Edit Profile (UPDATE)**

| Field | Description |
|---|---|
| Use Case Name | Edit Profile |
| Actor | Voter / Admin / Super Admin |
| Description | A user edits their own profile information. For voters, program selection is a one-time action — once set, the program field is permanently locked. |
| Pre-conditions | User must be authenticated |
| Main Flow | 1. User clicks "My Profile" in the sidebar. 2. System loads user profile with program relationship and checks if program is locked (`$programLocked = $user->isVoter() && $user->program_id !== null`). 3. System displays profile page with current info. 4. **If voter has no program set:** System shows a warning banner ("You can only set your program once. Choose carefully.") and an editable program dropdown. **If voter already has a program:** System shows the program as a disabled/locked field with a lock icon and message ("Program is locked. Contact the election administrator to change it."). **If admin or super admin:** Program dropdown is always editable. 5. User can edit: Full Name, Student ID, and Password. 6. User clicks "Save Changes". 7. System validates input and updates the user record. For voters, the server enforces the one-time lock: `if ($user->program_id === null && $request->program_id) { $user->program_id = $request->program_id; }` — if program is already set, the value is silently ignored. |
| Post-conditions | User record is updated. If voter set their program for the first time, it is now permanently locked. The user's election eligibility is recalculated on next page load based on their program. |
| Alternative Flow | Password change requires entering current password first (validated via `Hash::check()`). If current password is incorrect, error is shown. New password must be confirmed (password confirmation validation). Admin and Super Admin users can freely change their program at any time. |

---

**Table 11: Use Case Description — Logout as Voter**

| Field | Description |
|---|---|
| Use Case Name | Logout as Voter |
| Actor | Voter |
| Description | A voter ends their authenticated session |
| Pre-conditions | Voter must be currently authenticated |
| Main Flow | 1. Voter clicks "Sign Out" in the sidebar. 2. System destroys the session. 3. System redirects to the login page. |
| Post-conditions | The voter's session is invalidated and they must log in again to access the system |

---

**Table 12: Use Case Description — Logout as Admin**

| Field | Description |
|---|---|
| Use Case Name | Logout as Admin |
| Actor | Admin / Super Admin |
| Description | An admin ends their authenticated session |
| Pre-conditions | Admin must be currently authenticated |
| Main Flow | 1. Admin clicks "Sign Out" in the sidebar. 2. System destroys the session. 3. System redirects to the login page. |
| Post-conditions | The admin's session is invalidated |

---

## CHAPTER 4: UML — SEQUENCE DIAGRAMS

### 4.1 Overview and Purpose

A Sequence Diagram is a UML interaction diagram that shows the time-ordered steps of how messages are passed between the parts of a system for a specific use case. It shows the lifelines of participants — the actor, the application server, and the database — and the order of each action between them, making it easy to understand what happens step by step when a user does something in the system.

In the ADSSU Online Voting System, the sequence diagrams below show the interactions between the User (Browser), the Application Server (Laravel/PHP), and the Database (MySQL) for each identified use case. Each step in the diagrams corresponds to one message or action along the sequence.

### 4.2 Describe Interactions Between Users, System Components and Database

This section describes how the three user types (Super Admin, Admin, and Voter), the system components (Laravel application server), and the MySQL database interact with each other throughout the Online Voting System. Each interaction follows a three-tier communication pattern: the user acts through the browser, the browser sends an HTTP request to the Laravel server, the server processes the request through Controllers and Eloquent Models to query the MySQL database, and the result is returned back to the browser as a rendered Blade view.

The three main participants in every interaction are:

**User (Super Admin, Admin, or Voter)** — The person interacting with the system through a web browser. The Super Admin manages users and elections, the Admin manages elections, and the Voter casts ballots. Neither user communicates directly with the database — all actions go through the Laravel server.

**Laravel Application Server (PHP 8.x)** — The middle layer that receives all HTTP requests through routes, passes them through authentication and role middleware, executes Controller methods, runs Eloquent queries against the database, and returns rendered Blade views. It enforces access control by checking authenticated sessions and user roles before processing any request.

**MySQL Database** — The data layer that stores all persistent records across seven tables: users, elections, programs, election_program, positions, candidates, and votes. It receives SQL queries from the Laravel server (SELECT, INSERT, UPDATE, DELETE) and returns result sets. All sensitive data such as passwords are stored in hashed form using bcrypt.

### 4.3 Sequence Diagrams per Use Case

**All sequence diagrams should be created in app.diagrams.net. Below are the prompts for each:**

---

**Sequence Diagram: Register Voter Account (CREATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Voter (Browser)", "Laravel Server (AuthController)", "MySQL Database". Steps: 1. Voter sends GET /register. 2. Server queries programs table. 3. DB returns program list. 4. Server returns register view with program dropdown. 5. Voter fills form (name, email, student_id, program_id, username, password) and sends POST /register. 6. Server validates input and checks @adssu.edu.ph domain. 7. Server inserts new user record with Hash::make(password). 8. DB confirms insert. 9. Server redirects to /login with success message. Title: "Figure 3: Sequence Diagram — Register Voter Account (CREATE)"

---

**Sequence Diagram: Login as Voter (READ/AUTH)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Voter (Browser)", "Laravel Server (AuthController)", "MySQL Database". Steps: 1. Voter sends GET /login. 2. Server returns login view. 3. Voter enters username/password and sends POST /login. 4. Server queries users table WHERE username = input. 5. DB returns user record. 6. Server verifies password using Hash::check(). 7. Server creates Auth session (Auth::login). 8. Server redirects to / (dashboard). Title: "Figure 4: Sequence Diagram — Login as Voter (READ/AUTH)"

---

**Sequence Diagram: Cast Vote (CREATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Voter (Browser)", "Laravel Server (VoteController)", "MySQL Database". Steps: 1. Voter sends GET /vote/{election}. 2. Server checks election status = active. 3. Server calls election->isAccessibleBy(user) — queries election_program pivot. 4. DB returns program match result. 5. Server checks if voter already voted (queries votes table). 6. DB returns vote existence check. 7. Server loads positions and candidates. 8. Server returns ballot view. 9. Voter selects candidates and sends POST /vote/{election}. 10. Server re-validates program access and duplicate vote. 11. Server begins DB::transaction. 12. Server inserts vote record for each position. 13. DB confirms inserts. 14. Server commits transaction. 15. Server redirects with success message. Title: "Figure 5: Sequence Diagram — Cast Vote (CREATE)"

---

**Sequence Diagram: View Results (READ)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "User (Browser)", "Laravel Server (VoteController)", "MySQL Database". Steps: 1. User sends GET /results/{election}. 2. Server checks user role and program access. 3. Server queries positions, candidates, votes with GROUP BY for vote counts. 4. DB returns aggregated results. 5. Server calculates eligible voters (program-aware count from users table). 6. DB returns eligible count. 7. Server computes turnout percentage. 8. Server returns results view with stats and grouped results. Title: "Figure 6: Sequence Diagram — View Results (READ)"

---

**Sequence Diagram: Edit Profile (UPDATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "User (Browser)", "Laravel Server (ProfileController)", "MySQL Database". Steps: 1. User sends GET /profile. 2. Server loads user with program relationship. 3. Server checks program lock status: `$programLocked = $user->isVoter() && $user->program_id !== null`. 4. Server queries all programs from DB. 5. DB returns programs list. 6. Server returns profile view with `$programLocked` flag. 7. **If voter with no program:** Browser shows editable program dropdown with one-time warning. **If voter with program set:** Browser shows locked program field (disabled input with lock icon). 8. User edits allowed fields and sends PUT /profile. 9. Server validates input. 10. **Server enforces one-time program lock:** For voters, only sets `program_id` if it is currently null — if already set, the submitted value is silently ignored. For admins, program is always updated. 11. Server updates user record (name, student_id, conditional program_id, optional password). 12. DB confirms update. 13. Server redirects with success. Title: "Figure 7: Sequence Diagram — Edit Profile (UPDATE)"

---

**Sequence Diagram: Logout as Voter**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Voter (Browser)", "Laravel Server (AuthController)", "MySQL Database". Steps: 1. Voter sends POST /logout. 2. Server calls Auth::logout(). 3. Server invalidates session. 4. Server redirects to /login. Title: "Figure 8: Sequence Diagram — Logout as Voter"

---

**Sequence Diagram: Login as Admin (READ/AUTH)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Admin (Browser)", "Laravel Server (AuthController)", "MySQL Database". Steps: 1. Admin sends GET /login. 2. Server returns login view. 3. Admin enters username/password and sends POST /login. 4. Server queries users WHERE username = input. 5. DB returns user with role admin/super_admin. 6. Server verifies password. 7. Server creates Auth session. 8. Server redirects to / (Elections Management). Title: "Figure 9: Sequence Diagram — Login as Admin (READ/AUTH)"

---

**Sequence Diagram: Create Election (CREATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Admin (Browser)", "Laravel Server (ElectionController)", "MySQL Database". Steps: 1. Admin clicks "New Election" — modal opens (client-side). 2. Admin fills form and selects program checkboxes. 3. Admin sends POST /elections with title, description, dates, program_ids[]. 4. Server validates input. 5. Server inserts election record with status=pending. 6. DB confirms election insert. 7. Server attaches program_ids to election_program pivot table. 8. DB confirms pivot inserts. 9. Server redirects to /elections with success. Title: "Figure 10: Sequence Diagram — Create Election (CREATE)"

---

**Sequence Diagram: Manage Positions & Candidates (CREATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Admin (Browser)", "Laravel Server (Position/CandidateController)", "MySQL Database". Steps: 1. Admin sends POST /positions with election_id, title, max_votes. 2. Server validates and inserts position. 3. DB confirms. 4. Admin sends POST /candidates with position_id, full_name, party, platform. 5. Server validates and inserts candidate. 6. DB confirms. 7. Server redirects back to election show page. Title: "Figure 11: Sequence Diagram — Manage Positions & Candidates (CREATE)"

---

**Sequence Diagram: Manage Election Programs (UPDATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Admin (Browser)", "Laravel Server (ElectionController)", "MySQL Database". Steps: 1. Admin clicks "Programs" button on election. 2. Modal shows checkboxes of all programs (pre-checked based on current assignment). 3. Admin selects/deselects programs and sends PUT /elections/{id} with program_ids[]. 4. Server calls election->programs()->sync(program_ids). 5. DB deletes old pivot records and inserts new ones. 6. Server redirects with success. Title: "Figure 12: Sequence Diagram — Manage Election Programs (UPDATE)"

---

**Sequence Diagram: Logout as Admin**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Admin (Browser)", "Laravel Server (AuthController)", "MySQL Database". Steps: 1. Admin sends POST /logout. 2. Server calls Auth::logout(). 3. Server invalidates session. 4. Server redirects to /login. Title: "Figure 13: Sequence Diagram — Logout as Admin"

---

## CHAPTER 5: ENTITY RELATIONSHIP DIAGRAM (ERD)

### 5.1 Overview and Description of Entities

The ERD shows all the tables in the database, their columns, and how they are connected to each other. The `online_voting_system` database has **7 tables**, all using the InnoDB engine.

- **users** — Stores user accounts with full name, email, username, hashed password, student ID, program assignment, Google OAuth ID, avatar, role (super_admin/admin/voter), and status
- **elections** — Stores election campaigns with title, description, start/end dates, and status (pending/active/closed)
- **programs** — Stores all 27 ADSSU academic programs organized by 6 colleges with abbreviations
- **election_program** — Pivot table linking elections to their eligible programs (many-to-many)
- **positions** — Stores voting positions within elections (e.g., President, Vice President) with display order
- **candidates** — Stores candidates running for specific positions with name, party affiliation, and platform
- **votes** — Stores individual vote records linking a voter to their chosen candidate for a position in an election

### 5.2 Database Schema and Data Dictionary

**Table 13: Data Dictionary — users**

| Column | Type | Constraints | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique user identifier |
| username | VARCHAR(50) | UNIQUE, NOT NULL | Login username |
| password | VARCHAR(255) | NOT NULL | Bcrypt hashed password |
| full_name | VARCHAR(100) | NOT NULL | User's full name |
| email | VARCHAR(100) | UNIQUE, NOT NULL | Institutional email (@adssu.edu.ph) |
| student_id | VARCHAR(50) | NULLABLE | Student ID number |
| program_id | BIGINT UNSIGNED | NULLABLE, FK → programs.id | User's academic program |
| google_id | VARCHAR(255) | NULLABLE | Google OAuth identifier |
| avatar | VARCHAR(255) | NULLABLE | Google profile picture URL |
| role | ENUM('super_admin','admin','voter') | NOT NULL, DEFAULT 'voter' | User role: super_admin, admin, voter |
| status | ENUM('active','inactive') | NOT NULL, DEFAULT 'active' | Account status: active, inactive |
| created_at | TIMESTAMP | NULLABLE | Record creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Record update timestamp |

---

**Table 14: Data Dictionary — elections**

| Column | Type | Constraints | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique election identifier |
| title | VARCHAR(200) | NOT NULL | Election title |
| description | TEXT | NULLABLE | Election description |
| start_date | DATE | NOT NULL | Voting start date |
| end_date | DATE | NOT NULL | Voting end date |
| status | ENUM('pending','active','closed') | NOT NULL, DEFAULT 'pending' | Election status: pending, active, closed |
| created_at | TIMESTAMP | NULLABLE | Record creation timestamp |
| updated_at | TIMESTAMP | NULLABLE | Record update timestamp |

---

**Table 15: Data Dictionary — programs**

| Column | Type | Constraints | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique program identifier |
| college | VARCHAR(150) | NOT NULL | College name (e.g., College of Computing and Information Sciences) |
| name | VARCHAR(200) | NOT NULL | Full program name (e.g., BS Information Technology) |
| abbreviation | VARCHAR(30) | NOT NULL | Program abbreviation (e.g., BSIT) |

---

**Table 16: Data Dictionary — election_program**

| Column | Type | Constraints | Description |
|---|---|---|---|
| election_id | BIGINT UNSIGNED | FK → elections.id, ON DELETE CASCADE | The election |
| program_id | BIGINT UNSIGNED | FK → programs.id, ON DELETE CASCADE | The eligible program |
| | | PRIMARY KEY (election_id, program_id) | Composite primary key |

---

**Table 17: Data Dictionary — positions**

| Column | Type | Constraints | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique position identifier |
| election_id | BIGINT UNSIGNED | FK → elections.id, ON DELETE CASCADE | Parent election |
| title | VARCHAR(100) | NOT NULL | Position title (e.g., President) |
| description | TEXT | NULLABLE | Position description |
| max_votes | INT | NOT NULL, DEFAULT 1 | Maximum votes allowed |
| display_order | INT | NOT NULL, DEFAULT 0 | Display order in ballot |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Record creation timestamp |

---

**Table 18: Data Dictionary — candidates**

| Column | Type | Constraints | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique candidate identifier |
| position_id | BIGINT UNSIGNED | FK → positions.id, ON DELETE CASCADE | Parent position |
| full_name | VARCHAR(100) | NOT NULL | Candidate's full name |
| party | VARCHAR(100) | NULLABLE | Party or affiliation |
| platform | TEXT | NULLABLE | Campaign platform/statement |
| photo_url | VARCHAR(255) | NULLABLE | URL to candidate's photo |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Record creation timestamp |

---

**Table 19: Data Dictionary — votes**

| Column | Type | Constraints | Description |
|---|---|---|---|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique vote identifier |
| voter_id | BIGINT UNSIGNED | FK → users.id, ON DELETE CASCADE | The voter who cast the vote |
| election_id | BIGINT UNSIGNED | FK → elections.id, ON DELETE CASCADE | The election being voted in |
| position_id | BIGINT UNSIGNED | FK → positions.id, ON DELETE CASCADE | The position being voted for |
| candidate_id | BIGINT UNSIGNED | FK → candidates.id, ON DELETE CASCADE | The selected candidate |
| voted_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Timestamp when the vote was cast |

### 5.3 Entity Relationship Diagram

**Prompt for app.diagrams.net:**

> Create an Entity Relationship Diagram (ERD) for the "online_voting_system" database with the following 7 tables and their relationships:
>
> **users** (id PK, username, password, full_name, email, student_id, google_id, avatar, program_id FK, role ENUM, status ENUM, created_at, updated_at)
> **elections** (id PK, title, description, start_date, end_date, status ENUM, created_at, updated_at)
> **programs** (id PK, college, name, abbreviation) — 27 seeded records, no timestamps
> **election_program** (election_id FK, program_id FK) — composite PK, no timestamps
> **positions** (id PK, election_id FK, title, description, max_votes, display_order, created_at) — single timestamp only
> **candidates** (id PK, position_id FK, full_name, party, platform, photo_url, created_at) — single timestamp only
> **votes** (id PK, voter_id FK, election_id FK, position_id FK, candidate_id FK, voted_at) — uses voted_at instead of timestamps
>
> Relationships:
> - programs 1──M users (one program has many users)
> - elections M──M programs via election_program pivot
> - elections 1──M positions (one election has many positions)
> - positions 1──M candidates (one position has many candidates)
> - users 1──M votes (one voter has many votes)
> - elections 1──M votes
> - positions 1──M votes
> - candidates 1──M votes
>
> Use crow's foot notation. Color tables with green headers (#047857).

### 5.4 Description of Relationships Between Entities

| Relationship | Type | Description |
|---|---|---|
| programs → users | One-to-Many | One program has many users enrolled in it. A user belongs to one program (or none for admins). |
| elections ↔ programs | Many-to-Many | An election can be restricted to multiple programs. A program can participate in multiple elections. The `election_program` pivot table stores these associations. If no programs are linked, the election is open to all. |
| elections → positions | One-to-Many | One election contains multiple positions (e.g., President, VP, Secretary). Deleting an election cascades to delete all its positions. |
| positions → candidates | One-to-Many | One position has multiple candidates running for it. Deleting a position cascades to delete all its candidates. |
| users → votes | One-to-Many | One voter can cast multiple votes (one per position per election). The voter_id links each vote to the authenticated user. |
| elections → votes | One-to-Many | One election receives many votes across all its positions. |
| positions → votes | One-to-Many | One position receives many votes (one from each voter). |
| candidates → votes | One-to-Many | One candidate receives many votes from different voters. |

---

## CHAPTER 6: DATA ENTRY & IMPLEMENTATION

### 6.1 Data Entry Forms

The ADSSU Online Voting System uses the following data entry forms for CREATE operations:

**Voter Registration Form** (auth/register.blade.php)
- Full Name (text input, required)
- Student ID (text input, optional)
- School Email (email input, required, @adssu.edu.ph only)
- Program / Course (select dropdown grouped by college, required)
- Username (text input, required, unique)
- Password (password input, required, min 4 characters)

**Create Election Form** (elections/index.blade.php — modal)
- Election Title (text input, required, max 200 chars)
- Description (textarea, optional)
- Start Date (date input, required)
- End Date (date input, required, must be ≥ start date)
- Eligible Programs (checkbox list grouped by college, optional — empty = all programs)

**Add Position Form** (elections/show.blade.php — modal)
- Position Title (text input, required)
- Description (textarea, optional)
- Max Votes Allowed (number input, default 1)

**Add Candidate Form** (elections/show.blade.php — modal)
- Full Name (text input, required)
- Party / Affiliation (text input, optional)
- Platform / Campaign Statement (textarea, optional)

**Create User Form** (users/index.blade.php — modal, Super Admin only)
- Full Name (text input, required)
- Student ID (text input, optional)
- Email (email input, required, unique)
- Username (text input, required, unique)
- Password (password input, required)
- Role (select: Voter, Admin, Super Admin)
- Program (select dropdown grouped by college, optional)

### 6.2 Code Flow — CREATE: Voter Registration

**Route:** `POST /register` → `AuthController@register`

```php
// Step 1: Validate input
$request->validate([
    'username'   => 'required|unique:users|max:50',
    'password'   => 'required|min:4',
    'full_name'  => 'required|max:100',
    'email'      => 'required|email|unique:users|max:100',
    'student_id' => 'nullable|max:50',
    'program_id' => 'required|exists:programs,id',
]);

// Step 2: Check email domain
$domain = substr(strrchr($request->email, "@"), 1);
if (strtolower($domain) !== 'adssu.edu.ph') {
    return back()->withErrors(['email' => 'Only @adssu.edu.ph emails allowed.']);
}

// Step 3: Create user with hashed password
User::create([
    'username'   => $request->username,
    'password'   => Hash::make($request->password),
    'full_name'  => $request->full_name,
    'email'      => $request->email,
    'student_id' => $request->student_id,
    'program_id' => $request->program_id,
    'role'       => 'voter',
    'status'     => 'active',
]);

// Step 4: Redirect to login
return redirect()->route('login')->with('success', 'Registration successful!');
```

**SQL Generated by Eloquent:**
```sql
INSERT INTO users (username, password, full_name, email, student_id, program_id, role, status, created_at, updated_at)
VALUES ('juan', '$2y$10$...hashed...', 'Juan Dela Cruz', 'juan@adssu.edu.ph', '2024-00123', 8, 'voter', 'active', NOW(), NOW());
```

### 6.3 Code Flow — CREATE: Create Election by Admin

**Route:** `POST /elections` → `ElectionController@store`

```php
// Step 1: Validate input
$request->validate([
    'title'         => 'required|max:200',
    'description'   => 'nullable',
    'start_date'    => 'required|date',
    'end_date'      => 'required|date|after_or_equal:start_date',
    'program_ids'   => 'nullable|array',
    'program_ids.*' => 'exists:programs,id',
]);

// Step 2: Create election
$election = Election::create([
    'title'       => $request->title,
    'description' => $request->description,
    'start_date'  => $request->start_date,
    'end_date'    => $request->end_date,
    'status'      => 'pending',
]);

// Step 3: Attach programs (if any)
if ($request->program_ids) {
    $election->programs()->attach($request->program_ids);
}

// Step 4: Redirect with success
return redirect()->route('elections.index')->with('success', 'Election created!');
```

**SQL Generated by Eloquent:**
```sql
-- Create election
INSERT INTO elections (title, description, start_date, end_date, status, created_at, updated_at)
VALUES ('CCIS Student Council Election 2026', 'Vote for your college leaders', '2026-04-20', '2026-04-25', 'pending', NOW(), NOW());

-- Attach programs (BSIS and BSIT)
INSERT INTO election_program (election_id, program_id) VALUES (1, 7);
INSERT INTO election_program (election_id, program_id) VALUES (1, 8);
```

---

## CHAPTER 7: DEPLOYMENT & PRODUCTION INFRASTRUCTURE

### 7.1 Deployment Platform

The ADSSU Online Voting System is deployed to **Railway**, a cloud platform-as-a-service (PaaS) that supports Docker-based deployments with managed MySQL databases. The production environment uses:

- **Railway App Service** — Hosts the Laravel PHP application in a Docker container
- **Railway MySQL Add-on** — Provides a managed MySQL 8.x database instance
- **HTTPS** — Railway automatically provisions SSL certificates for secure connections

### 7.2 Docker Configuration

The application uses a custom `Dockerfile` based on `php:8.2-cli` with the following setup:

```dockerfile
FROM php:8.2-cli

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev zip unzip \
    && docker-php-ext-install pdo_mysql mbstring xml bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files first (for Docker layer caching)
COPY composer.json composer.lock ./

# Install dependencies with increased memory
RUN COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# Copy rest of files
COPY . .

# Run post-install scripts
RUN composer dump-autoload --optimize

# Set permissions
RUN chmod -R 777 storage bootstrap/cache

EXPOSE 8080

CMD php artisan migrate --force 2>/dev/null; php artisan db:seed --force 2>/dev/null; php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
```

**Key features:**
- Uses Docker multi-stage build for efficient layer caching (composer files copied first)
- Installs only production dependencies (`--no-dev`)
- Automatically runs migrations and seeders on startup
- Serves on configurable port via `$PORT` environment variable (Railway standard)

### 7.3 Railway Nixpacks Configuration

An alternative build configuration is provided via `nixpacks.toml` for Railway's native Nixpacks builder:

```toml
[phases.setup]
nixPkgs = ["...", "php82", "php82Extensions.pdo", "php82Extensions.pdo_mysql",
           "php82Extensions.mbstring", "php82Extensions.xml", "php82Extensions.curl",
           "php82Extensions.gd", "php82Extensions.bcmath", "php82Extensions.tokenizer",
           "php82Extensions.zip"]

[phases.install]
cmds = ["composer install --no-dev --optimize-autoloader", "npm install"]

[phases.build]
cmds = ["npm run production", "php artisan view:cache"]

[start]
cmd = "php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"
```

### 7.4 Environment Variables

**Table 20: Environment Variables — Production Deployment**

| Variable | Description | Example Value |
|---|---|---|
| APP_ENV | Application environment | production |
| APP_KEY | Laravel encryption key | base64:... (auto-generated) |
| APP_DEBUG | Debug mode (must be false in production) | false |
| APP_URL | Production URL | https://your-app.railway.app |
| DB_CONNECTION | Database driver | mysql |
| DB_HOST | MySQL host (from Railway) | roundhouse.proxy.rlwy.net |
| DB_PORT | MySQL port (from Railway) | 12345 |
| DB_DATABASE | Database name | railway |
| DB_USERNAME | Database username | root |
| DB_PASSWORD | Database password | (provided by Railway) |
| GOOGLE_CLIENT_ID | Google OAuth client ID | (from Google Cloud Console) |
| GOOGLE_CLIENT_SECRET | Google OAuth client secret | (from Google Cloud Console) |
| GOOGLE_REDIRECT_URI | OAuth callback URL | https://your-app.railway.app/auth/google/callback |
| PORT | Server port (Railway injects this) | 8080 |

**Important Production Notes:**
- `APP_DEBUG` must be set to `false` to prevent exposing sensitive information
- The `GOOGLE_REDIRECT_URI` must be updated to match the production URL and registered in the Google Cloud Console
- Laravel's `TrustProxies` middleware should be configured to handle Railway's reverse proxy headers for correct HTTPS detection
- Database credentials are automatically provided by Railway when a MySQL add-on is attached

---

*End of Documentation*
