# ADSSU ONLINE VOTING SYSTEM
## INFORMATION SYSTEM PROJECT DOCUMENTATION

---

## TABLE OF CONTENTS

### CHAPTER 1 – SYSTEM OVERVIEW
- A. System Overview — 1
  - System Name — 1
  - System Description — 1
  - Purpose of the System — 2
- B. Target Users of the System — 3
  - Super Administrator — 3
  - Administrator — 3
  - Voter — 3
  - Guest User — 4
- C. Scope of the System — 4
  - User Privileges — 4
- D. Technology Stack — 7
  - Front-End Technologies — 7
  - Back-End Technologies — 7
  - Database Technologies — 8
  - External Services & APIs — 8

### CHAPTER 2 – SYSTEM ARCHITECTURE
- A. System Architecture Diagram — 9
- Discussion — 10
  - Components Involved — 10
  - Functions of Each Component — 10
  - Data Flow Between Components — 12
  - Deployment and Installation Setup — 13

### CHAPTER 3 – UNIFIED MODELING LANGUAGE (UML)
- A. Introduction to UML — 14
  - Purpose of UML — 14
  - Importance of UML in System Development — 14
  - UML Diagrams Used in the Project — 15
- B. Use Case Diagram — 15
  - Discussion — 16
- C. Use Case Descriptions — 17

### CHAPTER 4 – SEQUENCE DIAGRAMS
- A. Sequence Diagrams — 27
  - Discussion — 27

### CHAPTER 5 – DATABASE DESIGN
- A. Entity Relationship Diagram (ERD) — 40
  - Overview of Entities — 40
  - Database Schema — 41
  - Data Dictionary — 42
  - Entity Relationship Diagram — 48
  - Relationship Description — 48

### CHAPTER 6 – SQL IMPLEMENTATION OF CRUD OPERATIONS
- A. Data Entry (CREATE) — 50
  - Data Entry Forms — 50
  - Source Code — 52
- B. Data Views (READ) — 57
  - Screenshots — 57
  - Source Code — 57
- C. Data Manipulation (UPDATE) — 60
  - Screenshots — 60
  - Source Code — 60
- D. Search and Delete Records (DELETE) — 63
  - Screenshots — 63
  - Source Code — 63

---

## CHAPTER 1 – SYSTEM OVERVIEW

### A. System Overview

#### System Name

**ADSSU Online Voting System (OVS)**

#### System Description

The ADSSU Online Voting System (OVS) is a web-based application that enables Agusan Del Sur State University to conduct secure, transparent, and organized student elections digitally. It was built using Laravel 10.x (PHP 8.x), Blade templates with Tailwind CSS, Alpine.js, and MySQL 8.x as a school project for ITCC 104 – Database Management System.

There are three types of users: the Super Admin, the Admin, and the Voter. The Super Admin can manage users, elections, positions, candidates, and program restrictions. The Admin can create and manage elections, positions, and candidates. The Voter can register through a three-step process (form submission → OTP email verification → face registration via AWS Rekognition), select their program (one-time only — locked after first selection), browse active elections filtered by their program, cast votes, view a verifiable voting receipt, view results, and manage their profile.

The system enforces that students can only vote in elections designated for their specific academic program, while supporting school-wide elections accessible to all programs. A one-time program selection policy prevents voters from switching programs to access restricted elections; only administrators can change a voter's program after it has been set. Voters must also have both a Student ID and Program assigned before they can cast a ballot.

#### Purpose of the System

The purpose of the ADSSU Online Voting System is to provide a secure and transparent digital platform for conducting student elections at Agusan Del Sur State University, replacing manual paper-based voting methods and reducing administrative workload.

Specifically, the system aims to:

- Implement a multi-layer authentication system combining password-based login, OTP email verification via Brevo API, and biometric face recognition via AWS Rekognition to ensure that only legitimate, verified students can register and vote.
- Implement program-based voting restrictions that ensure students can only participate in elections designated for their specific academic program, while maintaining support for school-wide elections accessible to all students.
- Enable real-time vote tallying and results display with turnout statistics, promoting election transparency and accountability. Voting receipts with encrypted verification tokens allow voters to independently verify their vote was recorded.
- Maintain an accurate and persistent election database that links users, elections, programs, positions, candidates, votes, OTP verifications, and audit logs in a relational structure, ensuring data integrity and enabling future reporting features.
- Prevent election fraud through a one-time program selection mechanism for voters, single-device login enforcement via session tokens, and comprehensive audit logging of all system actions.

### B. Target Users of the System

#### Super Administrator

The Super Administrator has the highest level of access in the system. This user can perform all Admin functions and additionally manage all user accounts — create, edit, assign programs, change roles, and delete users. The Super Admin can view comprehensive audit logs with search and filter capabilities. All actions performed by this user are recorded in the audit trail.

#### Administrator

The Administrator manages the election process. This user can create, edit, and delete elections; add positions and candidates to elections; assign specific programs to elections for program-based voting restrictions; activate, close, or reopen elections; and view election results with turnout statistics. The Admin bypasses face verification during login and logs in directly with username and password.

#### Voter

The Voter is a registered student of ADSSU. This user registers through a three-step process: filling out a registration form, verifying their email via a 6-digit OTP code sent through the Brevo email API, and registering their face via webcam capture processed by AWS Rekognition. Alternatively, voters can sign in using Google OAuth with an @adssu.edu.ph institutional email (new Google users must also complete OTP and face registration). Voters must select their academic program during registration or profile setup — this is a one-time selection that is permanently locked after the first choice. Voters can view only elections that are open to their program, cast one vote per position in each eligible election, view a verifiable voting receipt, view results after an election closes, edit their profile, and change their password via OTP verification. Voters undergo face verification via AWS Rekognition during every login.

#### Guest User (Non-authenticated Visitor)

A Guest User can access the registration page, login page, forgot password page (with OTP-based password reset), and the public vote receipt verification page. The receipt verification allows anyone with a valid verification token URL to confirm that a vote was recorded in the system without requiring authentication.

### C. Scope of the System

#### User Privileges

**Super Admin**
- Log in to the system using registered super admin credentials (bypasses face verification).
- Manage all user accounts — create, edit, assign program, change role, change status, and delete users. Deleting a user also removes their face data from AWS Rekognition.
- View and search audit logs with category filter and date range filter.
- Perform all Admin privileges listed below.
- Log out.

**Admin**
- Log in to the Admin Dashboard using registered admin credentials (bypasses face verification).
- Create new elections with title, description, start/end dates, and program restrictions.
- Add positions (President, Vice President, Secretary, etc.) to elections with display order.
- Add candidates to each position with name, party affiliation, and campaign platform.
- Assign specific programs to elections or leave open for all programs.
- Activate, close, or reopen elections by changing their status. Email notifications are sent to eligible voters when elections are activated or results are published.
- View election results with vote counts, winner indicators, per-candidate percentages, margin of victory, eligible voters, and turnout percentage.
- View and search audit logs.
- Log out.

**Voter**
- Register using a three-step process:
  1. Fill registration form: full name, student ID (M- prefix format), email (@adssu.edu.ph), program selection, username, and password (minimum 8 characters).
  2. Verify email via 6-digit OTP sent through Brevo API (10-minute expiry, resend available, rate-limited to 3 attempts per 10 minutes).
  3. Complete face registration via webcam capture (multiple frames) processed by AWS Rekognition.
- Alternatively, sign in using Google OAuth with an @adssu.edu.ph account (new users must complete OTP + face registration).
- Select academic program once (first-time selection only — permanently locked after initial choice).
- Log in using username/password followed by face verification via AWS Rekognition (99% similarity threshold).
- View active elections filtered by assigned program (only eligible elections shown).
- Cast one vote per position in an eligible election (requires both Student ID and Program set).
- View voting receipt with encrypted verification token after voting.
- Verify a vote receipt publicly using the token URL (no login required).
- View election results after an election is closed.
- Edit profile to update name and student ID.
- Change password via OTP email verification.
- Reset a forgotten password via OTP email verification.
- Cannot change program after initial selection — must contact an administrator.
- Log out.

**Guest User (Non-authenticated)**
- Access the registration page.
- Access the login page.
- Access the forgot password page and reset password via OTP.
- Verify a vote receipt publicly using a verification token URL.

### D. Technology Stack

#### Front-End Technologies

- **HTML5** — The standard markup language used for structuring the content of web pages. All views are rendered as HTML5 documents through Laravel's Blade templating engine.
- **Tailwind CSS 3.x (CDN)** — A utility-first CSS framework used for building responsive and modern user interfaces. Loaded via CDN for rapid development without build steps.
- **Alpine.js 3.x (CDN)** — A lightweight JavaScript framework used for reactive UI components such as modals, sidebar toggles, OTP input forms, dropdown menus, and confirmation dialogs. Provides declarative behavior directly in HTML attributes.
- **JavaScript (Webcam API)** — Native browser JavaScript used for accessing the user's webcam during face registration and face verification, capturing frames as base64-encoded images for server processing.

#### Back-End Technologies

- **PHP 8.x** — The server-side scripting language used as the foundation for the Laravel framework. Handles all business logic, request processing, and database interactions.
- **Laravel 10.x** — A full-stack PHP web application framework following the Model-View-Controller (MVC) architectural pattern. Provides routing, middleware, Eloquent ORM, Blade templating, session management, CSRF protection, and authentication scaffolding.
- **Blade Templating Engine** — Laravel's built-in templating engine used for rendering server-side HTML views with template inheritance, components, and conditional directives.
- **Eloquent ORM** — Laravel's built-in Object-Relational Mapping system used for database queries, model relationships (hasMany, belongsTo, belongsToMany, morphTo), and data manipulation through PHP objects instead of raw SQL.
- **Laravel Socialite** — A Laravel package that provides OAuth authentication with Google, enabling institutional Google sign-in restricted to @adssu.edu.ph domain.
- **AWS SDK for PHP** — The Amazon Web Services SDK used to communicate with AWS Rekognition for face recognition operations (IndexFaces, SearchFacesByImage, DeleteFaces).
- **Brevo API (Sendinblue)** — A transactional email service accessed via HTTP API for delivering OTP verification codes during registration, Google sign-up, password reset, and password changes.

#### Database Technologies

- **MySQL 8.x** — The relational database management system used to store all persistent data. The database is named `online_voting_system` and contains 9 tables using the InnoDB engine. All passwords and OTP codes are stored in bcrypt-hashed form. The database supports foreign key constraints with CASCADE and SET NULL delete rules for referential integrity.

#### External Services & APIs

- **AWS Rekognition** — Amazon's cloud-based computer vision service used for face recognition. The system maintains a face collection and uses IndexFaces during registration, SearchFacesByImage during login (99% threshold), and DeleteFaces when users are removed.
- **Brevo API (v3)** — Transactional email service for OTP delivery via HTTP POST to `https://api.brevo.com/v3/smtp/email`.
- **Google OAuth 2.0** — Social authentication restricted to @adssu.edu.ph institutional emails via the `hd` (hosted domain) parameter.
- **Railway** — Cloud platform-as-a-service (PaaS) used for production deployment with Docker containers and managed MySQL databases.

---

## CHAPTER 2 – SYSTEM ARCHITECTURE

### A. System Architecture Diagram

**Prompt for app.diagrams.net:**

> Create a 3-tier architecture diagram for a Laravel web application called "ADSSU Online Voting System" with the following layers:
>
> **Tier 1 - Client (Browser):** Show a browser icon labeled "Web Browser (Chrome/Firefox/Edge)" with sub-items: "HTML5 + Tailwind CSS 3.x", "Alpine.js 3.x", "Webcam API (Face Capture)", "Google OAuth 2.0 Redirect". Arrow labeled "HTTP Request/Response" going down.
>
> **Tier 2 - Application Server (Laravel 10.x / PHP 8.x):** Show a server box with internal components: "Routes (web.php)" → "Middleware (auth, role, single-device)" → "Controllers (Auth, FaceAuth, Election, Vote, User, Profile, Position, Candidate, AuditLog)" → "Services (AwsRekognition, Notification)" → "Eloquent Models (User, Election, Program, Position, Candidate, Vote, OtpVerification, AuditLog)" → "Blade Views". Arrow labeled "Eloquent Queries (SQL)" going down.
>
> **Tier 3 - Database Server (MySQL 8.x):** Show a database cylinder labeled "online_voting_system" with 9 tables listed: users, elections, programs, election_program, positions, candidates, votes, otp_verifications, audit_logs.
>
> **External Services (side panel):** Show three service boxes: "AWS Rekognition (Face Recognition)", "Brevo API (Email OTP)", "Google OAuth 2.0". Connect each to the Application Server with labeled arrows.
>
> Use green/emerald color theme (#047857, #059669, #10B981) to match the ADSSU branding.

[Screenshot Placeholder: System Architecture Diagram]

### Discussion

#### Components Involved

The ADSSU Online Voting System consists of the following major components:

**Client (Web Browser)** — The user interface layer rendered in the browser using HTML5, Tailwind CSS, and Alpine.js. Handles user interactions, form submissions, webcam capture for face authentication, and Google OAuth redirects.

**Application Server (Laravel 10.x)** — The core application layer built with PHP 8.x and the Laravel framework. Contains 9 controllers, 8 Eloquent models, 3 service classes, and 2 custom middleware. Processes all business logic including authentication, authorization, election management, voting, and audit logging.

**Database Server (MySQL 8.x)** — The persistence layer storing all application data across 9 tables with InnoDB engine. Handles relational data with foreign key constraints, cascade deletes, and indexing for query optimization.

**AWS Rekognition** — External cloud service for biometric face recognition. Maintains a face collection (`adssu-faces`) for indexing and searching facial data.

**Brevo API** — External transactional email service for delivering OTP verification codes via HTTP API.

**Google OAuth 2.0** — External authentication service for institutional Google sign-in.

#### Functions of Each Component

**Routes (routes/web.php)** — Defines approximately 30 URL endpoints organized into 4 groups: guest routes (login, register, OTP, face, forgot password), public routes (receipt verification), authenticated routes (profile, elections, voting, results), and role-restricted routes (admin election management, super admin user management, audit logs).

**Middleware** — Three layers of request filtering:
- `auth` — Ensures the user is authenticated before accessing protected routes.
- `CheckRole` — Enforces role-based access control. Accepts comma-separated roles (e.g., `role:super_admin,admin`) and aborts with 403 if the user's role does not match.
- `CheckSingleDevice` — Validates the session token against the user's stored session_token to prevent concurrent logins from multiple devices.

**Controllers** — 9 controllers handle all HTTP request processing:
- `AuthController` — Login, registration with OTP, Google OAuth, forgot password, logout.
- `FaceAuthController` — Face registration via AWS Rekognition IndexFaces and face verification via SearchFacesByImage.
- `ElectionController` — CRUD operations for elections with program restrictions and email notifications.
- `VoteController` — Ballot display, vote submission with DB transactions, receipt generation with encrypted tokens, public receipt verification, and results with statistics.
- `UserController` — User CRUD with AWS face cleanup on delete (Super Admin only).
- `ProfileController` — Profile editing with one-time program lock and password change with OTP.
- `PositionController` — Position CRUD within elections.
- `CandidateController` — Candidate CRUD within positions.
- `AuditLogController` — Audit log listing with search, category filter, and date range filter.

**Models** — 8 Eloquent models define the data structure:
- `User` — Relationships: belongsTo(Program), hasMany(Vote). Helper methods: isVoter(), isAdmin(), isSuperAdmin(), isAdminOrAbove(), hasFace(), getFaceIds().
- `Election` — Relationships: hasMany(Position), hasMany(Vote), belongsToMany(Program). Helper methods: isAccessibleBy(user), isOpenToAll().
- `Program` — Relationships: hasMany(User), belongsToMany(Election).
- `Position` — Relationships: belongsTo(Election), hasMany(Candidate), hasMany(Vote).
- `Candidate` — Relationships: belongsTo(Position), hasMany(Vote).
- `Vote` — Relationships: belongsTo(User), belongsTo(Election), belongsTo(Position), belongsTo(Candidate).
- `OtpVerification` — Helper methods: isExpired(), getFormData().
- `AuditLog` — Relationships: belongsTo(User), morphTo(subject). Static helper: log(action, description, subject).

**Services** — 3 service classes encapsulate external API communication:
- `AwsRekognitionService` — AWS Rekognition client wrapping ensureCollection(), indexFace(), indexFaces(), searchFace(), deleteFace(), deleteFaces().
- `NotificationService` — Handles email notifications for election activation and results publication.
- `FaceRecognitionService` — Legacy face recognition service (fallback).

#### Data Flow Between Components

1. The User interacts with the system through the Web Browser, which sends HTTP requests (GET/POST/PUT/DELETE) to the Laravel Application Server.
2. The request passes through Middleware: first `auth` checks if the user is logged in, then `CheckSingleDevice` validates the session token, then `CheckRole` verifies the user has the required role.
3. The Router matches the URL to a Controller method based on the route definitions in `routes/web.php`.
4. The Controller processes the request using Eloquent Models to query or modify the MySQL Database, and may call Service classes to communicate with external APIs (AWS Rekognition for face operations, Brevo for email delivery).
5. The Controller passes data to a Blade View, which renders HTML and returns it as an HTTP response to the browser.
6. For AJAX requests (face registration, face verification, password change OTP), the Controller returns JSON responses instead of Blade views.

#### Deployment and Installation Setup

- The application is deployed to Railway using a custom Dockerfile based on `php:8.2-cli`.
- Docker container installs PHP extensions: `pdo_mysql`, `mbstring`, `xml`, `bcmath`.
- Composer installs production dependencies with `--no-dev --optimize-autoloader`.
- Container startup runs `php artisan migrate --force` and `php artisan db:seed --force` automatically.
- Railway provides a managed MySQL 8.x database instance with automatic credential injection.
- Railway provisions HTTPS certificates automatically for secure connections.
- Environment variables are configured through Railway's dashboard for production secrets (database credentials, Google OAuth keys, AWS credentials, Brevo API key).

---

## CHAPTER 3 – UNIFIED MODELING LANGUAGE (UML)

### A. Introduction to UML

#### Purpose of UML

Unified Modeling Language (UML) is a standardized visual modeling language used in software engineering to specify, visualize, construct, and document the artifacts of a software system. In the context of the ADSSU Online Voting System, UML diagrams serve as a blueprint that clearly communicates the system's structure, behavior, and interactions to developers, stakeholders, and instructors.

#### Importance of UML in System Development

UML plays a critical role in system development by:
- Providing a clear visual representation of system requirements before coding begins.
- Identifying all actors, their roles, and the functionalities they can access.
- Documenting the step-by-step interaction flow between users, the application server, external services, and the database.
- Serving as a reference for testing and validation — each use case and sequence diagram maps directly to testable system functionality.

#### UML Diagrams Used in the Project

The ADSSU Online Voting System uses two types of UML diagrams:
- **Use Case Diagram** — Shows the actors (Super Admin, Admin, Voter, Guest) and the actions (use cases) they can perform within the system, along with include and extend relationships.
- **Sequence Diagrams** — Shows the time-ordered interactions between actors, the application server, external services (AWS Rekognition, Brevo API), and the database for each identified use case.

### B. Use Case Diagram

**Prompt for app.diagrams.net:**

> Create a UML Use Case Diagram for the "ADSSU Online Voting System" with four actors and their use cases:
>
> **Actor 1 - Guest (left side, top):**
> - Register Account (with OTP + Face)
> - Login
> - Forgot Password (OTP Reset)
> - Verify Vote Receipt (Public)
>
> **Actor 2 - Voter (left side, bottom):**
> - Login with Face Verification
> - Edit Profile (Update Program — One-Time)
> - Change Password (with OTP)
> - View Active Elections (Filtered by Program)
> - Cast Vote
> - View Voting Receipt
> - View Results
> - Logout
>
> **Actor 3 - Admin (right side):**
> - Login (No Face Required)
> - Create Election
> - Add Position to Election
> - Add Candidate to Position
> - Manage Election Programs (Assign/Remove)
> - Activate/Close Election
> - View Results & Statistics
> - View Audit Logs
> - Logout
>
> **Actor 4 - Super Admin (right side, extends Admin):**
> - All Admin use cases (use <<extend>> or inheritance arrow)
> - Manage Users (Create, Edit Program, Delete)
>
> **System boundary:** Draw a rectangle labeled "ADSSU Online Voting System" containing all use cases. Use include relationships:
> - "Register Account" <<include>> "Verify Email OTP"
> - "Register Account" <<include>> "Register Face (AWS)"
> - "Login" <<include>> "Verify Face (AWS)" (for voters only)
> - "Cast Vote" <<include>> "Check Program Eligibility"
> - "View Active Elections" <<include>> "Filter by Program"
> - "Change Password" <<include>> "Verify OTP"
>
> Use green/emerald color theme to match ADSSU branding.

[Screenshot Placeholder: Use Case Diagram]

#### Discussion

##### Purpose of the Use Case Diagram

The Use Case Diagram provides a high-level visual representation of all functional requirements in the ADSSU Online Voting System. It shows which actors can perform which actions and how certain actions depend on others through include and extend relationships.

##### Responsibilities of Each Actor

**Guest** — A non-authenticated visitor who can register a new account (3-step: form → OTP → face), log in, reset a forgotten password via OTP, or verify a vote receipt publicly.

**Voter** — A registered student who can log in with face verification, manage their profile (one-time program selection), change password with OTP, view program-filtered elections, cast votes, view receipts, view results, and log out.

**Admin** — A system administrator who can log in without face verification, manage elections (create, edit, activate, close, delete), manage positions and candidates, assign program restrictions, view results with statistics, view audit logs, and log out.

**Super Admin** — Inherits all Admin capabilities and additionally manages user accounts (create, edit programs, change roles, delete with AWS face cleanup).

##### System Functionalities Represented by Each Use Case

- **Register Account** — Three-step process: form validation → OTP email verification → face registration via AWS Rekognition. Includes "Verify Email OTP" and "Register Face" as required sub-processes.
- **Login with Face Verification** — Two-step authentication: password check → webcam face verification via AWS Rekognition SearchFacesByImage with 99% similarity threshold.
- **Cast Vote** — Validates voter eligibility (active election, program match, student ID set, not already voted), displays ballot, submits votes in a database transaction, generates encrypted receipt.
- **View Results** — Queries vote counts with SQL JOINs and GROUP BY, calculates per-candidate percentages, margins, and program-aware turnout statistics.
- **Manage Users** — Super Admin CRUD for user accounts with AWS Rekognition face cleanup on deletion.
- **Forgot Password** — OTP-based password reset flow: email input → OTP sent via Brevo → verify OTP → set new password.
- **View Audit Logs** — Paginated log viewer with search, action category filter, and date range filter.
- **Verify Vote Receipt** — Public endpoint decrypts encrypted token to confirm vote existence.

### C. Use Case Descriptions

**Use Case 1: Voter Registration with OTP & Face (CREATE)**

| Field | Description |
|---|---|
| Use Case Name | Voter Registration with OTP & Face |
| Actor | Guest (Student) |
| Description | A student creates a new voter account through a three-step process: personal details form → OTP email verification → face registration via AWS Rekognition |
| Pre-conditions | The student must have a valid @adssu.edu.ph institutional email address and a webcam |
| Main Flow | 1. Student navigates to the registration page. 2. Student fills in: Full Name, Student ID (M- prefix), Email (@adssu.edu.ph), Program/Course (dropdown grouped by college), Username, and Password (min 8 characters). 3. System validates inputs and checks email domain. 4. System generates a 6-digit OTP, hashes it, and stores it in otp_verifications. 5. System sends OTP via Brevo API. 6. Student enters OTP on verification page. 7. System verifies OTP. 8. Student is redirected to face registration page. 9. System captures multiple webcam frames. 10. Server sends frames to AWS Rekognition IndexFaces. 11. System creates user with aws_face_ids. 12. System logs user in and redirects to dashboard. |
| Post-conditions | A new user record with role='voter', program_id, and aws_face_ids exists. OTP record deleted. Audit log created. |
| Alternative Flow | Invalid email domain → rejected. Duplicate username/email → validation error. Expired OTP → resend available. No face detected → retry prompt. |

---

**Use Case 2: Admin Login (READ/AUTH)**

| Field | Description |
|---|---|
| Use Case Name | Admin Login |
| Actor | Admin / Super Admin |
| Description | Admin authenticates using username and password. Bypasses face verification entirely. |
| Pre-conditions | Admin account must exist with role 'admin' or 'super_admin' |
| Main Flow | 1. Admin enters username and password. 2. System verifies credentials via bcrypt. 3. System checks isAdminOrAbove() — bypasses face step. 4. System generates session token. 5. System creates authenticated session. 6. System logs audit entry. 7. Redirects to Elections Management dashboard. |
| Post-conditions | Admin is authenticated with session token for single-device enforcement |
| Alternative Flow | Invalid credentials → error message. Google-only account → prompts Google Sign-In. |

---

**Use Case 3: Voter Login with Face Verification (READ/AUTH)**

| Field | Description |
|---|---|
| Use Case Name | Voter Login with Face Verification |
| Actor | Voter (Student) |
| Description | Voter authenticates using username/password followed by face verification via AWS Rekognition |
| Pre-conditions | Voter account must exist with AWS face IDs registered |
| Main Flow | 1. Voter enters username and password. 2. System verifies credentials. 3. System checks hasFace(). 4. System redirects to face verification page. 5. Webcam captures image. 6. Server calls AWS Rekognition SearchFacesByImage (99% threshold). 7. System verifies matched face_id belongs to this user. 8. System creates session token and logs in. 9. Audit log created with similarity score. |
| Post-conditions | Voter authenticated with biometric verification confirmed |
| Alternative Flow | Legacy users without face → direct login with re-registration prompt. Face mismatch → retry. |

---

**Use Case 4: Google OAuth Login with OTP & Face (READ/AUTH/CREATE)**

| Field | Description |
|---|---|
| Use Case Name | Google OAuth Login with OTP & Face |
| Actor | Voter / Admin |
| Description | User authenticates via institutional Google account. New users must complete OTP + face registration. |
| Pre-conditions | Valid @adssu.edu.ph Google account |
| Main Flow | 1. User clicks "Sign in with Google". 2. System redirects to Google OAuth with hd=adssu.edu.ph. 3. User authorizes. 4. System receives user info. 5. If existing user with face: face verification. 6. If existing user without face: direct login. 7. If new user: OTP verification → face registration → account creation. |
| Post-conditions | User logged in. New Google users have verified email and registered face. |
| Alternative Flow | Non-@adssu.edu.ph email → Access Denied page. |

---

**Use Case 5: Create Election (CREATE)**

| Field | Description |
|---|---|
| Use Case Name | Create Election |
| Actor | Admin / Super Admin |
| Description | Admin creates a new election with optional program restrictions |
| Pre-conditions | Authenticated with role 'admin' or 'super_admin' |
| Main Flow | 1. Admin clicks "New Election". 2. Modal form: Title, Description, Start Date, End Date, Program checkboxes. 3. System validates and creates election with status='pending'. 4. System attaches programs to election_program pivot. 5. Audit log created. 6. Redirect with success. |
| Post-conditions | Election record exists. Program restrictions stored in pivot table. |
| Alternative Flow | Validation errors if required fields missing or dates invalid. |

---

**Use Case 6: Cast Vote (CREATE)**

| Field | Description |
|---|---|
| Use Case Name | Cast Vote |
| Actor | Voter (Student) |
| Description | Voter casts ballot in an eligible election |
| Pre-conditions | Election active. Voter has student_id and program_id. Program matches. Not already voted. |
| Main Flow | 1. Voter clicks active election. 2. System checks profile completeness. 3. System checks program eligibility. 4. System checks duplicate vote. 5. System displays ballot. 6. Voter selects candidates. 7. System creates votes in DB::transaction. 8. Audit log created. 9. Redirect to receipt with encrypted token. |
| Post-conditions | Vote records in votes table. Encrypted receipt generated. Cannot vote again. |
| Alternative Flow | Incomplete profile → redirect to profile. Restricted election → error. Already voted → shows receipt. |

---

**Use Case 7: View Results (READ)**

| Field | Description |
|---|---|
| Use Case Name | View Results |
| Actor | Voter / Admin / Super Admin |
| Description | User views tallied election results with statistics |
| Pre-conditions | Voters: election closed + program eligible. Admins: active or closed. |
| Main Flow | 1. User navigates to Results. 2. System lists elections. 3. User clicks "View Results". 4. System queries vote counts with SQL JOIN + GROUP BY. 5. System calculates per-candidate percentages and margins. 6. System calculates program-aware eligible voters and turnout. 7. Displays results with progress bars and winner badges. |
| Post-conditions | Results displayed. No data modified. |
| Alternative Flow | Admins see active + closed elections. Voters see only closed + eligible. |

---

**Use Case 8: Manage Users (CREATE/READ/UPDATE/DELETE)**

| Field | Description |
|---|---|
| Use Case Name | Manage Users |
| Actor | Super Admin |
| Description | Super Admin manages all user accounts |
| Pre-conditions | Authenticated with role 'super_admin' |
| Main Flow | 1. Super Admin navigates to Users page. 2. System shows all users. 3. Create: fill form with program dropdown and role select. 4. Edit: modify fields including program and role. 5. Delete: confirm deletion. System calls AWS Rekognition DeleteFaces to remove face records. 6. Audit logs created for each action. |
| Post-conditions | User created, updated, or deleted. Face data cleaned from AWS. |
| Alternative Flow | Search filters by name/email/username. Role filter narrows results. Cannot delete own account. |

---

**Use Case 9: Edit Profile (UPDATE)**

| Field | Description |
|---|---|
| Use Case Name | Edit Profile |
| Actor | Voter / Admin / Super Admin |
| Description | User edits profile. For voters, program is a one-time selection that locks permanently. |
| Pre-conditions | Authenticated |
| Main Flow | 1. User navigates to Profile. 2. System checks program lock: $programLocked = isVoter() && program_id !== null. 3. If voter without program: editable dropdown with warning. If voter with program: locked field with lock icon. If admin: always editable. 4. User edits name, student ID. 5. System enforces one-time lock on server side. |
| Post-conditions | Profile updated. Voter program locked if set for first time. |
| Alternative Flow | Admin/Super Admin can always change program. Student ID validated with M- prefix. |

---

**Use Case 10: Forgot Password (UPDATE)**

| Field | Description |
|---|---|
| Use Case Name | Forgot Password |
| Actor | Guest |
| Description | User resets forgotten password via OTP email verification |
| Pre-conditions | Account must exist with valid email |
| Main Flow | 1. User enters email. 2. System generates OTP and sends via Brevo. 3. User enters OTP + new password + confirmation. 4. System verifies OTP and updates password. 5. OTP record deleted. 6. Redirect to login. |
| Post-conditions | Password updated. OTP cleaned up. |
| Alternative Flow | Non-existent email → generic message (prevents enumeration). Expired OTP → resend. Rate-limited: 3 per 10 minutes. |

---

**Use Case 11: Password Change with OTP (UPDATE)**

| Field | Description |
|---|---|
| Use Case Name | Password Change with OTP |
| Actor | Voter / Admin / Super Admin |
| Description | Authenticated user changes password via OTP |
| Pre-conditions | Authenticated |
| Main Flow | 1. User enters current password. 2. System verifies and sends OTP via Brevo (AJAX). 3. User enters OTP + new password + confirmation. 4. System verifies OTP and updates password (AJAX). |
| Post-conditions | Password updated. OTP cleaned up. |
| Alternative Flow | Wrong current password → error. Expired OTP → retry. Min 8 characters. |

---

**Use Case 12: Verify Vote Receipt (READ)**

| Field | Description |
|---|---|
| Use Case Name | Verify Vote Receipt |
| Actor | Guest / Any User |
| Description | Anyone with a verification URL can confirm a vote was recorded |
| Pre-conditions | Valid encrypted verification token |
| Main Flow | 1. User accesses /verify-receipt?token=... 2. System decrypts token (voter_id + election_id). 3. System looks up vote record. 4. Displays voter name, election title, reference code, timestamp. |
| Post-conditions | Vote confirmed. No candidate choices revealed. No data modified. |
| Alternative Flow | Invalid token → 400 error. Missing vote → 404 error. No login required. |

---

**Use Case 13: View Audit Logs (READ)**

| Field | Description |
|---|---|
| Use Case Name | View Audit Logs |
| Actor | Admin / Super Admin |
| Description | Admin views chronological record of all system actions |
| Pre-conditions | Authenticated with role 'admin' or 'super_admin' |
| Main Flow | 1. Navigate to Audit Logs. 2. System shows paginated logs (25/page) newest first. 3. Each entry: timestamp, user, action, description, IP. 4. Search by description, action, or username. 5. Filter by category (auth, election, vote, user). 6. Filter by date range. |
| Post-conditions | Logs displayed. No data modified. |
| Alternative Flow | Empty results → "no logs found". Query params preserved in pagination. |

---

**Use Case 14: Logout**

| Field | Description |
|---|---|
| Use Case Name | Logout |
| Actor | Voter / Admin / Super Admin |
| Description | User ends their authenticated session |
| Pre-conditions | Currently authenticated |
| Main Flow | 1. User clicks "Sign Out". 2. System creates audit log. 3. System destroys session. 4. Redirect to login. |
| Post-conditions | Session invalidated. Must log in again. |

---

## CHAPTER 4 – SEQUENCE DIAGRAMS

### A. Sequence Diagrams

Each sequence diagram shows the time-ordered interactions between the Actor, Application Server, External Services, and Database for a specific use case. The lifelines represent the participants, and the arrows represent messages passed between them.

#### Discussion

The three main participants in every interaction are:

**User (Browser)** — The person interacting through a web browser. Actions are sent as HTTP requests.

**Laravel Application Server (PHP 8.x)** — The middle layer that processes requests through routes, middleware, controllers, services, and models, and returns rendered views or JSON responses.

**External Services** — AWS Rekognition for face recognition, Brevo API for OTP emails, and Google OAuth for social login.

**MySQL Database** — Stores all persistent data across 9 tables. Receives SQL queries and returns result sets.

---

**Sequence Diagram 1: Register Voter Account with OTP & Face (CREATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with five lifelines: "Guest (Browser)", "Laravel Server (AuthController)", "Brevo API", "Laravel Server (FaceAuthController)", "MySQL Database". Steps: 1. Guest sends GET /register. 2. Server queries programs. 3. DB returns programs. 4. Server returns register view. 5. Guest fills form and sends POST /register. 6. Server validates input + @adssu.edu.ph check. 7. Server generates 6-digit OTP, hashes it. 8. Server inserts into otp_verifications. 9. Server sends OTP via Brevo API. 10. Brevo delivers email. 11. Server redirects to /register/verify-otp. 12. Guest enters OTP and sends POST /register/verify-otp. 13. Server queries otp_verifications. 14. Server checks expiry + Hash::check(otp). 15. Server stores form data in session, deletes OTP record. 16. Server redirects to /register/face. 17. Guest captures face via webcam. 18. Browser sends POST /register/face with images[]. 19. FaceAuthController calls AWS ensureCollection(). 20. FaceAuthController calls AWS indexFaces(). 21. AWS returns face IDs. 22. Server creates user with aws_face_ids. 23. Server inserts audit_logs. 24. Server returns JSON {success, redirect}. Title: "Figure 1: Sequence Diagram — Register Voter Account with OTP & Face (CREATE)"

[Screenshot Placeholder: Sequence Diagram 1]

---

**Sequence Diagram 2: Login as Voter with Face Verification (READ/AUTH)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with four lifelines: "Voter (Browser)", "Laravel Server (AuthController)", "Laravel Server (FaceAuthController)", "MySQL Database". Steps: 1. Voter sends POST /login with username + password. 2. Server queries users WHERE username. 3. DB returns user. 4. Server checks Hash::check(password). 5. Server checks isAdminOrAbove() = false. 6. Server checks hasFace() = true. 7. Server stores user_id in session, redirects to /login/face. 8. Voter webcam captures image. 9. Browser sends POST /login/face with image. 10. FaceAuthController calls AWS searchFacesByImage(threshold: 99%). 11. AWS returns matched face_id + similarity. 12. Server checks face_id in user.getFaceIds(). 13. Server creates session_token, Auth::login(). 14. Server inserts audit_logs. 15. Server returns JSON {success, redirect}. Title: "Figure 2: Sequence Diagram — Login as Voter with Face Verification (READ/AUTH)"

[Screenshot Placeholder: Sequence Diagram 2]

---

**Sequence Diagram 3: Login as Admin (READ/AUTH)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Admin (Browser)", "Laravel Server (AuthController)", "MySQL Database". Steps: 1. Admin sends POST /login. 2. Server queries users WHERE username. 3. DB returns user with role admin/super_admin. 4. Server checks Hash::check(password). 5. Server checks isAdminOrAbove() = true → bypasses face. 6. Server generates session_token, stores in user record. 7. Server calls Auth::login(). 8. Server inserts audit_logs. 9. Server redirects to Elections dashboard. Title: "Figure 3: Sequence Diagram — Login as Admin (READ/AUTH)"

[Screenshot Placeholder: Sequence Diagram 3]

---

**Sequence Diagram 4: Google OAuth Login with OTP & Face (CREATE/AUTH)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with five lifelines: "Guest (Browser)", "Laravel Server (AuthController)", "Google OAuth", "Brevo API", "MySQL Database". Steps: 1. Guest clicks "Sign In with Google". 2. Server redirects to Google OAuth with hd=adssu.edu.ph. 3. Google shows consent. 4. User authorizes. 5. Google sends callback. 6. Server gets user info. 7. Server checks @adssu.edu.ph domain. 8. Alt [Existing with face]: redirect to face verify. Alt [Existing no face]: direct login. Alt [New user]: generate OTP → store in otp_verifications → send via Brevo → redirect to Google OTP page → verify → face registration → create user → login. Title: "Figure 4: Sequence Diagram — Google OAuth Login (CREATE/AUTH)"

[Screenshot Placeholder: Sequence Diagram 4]

---

**Sequence Diagram 5: Cast Vote (CREATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Voter (Browser)", "Laravel Server (VoteController)", "MySQL Database". Steps: 1. Voter sends GET /vote/{election}. 2. Server checks student_id AND program_id set. 3. Server checks election status = active. 4. Server queries election_program for program eligibility. 5. Server queries votes for duplicate check. 6. Server loads positions + candidates. 7. Server returns ballot view. 8. Voter selects candidates, sends POST /vote/{election}. 9. Server re-validates eligibility. 10. Server begins DB::transaction. 11. Server inserts vote per position. 12. DB confirms. 13. Server commits. 14. Server inserts audit_logs. 15. Server generates encrypted receipt token = Crypt::encryptString(voter_id|election_id). 16. Redirects to receipt page. Title: "Figure 5: Sequence Diagram — Cast Vote (CREATE)"

[Screenshot Placeholder: Sequence Diagram 5]

---

**Sequence Diagram 6: View Results (READ)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "User (Browser)", "Laravel Server (VoteController)", "MySQL Database". Steps: 1. User sends GET /results/{election}. 2. Server checks role + program access. 3. Server executes raw SQL: positions LEFT JOIN candidates LEFT JOIN votes, GROUP BY. 4. DB returns vote_count per candidate. 5. Server computes vote_pct, pos_total, margin. 6. Server queries eligible voter count (program-aware). 7. Server computes turnout %. 8. Server returns results view with stats. Title: "Figure 6: Sequence Diagram — View Results (READ)"

[Screenshot Placeholder: Sequence Diagram 6]

---

**Sequence Diagram 7: Edit Profile (UPDATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "User (Browser)", "Laravel Server (ProfileController)", "MySQL Database". Steps: 1. User sends GET /profile. 2. Server loads user + program. 3. Server checks $programLocked = isVoter() && program_id !== null. 4. Server queries programs. 5. Server returns profile view with $programLocked flag. 6. User edits fields, sends PUT /profile. 7. Server validates (student_id regex /^M-/i). 8. Server enforces one-time lock: if voter and program_id is null, sets it; otherwise ignores. 9. Server updates user. 10. Redirects with success. Title: "Figure 7: Sequence Diagram — Edit Profile (UPDATE)"

[Screenshot Placeholder: Sequence Diagram 7]

---

**Sequence Diagram 8: Forgot Password with OTP (UPDATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with four lifelines: "Guest (Browser)", "Laravel Server (AuthController)", "Brevo API", "MySQL Database". Steps: 1. Guest sends POST /forgot-password with email. 2. Server queries users WHERE email. 3. Server generates OTP, stores hashed in otp_verifications (type=password_reset). 4. Server sends OTP via Brevo API. 5. Guest enters OTP + new password + confirmation, sends POST /reset-password. 6. Server verifies OTP. 7. Server updates user.password with Hash::make(). 8. Server deletes OTP record. 9. Redirects to login. Title: "Figure 8: Sequence Diagram — Forgot Password (UPDATE)"

[Screenshot Placeholder: Sequence Diagram 8]

---

**Sequence Diagram 9: Create Election (CREATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Admin (Browser)", "Laravel Server (ElectionController)", "MySQL Database". Steps: 1. Admin opens "New Election" modal. 2. Admin fills form + selects programs. 3. Admin sends POST /elections. 4. Server validates. 5. Server inserts election (status=pending). 6. Server attaches program_ids to election_program pivot. 7. Server inserts audit_logs. 8. Redirects with success. Title: "Figure 9: Sequence Diagram — Create Election (CREATE)"

[Screenshot Placeholder: Sequence Diagram 9]

---

**Sequence Diagram 10: Manage Positions & Candidates (CREATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Admin (Browser)", "Laravel Server (Position/CandidateController)", "MySQL Database". Steps: 1. Admin sends POST /positions with election_id, title, max_votes. 2. Server validates + inserts position. 3. Admin sends POST /candidates with position_id, full_name, party, platform. 4. Server validates + inserts candidate. 5. Server redirects back to election show page. Title: "Figure 10: Sequence Diagram — Manage Positions & Candidates (CREATE)"

[Screenshot Placeholder: Sequence Diagram 10]

---

**Sequence Diagram 11: Manage Election Programs (UPDATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Admin (Browser)", "Laravel Server (ElectionController)", "MySQL Database". Steps: 1. Admin clicks "Programs" button. 2. Modal shows checkboxes. 3. Admin sends PUT /elections/{id} with program_ids[]. 4. Server calls election->programs()->sync(program_ids). 5. DB syncs pivot records. 6. Server inserts audit_logs. 7. Redirects with success. Title: "Figure 11: Sequence Diagram — Manage Election Programs (UPDATE)"

[Screenshot Placeholder: Sequence Diagram 11]

---

**Sequence Diagram 12: Password Change with OTP (UPDATE)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with four lifelines: "User (Browser)", "Laravel Server (ProfileController)", "Brevo API", "MySQL Database". Steps: 1. User sends AJAX POST /profile/password/send-otp with current_password. 2. Server verifies current password. 3. Server generates OTP, stores in otp_verifications. 4. Server sends via Brevo. 5. Returns JSON {success}. 6. User sends AJAX POST /profile/password/verify-otp with otp + new_password. 7. Server verifies OTP. 8. Server updates password. 9. Deletes OTP record. 10. Returns JSON {success}. Title: "Figure 12: Sequence Diagram — Password Change with OTP (UPDATE)"

[Screenshot Placeholder: Sequence Diagram 12]

---

**Sequence Diagram 13: Verify Vote Receipt (READ)**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "Any User (Browser)", "Laravel Server (VoteController)", "MySQL Database". Steps: 1. User opens GET /verify-receipt?token=... 2. Server calls Crypt::decryptString(token). 3. Server queries users + elections + votes. 4. Server generates reference code. 5. Returns verify view with voter name, election title, reference code, timestamp. Note: No authentication required. Title: "Figure 13: Sequence Diagram — Verify Vote Receipt (READ)"

[Screenshot Placeholder: Sequence Diagram 13]

---

**Sequence Diagram 14: Logout**

> *Prompt for app.diagrams.net:*
> Create a UML Sequence Diagram with three lifelines: "User (Browser)", "Laravel Server (AuthController)", "MySQL Database". Steps: 1. User sends POST /logout. 2. Server inserts audit_logs (auth.logout). 3. Server calls Auth::logout(). 4. Server invalidates session. 5. Redirects to /login. Title: "Figure 14: Sequence Diagram — Logout"

[Screenshot Placeholder: Sequence Diagram 14]

---

## CHAPTER 5 – DATABASE DESIGN

### A. Entity Relationship Diagram (ERD)

#### Overview of Entities

The `online_voting_system` database has **9 tables**, all using the InnoDB engine:

- **users** — Stores user accounts with full name, email, username, hashed password, student ID, program assignment, Google OAuth ID, avatar, session token for single-device enforcement, AWS Rekognition face IDs, role (super_admin/admin/voter), and status.
- **elections** — Stores election campaigns with title, description, start/end dates, and status (pending/active/closed).
- **programs** — Stores all 27 ADSSU academic programs organized by 6 colleges with abbreviations. Seeded on deployment.
- **election_program** — Pivot table linking elections to their eligible programs (many-to-many). If no programs are linked, the election is open to all.
- **positions** — Stores voting positions within elections (e.g., President, Vice President) with display order and max votes.
- **candidates** — Stores candidates running for specific positions with name, party affiliation, platform, and optional photo.
- **votes** — Stores individual vote records linking a voter to their chosen candidate for a position in an election.
- **otp_verifications** — Transient table storing hashed OTP codes for email verification during registration, Google sign-up, password reset, and password changes. Records are deleted after successful verification.
- **audit_logs** — Stores chronological records of all administrative and authentication actions with polymorphic subject references for accountability and traceability.

#### Database Schema

| Table | Records | Primary Key | Foreign Keys | Description |
|---|---|---|---|---|
| users | Dynamic | id | program_id → programs.id | User accounts with roles and face data |
| elections | Dynamic | id | — | Election campaigns with dates and status |
| programs | 27 (seeded) | id | — | ADSSU academic programs by college |
| election_program | Dynamic | (election_id, program_id) | election_id → elections.id, program_id → programs.id | Pivot: elections ↔ programs |
| positions | Dynamic | id | election_id → elections.id | Positions within elections |
| candidates | Dynamic | id | position_id → positions.id | Candidates for positions |
| votes | Dynamic | id | voter_id → users.id, election_id → elections.id, position_id → positions.id, candidate_id → candidates.id | Individual vote records |
| otp_verifications | Transient | id | — | Hashed OTP codes (deleted after use) |
| audit_logs | Dynamic | id | user_id → users.id | Audit trail of all actions |

#### Data Dictionary

**users Table**

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | — | PRIMARY KEY, AUTO_INCREMENT | Unique user identifier |
| username | VARCHAR | 50 | UNIQUE, NOT NULL | Login username |
| password | VARCHAR | 255 | NOT NULL | Bcrypt hashed password |
| full_name | VARCHAR | 100 | NOT NULL | User's full name |
| email | VARCHAR | 100 | UNIQUE, NOT NULL | Institutional email (@adssu.edu.ph) |
| student_id | VARCHAR | 50 | NULLABLE, UNIQUE | Student ID number (M- prefix format) |
| program_id | BIGINT UNSIGNED | — | NULLABLE, FK → programs.id, ON DELETE SET NULL | User's academic program |
| google_id | VARCHAR | 255 | NULLABLE | Google OAuth identifier |
| avatar | VARCHAR | 255 | NULLABLE | Google profile picture URL |
| session_token | VARCHAR | 100 | NULLABLE | Token for single-device login enforcement |
| face_embedding | TEXT | — | NULLABLE | Legacy face embedding data (deprecated) |
| aws_face_id | VARCHAR | 255 | NULLABLE | Primary AWS Rekognition face ID |
| aws_face_ids | JSON | — | NULLABLE | Array of all AWS Rekognition face IDs |
| role | ENUM | — | NOT NULL, DEFAULT 'voter' | User role: super_admin, admin, voter |
| status | ENUM | — | NOT NULL, DEFAULT 'active' | Account status: active, inactive |
| created_at | TIMESTAMP | — | NULLABLE | Record creation timestamp |
| updated_at | TIMESTAMP | — | NULLABLE | Record update timestamp |

---

**elections Table**

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | — | PRIMARY KEY, AUTO_INCREMENT | Unique election identifier |
| title | VARCHAR | 200 | NOT NULL | Election title |
| description | TEXT | — | NULLABLE | Election description |
| start_date | DATE | — | NOT NULL | Voting start date |
| end_date | DATE | — | NOT NULL | Voting end date |
| status | ENUM | — | NOT NULL, DEFAULT 'pending' | Status: pending, active, closed |
| created_at | TIMESTAMP | — | NULLABLE | Record creation timestamp |
| updated_at | TIMESTAMP | — | NULLABLE | Record update timestamp |

---

**programs Table**

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | — | PRIMARY KEY, AUTO_INCREMENT | Unique program identifier |
| college | VARCHAR | 150 | NOT NULL | College name |
| name | VARCHAR | 200 | NOT NULL | Full program name |
| abbreviation | VARCHAR | 30 | NOT NULL | Program abbreviation (e.g., BSIT) |

---

**election_program Table (Pivot)**

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| election_id | BIGINT UNSIGNED | — | FK → elections.id, ON DELETE CASCADE | The election |
| program_id | BIGINT UNSIGNED | — | FK → programs.id, ON DELETE CASCADE | The eligible program |
| | | | PRIMARY KEY (election_id, program_id) | Composite primary key |

---

**positions Table**

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | — | PRIMARY KEY, AUTO_INCREMENT | Unique position identifier |
| election_id | BIGINT UNSIGNED | — | FK → elections.id, ON DELETE CASCADE | Parent election |
| title | VARCHAR | 100 | NOT NULL | Position title (e.g., President) |
| description | TEXT | — | NULLABLE | Position description |
| max_votes | INT | — | NOT NULL, DEFAULT 1 | Maximum votes allowed |
| display_order | INT | — | NOT NULL, DEFAULT 0 | Display order in ballot |
| created_at | TIMESTAMP | — | DEFAULT CURRENT_TIMESTAMP | Record creation timestamp |

---

**candidates Table**

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | — | PRIMARY KEY, AUTO_INCREMENT | Unique candidate identifier |
| position_id | BIGINT UNSIGNED | — | FK → positions.id, ON DELETE CASCADE | Parent position |
| full_name | VARCHAR | 100 | NOT NULL | Candidate's full name |
| party | VARCHAR | 100 | NULLABLE | Party or affiliation |
| platform | TEXT | — | NULLABLE | Campaign platform/statement |
| photo_url | VARCHAR | 255 | NULLABLE | URL to candidate's photo |
| created_at | TIMESTAMP | — | DEFAULT CURRENT_TIMESTAMP | Record creation timestamp |

---

**votes Table**

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | — | PRIMARY KEY, AUTO_INCREMENT | Unique vote identifier |
| voter_id | BIGINT UNSIGNED | — | FK → users.id, ON DELETE CASCADE | The voter who cast the vote |
| election_id | BIGINT UNSIGNED | — | FK → elections.id, ON DELETE CASCADE | The election voted in |
| position_id | BIGINT UNSIGNED | — | FK → positions.id, ON DELETE CASCADE | The position voted for |
| candidate_id | BIGINT UNSIGNED | — | FK → candidates.id, ON DELETE CASCADE | The selected candidate |
| voted_at | TIMESTAMP | — | DEFAULT CURRENT_TIMESTAMP | Timestamp of vote |

---

**otp_verifications Table**

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | — | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| email | VARCHAR | 100 | NOT NULL | Target email address |
| otp | VARCHAR | 255 | NOT NULL | Bcrypt-hashed 6-digit OTP code |
| form_data | TEXT | — | NOT NULL | JSON context: registration data, type, user_id |
| expires_at | TIMESTAMP | — | NOT NULL | OTP expiration (10 min from creation) |
| created_at | TIMESTAMP | — | DEFAULT CURRENT_TIMESTAMP | Record creation timestamp |

---

**audit_logs Table**

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | — | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| user_id | BIGINT UNSIGNED | — | FK → users.id, ON DELETE SET NULL, INDEXED | User who performed action |
| action | VARCHAR | 255 | NOT NULL, INDEXED | Action type (e.g., auth.login, vote.submitted) |
| description | TEXT | — | NOT NULL | Human-readable description |
| subject_type | VARCHAR | 255 | NULLABLE | Polymorphic type (e.g., App\Models\User) |
| subject_id | BIGINT UNSIGNED | — | NULLABLE | Polymorphic model ID |
| ip_address | VARCHAR | 45 | NULLABLE | Request IP address |
| created_at | TIMESTAMP | — | DEFAULT CURRENT_TIMESTAMP, INDEXED | Action timestamp |

#### Entity Relationship Diagram

**Prompt for app.diagrams.net:**

> Create an Entity Relationship Diagram (ERD) for the "online_voting_system" database with 9 tables:
>
> **users** (id PK, username, password, full_name, email, student_id, google_id, avatar, session_token, face_embedding, aws_face_id, aws_face_ids JSON, program_id FK, role ENUM, status ENUM, timestamps)
> **elections** (id PK, title, description, start_date, end_date, status ENUM, timestamps)
> **programs** (id PK, college, name, abbreviation)
> **election_program** (election_id FK, program_id FK) — composite PK
> **positions** (id PK, election_id FK, title, description, max_votes, display_order, created_at)
> **candidates** (id PK, position_id FK, full_name, party, platform, photo_url, created_at)
> **votes** (id PK, voter_id FK, election_id FK, position_id FK, candidate_id FK, voted_at)
> **otp_verifications** (id PK, email, otp, form_data, expires_at, created_at) — standalone
> **audit_logs** (id PK, user_id FK, action, description, subject_type, subject_id, ip_address, created_at)
>
> Relationships: programs 1──M users, elections M──M programs via election_program, elections 1──M positions, positions 1──M candidates, users 1──M votes, elections 1──M votes, positions 1──M votes, candidates 1──M votes, users 1──M audit_logs.
>
> Use crow's foot notation. Green headers (#047857).

[Screenshot Placeholder: Entity Relationship Diagram]

#### Relationship Description

**One-to-Many Relationships**
- **programs → users** — One program has many users enrolled. A user belongs to one program (nullable for admins). FK: users.program_id → programs.id, ON DELETE SET NULL.
- **elections → positions** — One election contains multiple positions. Cascade delete.
- **positions → candidates** — One position has multiple candidates. Cascade delete.
- **users → votes** — One voter casts multiple votes (one per position per election). Cascade delete.
- **elections → votes** — One election receives many votes. Cascade delete.
- **positions → votes** — One position receives many votes. Cascade delete.
- **candidates → votes** — One candidate receives many votes. Cascade delete.
- **users → audit_logs** — One user generates many audit log entries. ON DELETE SET NULL preserves logs when users are deleted.

**Many-to-Many Relationships**
- **elections ↔ programs** — An election can be restricted to multiple programs. A program can participate in multiple elections. Managed through the `election_program` pivot table. If no programs are linked, the election is open to all students. CASCADE delete on both foreign keys.

---

## CHAPTER 6 – SQL IMPLEMENTATION OF CRUD OPERATIONS

### A. Data Entry (CREATE)

#### Data Entry Forms

The system implements the following data entry forms:

**Voter Registration Form** (auth/register.blade.php)
- Full Name (text input, required)
- Student ID (text input, optional, M- prefix format)
- School Email (email input, required, @adssu.edu.ph only)
- Program / Course (select dropdown grouped by college, required)
- Username (text input, required, unique)
- Password (password input, required, minimum 8 characters)

[Screenshot Placeholder: Voter Registration Form]

**OTP Verification Form** (auth/verify-otp.blade.php)
- 6-digit OTP code (text input, required, exactly 6 characters)
- Resend OTP button (rate-limited: 3 per 10 minutes)

[Screenshot Placeholder: OTP Verification Form]

**Face Registration Form** (auth/face-register.blade.php)
- Webcam video feed display
- Capture button (captures multiple base64 frames)
- Submit button (sends to AWS Rekognition)

[Screenshot Placeholder: Face Registration Form]

**Create Election Form** (elections/index.blade.php — modal)
- Election Title (text input, required, max 200 chars)
- Description (textarea, optional)
- Start Date (date input, required)
- End Date (date input, required, ≥ start date)
- Eligible Programs (checkbox list grouped by college, optional)

[Screenshot Placeholder: Create Election Form]

**Add Position Form** (elections/show.blade.php — modal)
- Position Title (text input, required)
- Description (textarea, optional)
- Max Votes Allowed (number input, default 1)

[Screenshot Placeholder: Add Position Form]

**Add Candidate Form** (elections/show.blade.php — modal)
- Full Name (text input, required)
- Party / Affiliation (text input, optional)
- Platform / Campaign Statement (textarea, optional)

[Screenshot Placeholder: Add Candidate Form]

**Create User Form** (users/index.blade.php — modal, Super Admin only)
- Full Name (text input, required)
- Student ID (text input, optional)
- Email (email input, required, unique)
- Username (text input, required, unique)
- Password (password input, required, min 8 characters)
- Role (select: Voter, Admin, Super Admin)
- Program (select dropdown grouped by college, optional)

[Screenshot Placeholder: Create User Form]

#### Source Code

**Voter Registration — Form Validation & OTP Generation (AuthController@register)**

Data flows from: Front-End (form) → Back-End (validation + OTP) → Database (otp_verifications) → Brevo API (email)

```php
// Step 1: Validate input from form
$request->validate([
    'username'   => 'required|unique:users|max:50',
    'password'   => 'required|min:8',
    'full_name'  => 'required|max:100',
    'email'      => 'required|email|unique:users|max:100',
    'student_id' => 'nullable|max:50|regex:/^M-/i|unique:users,student_id',
    'program_id' => 'required|exists:programs,id',
]);

// Step 2: Enforce @adssu.edu.ph email domain
$domain = substr(strrchr($request->email, "@"), 1);
if (strtolower($domain) !== 'adssu.edu.ph') {
    return back()->withErrors(['email' => 'Only @adssu.edu.ph emails allowed.']);
}

// Step 3: Generate 6-digit OTP and hash it
$otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

// Step 4: Store hashed OTP + form data in database
OtpVerification::create([
    'email'      => $request->email,
    'otp'        => Hash::make($otp),
    'form_data'  => json_encode($request->only(['username', 'full_name', 'email', 'student_id', 'program_id'])),
    'expires_at' => now()->addMinutes(10),
]);

// Step 5: Send OTP email via Brevo API
$this->sendOtpEmail($request->email, $request->full_name, $otp);
return redirect()->route('register.otp');
```

**SQL Generated:**
```sql
INSERT INTO otp_verifications (email, otp, form_data, expires_at, created_at)
VALUES ('juan@adssu.edu.ph', '$2y$10$...hashed...', '{"username":"juan","full_name":"Juan Dela Cruz",...}', '2026-06-09 11:10:00', NOW());
```

---

**Face Registration — User Creation with AWS (FaceAuthController@register)**

Data flows from: Front-End (webcam images) → Back-End (AWS Rekognition) → Database (users + audit_logs)

```php
$request->validate(['images' => 'required|array|min:1|max:10']);

// Step 1: Ensure AWS collection exists
$this->aws->ensureCollection();

// Step 2: Index face frames in AWS Rekognition
$faceIds = $this->aws->indexFaces($request->images);

// Step 3: Create user in database with face IDs
$user = User::create([
    'username'     => $regData['username'],
    'password'     => Hash::make($regData['password']),
    'full_name'    => $regData['full_name'],
    'email'        => $regData['email'],
    'student_id'   => $regData['student_id'] ?? null,
    'program_id'   => $regData['program_id'] ?? null,
    'role'         => 'voter',
    'status'       => 'active',
    'aws_face_id'  => $faceIds[0],
    'aws_face_ids' => $faceIds,
]);

// Step 4: Log the action
AuditLog::log('auth.face_registered', 'User registered with AWS Rekognition (' . count($faceIds) . ' frames)', $user);
```

**SQL Generated:**
```sql
INSERT INTO users (username, password, full_name, email, student_id, program_id, role, status, aws_face_id, aws_face_ids, created_at, updated_at)
VALUES ('juan', '$2y$10$...hashed...', 'Juan Dela Cruz', 'juan@adssu.edu.ph', 'M-2024-00123', 8, 'voter', 'active', 'abc-123', '["abc-123","def-456"]', NOW(), NOW());

INSERT INTO audit_logs (user_id, action, description, subject_type, subject_id, ip_address, created_at)
VALUES (1, 'auth.face_registered', 'User registered with AWS Rekognition (2 frames)', 'App\\Models\\User', 1, '127.0.0.1', NOW());
```

---

**Super Admin — Create User (UserController@store)**

```php
$request->validate([
    'username' => 'required|unique:users|max:50',
    'password' => 'required|min:8',
    'full_name' => 'required|max:100',
    'email' => 'required|email|unique:users|max:100',
    'student_id' => 'nullable|max:50|unique:users,student_id',
    'program_id' => 'nullable|exists:programs,id',
    'role' => 'required|in:super_admin,admin,voter',
]);

$newUser = User::create([
    'username' => $request->username, 'password' => Hash::make($request->password),
    'full_name' => $request->full_name, 'email' => $request->email,
    'student_id' => $request->student_id, 'program_id' => $request->program_id,
    'role' => $request->role, 'status' => 'active',
]);

AuditLog::log('user.created', 'Created user: ' . $newUser->full_name . ' (' . $newUser->role . ')', $newUser);
```

---

**Create Election (ElectionController@store)**

```php
$request->validate([
    'title' => 'required|max:200', 'description' => 'nullable',
    'start_date' => 'required|date', 'end_date' => 'required|date|after_or_equal:start_date',
    'program_ids' => 'nullable|array', 'program_ids.*' => 'exists:programs,id',
]);

$election = Election::create([
    'title' => $request->title, 'description' => $request->description,
    'start_date' => $request->start_date, 'end_date' => $request->end_date, 'status' => 'pending',
]);

if ($request->program_ids) {
    $election->programs()->attach($request->program_ids);
}

AuditLog::log('election.created', 'Created election: ' . $election->title, $election);
```

**SQL Generated:**
```sql
INSERT INTO elections (title, description, start_date, end_date, status, created_at, updated_at)
VALUES ('CCIS Election 2026', 'Vote for leaders', '2026-04-20', '2026-04-25', 'pending', NOW(), NOW());

INSERT INTO election_program (election_id, program_id) VALUES (1, 7);
INSERT INTO election_program (election_id, program_id) VALUES (1, 8);
```

### B. Data Views (READ)

#### Screenshots

[Screenshot Placeholder: Elections Index — Admin View]
[Screenshot Placeholder: Elections Index — Voter View (filtered by program)]
[Screenshot Placeholder: Election Detail with Positions & Candidates]
[Screenshot Placeholder: Voting Ballot Page]
[Screenshot Placeholder: Election Results with Statistics]
[Screenshot Placeholder: Voting Receipt]
[Screenshot Placeholder: User Management — Super Admin]
[Screenshot Placeholder: Audit Logs with Search & Filter]

#### Source Code

**User Index with Search and Filter (UserController@index)**

Data retrieval: Database → Back-End (Eloquent query with search) → Front-End (Blade view)

```php
$query = User::with('program');

if ($request->search) {
    $search = $request->search;
    $query->where(function ($q) use ($search) {
        $q->where('full_name', 'like', "%{$search}%")
          ->orWhere('username', 'like', "%{$search}%")
          ->orWhere('email', 'like', "%{$search}%");
    });
}

if ($request->role) {
    $query->where('role', $request->role);
}

$users = $query->orderBy('created_at', 'desc')->get();
```

**SQL Generated:**
```sql
SELECT users.*, programs.name AS program_name
FROM users LEFT JOIN programs ON users.program_id = programs.id
WHERE (full_name LIKE '%search_term%' OR username LIKE '%search_term%' OR email LIKE '%search_term%')
AND role = 'voter'
ORDER BY created_at DESC;
```

---

**Election Results with Statistics (VoteController@showResults)**

Data retrieval: Database (raw SQL with JOINs + GROUP BY) → Back-End (compute percentages) → Front-End (results view)

```php
$results = DB::select("
    SELECT p.id as position_id, p.title as position_title,
           c.id as candidate_id, c.full_name as candidate_name, c.party,
           COUNT(v.id) as vote_count
    FROM positions p
    LEFT JOIN candidates c ON c.position_id = p.id
    LEFT JOIN votes v ON v.candidate_id = c.id
    WHERE p.election_id = ?
    GROUP BY p.id, p.title, c.id, c.full_name, c.party
    ORDER BY p.display_order, vote_count DESC
", [$election->id]);

$totalVoters = Vote::where('election_id', $election->id)->distinct('voter_id')->count('voter_id');

// Program-aware eligible voter count
if ($election->isOpenToAll()) {
    $eligibleVoters = User::where('role', 'voter')->where('status', 'active')->count();
} else {
    $programIds = $election->programs()->pluck('programs.id');
    $eligibleVoters = User::where('role', 'voter')->where('status', 'active')
        ->whereIn('program_id', $programIds)->count();
}

$stats = [
    'total_voters' => $totalVoters,
    'eligible_voters' => $eligibleVoters,
    'turnout' => $eligibleVoters > 0 ? round(($totalVoters / $eligibleVoters) * 100, 1) : 0,
];
```

---

**Voting Receipt with Public Verification (VoteController@receipt)**

```php
$vote = Vote::where('voter_id', $user->id)->where('election_id', $election->id)->first();
$referenceCode = 'VR-' . $vote->created_at->format('Ymd') . '-' . str_pad($user->id, 4, '0', STR_PAD_LEFT) . str_pad($election->id, 2, '0', STR_PAD_LEFT);
$token = Crypt::encryptString($user->id . '|' . $election->id);
$verifyUrl = request()->getSchemeAndHttpHost() . '/verify-receipt?token=' . urlencode($token);
```

---

**Audit Log Listing with Filters (AuditLogController@index)**

```php
$query = AuditLog::with('user')->orderBy('created_at', 'desc');

if ($search = $request->get('search')) {
    $query->where(function ($q) use ($search) {
        $q->where('description', 'like', "%{$search}%")
          ->orWhere('action', 'like', "%{$search}%")
          ->orWhereHas('user', function ($uq) use ($search) {
              $uq->where('full_name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
          });
    });
}

if ($category = $request->get('category')) { $query->where('action', 'like', "{$category}.%"); }
if ($from = $request->get('from')) { $query->whereDate('created_at', '>=', $from); }
if ($to = $request->get('to')) { $query->whereDate('created_at', '<=', $to); }

$logs = $query->paginate(25)->appends($request->query());
```

### C. Data Manipulation (UPDATE)

#### Screenshots

[Screenshot Placeholder: Edit Election Modal]
[Screenshot Placeholder: Edit User Modal — Super Admin]
[Screenshot Placeholder: Profile Page — Program Locked]
[Screenshot Placeholder: Profile Page — Program Editable]

#### Source Code

**Update Election (ElectionController@update)**

Data flows from: Front-End (edit form) → Back-End (validation + update) → Database (elections + election_program + audit_logs)

```php
$request->validate([
    'title' => 'required|max:200', 'description' => 'nullable',
    'start_date' => 'required|date', 'end_date' => 'required|date|after_or_equal:start_date',
    'status' => 'required|in:pending,active,closed',
    'program_ids' => 'nullable|array', 'program_ids.*' => 'exists:programs,id',
]);

$originalStatus = $election->status;

$election->update($request->only('title', 'description', 'start_date', 'end_date', 'status'));
$election->programs()->sync($request->program_ids ?? []);

// Send email notifications on status change
if ($originalStatus !== $election->status) {
    $notifier = app(NotificationService::class);
    if ($election->status === 'active') { $notifier->sendElectionActivated($election); }
    elseif ($election->status === 'closed') { $notifier->sendResultsPublished($election); }
}

AuditLog::log('election.updated', 'Updated election: ' . $election->title, $election);
```

**SQL Generated:**
```sql
UPDATE elections SET title = 'Updated Title', description = '...', start_date = '2026-04-20', end_date = '2026-04-25', status = 'active', updated_at = NOW() WHERE id = 1;

DELETE FROM election_program WHERE election_id = 1;
INSERT INTO election_program (election_id, program_id) VALUES (1, 7), (1, 8);
```

---

**Update User — Super Admin (UserController@update)**

```php
$rules = [
    'full_name' => 'required|max:100',
    'email' => 'required|email|max:100|unique:users,email,' . $user->id,
    'username' => 'required|max:50|unique:users,username,' . $user->id,
    'student_id' => 'nullable|max:50|unique:users,student_id,' . $user->id,
    'program_id' => 'nullable|exists:programs,id',
    'role' => 'required|in:super_admin,admin,voter',
    'status' => 'required|in:active,inactive',
];

if ($request->filled('password')) { $rules['password'] = 'min:8'; }
$request->validate($rules);

$data = $request->only('full_name', 'email', 'username', 'student_id', 'program_id', 'role', 'status');
if ($request->filled('password')) { $data['password'] = Hash::make($request->password); }

$user->update($data);
AuditLog::log('user.updated', 'Updated user: ' . $user->full_name, $user);
```

**SQL Generated:**
```sql
UPDATE users SET full_name = 'Updated Name', email = 'new@adssu.edu.ph', username = 'newuser', student_id = 'M-2024-001', program_id = 8, role = 'voter', status = 'active', updated_at = NOW() WHERE id = 5;
```

---

**Profile Update — One-Time Program Lock (ProfileController@update)**

```php
$user->full_name = $request->full_name;
$user->student_id = $request->student_id;

// Voters can only set program if it's not already set (one-time only)
if ($user->isVoter()) {
    if ($user->program_id === null && $request->program_id) {
        $user->program_id = $request->program_id;
    }
    // If already set, submitted value is silently ignored
} else {
    // Admin/Super Admin can always change program
    $user->program_id = $request->program_id;
}

$user->save();
```

### D. Search and Delete Records (DELETE)

#### Screenshots

[Screenshot Placeholder: User Search Results]
[Screenshot Placeholder: Delete User Confirmation]
[Screenshot Placeholder: Delete Election Confirmation]
[Screenshot Placeholder: Audit Log Search and Filter]

#### Source Code

**Search Users (UserController@index)**

```php
$query = User::with('program');

if ($request->search) {
    $search = $request->search;
    $query->where(function ($q) use ($search) {
        $q->where('full_name', 'like', "%{$search}%")
          ->orWhere('username', 'like', "%{$search}%")
          ->orWhere('email', 'like', "%{$search}%");
    });
}

if ($request->role) {
    $query->where('role', $request->role);
}

$users = $query->orderBy('created_at', 'desc')->get();
```

**SQL Generated:**
```sql
SELECT * FROM users
WHERE (full_name LIKE '%search%' OR username LIKE '%search%' OR email LIKE '%search%')
AND role = 'voter'
ORDER BY created_at DESC;
```

---

**Delete User with AWS Face Cleanup (UserController@destroy)**

Data flows from: Front-End (delete confirmation) → Back-End (AWS cleanup + DB delete) → Database (users + audit_logs)

```php
// Prevent self-deletion
if ($user->id === auth()->id()) {
    return redirect()->route('users.index')->withErrors(['error' => 'You cannot delete your own account.']);
}

$name = $user->full_name;

// Clean up AWS Rekognition face records
$faceIds = $user->getFaceIds();
if (!empty($faceIds)) {
    $deleted = app(AwsRekognitionService::class)->deleteFaces($faceIds);
    if (!$deleted) {
        Log::warning('Failed to delete AWS Rekognition faces for user: ' . $user->id);
    }
}

$user->delete();
AuditLog::log('user.deleted', 'Deleted user: ' . $name);
```

**SQL Generated:**
```sql
-- Cascade deletes votes associated with this user
DELETE FROM votes WHERE voter_id = 5;

-- Delete the user record
DELETE FROM users WHERE id = 5;

-- Audit log
INSERT INTO audit_logs (user_id, action, description, ip_address, created_at)
VALUES (1, 'user.deleted', 'Deleted user: Juan Dela Cruz', '127.0.0.1', NOW());
```

---

**Delete Election (ElectionController@destroy)**

```php
$title = $election->title;
$election->delete();  // Cascades: positions → candidates → votes, election_program
AuditLog::log('election.deleted', 'Deleted election: ' . $title);
```

**SQL Generated:**
```sql
-- Cascade deletes all related data
DELETE FROM votes WHERE election_id = 1;
DELETE FROM candidates WHERE position_id IN (SELECT id FROM positions WHERE election_id = 1);
DELETE FROM positions WHERE election_id = 1;
DELETE FROM election_program WHERE election_id = 1;
DELETE FROM elections WHERE id = 1;
```

---

**Audit Log Search and Filter (AuditLogController@index)**

```php
$query = AuditLog::with('user')->orderBy('created_at', 'desc');

// Search by description, action, or user
if ($search = $request->get('search')) {
    $query->where(function ($q) use ($search) {
        $q->where('description', 'like', "%{$search}%")
          ->orWhere('action', 'like', "%{$search}%")
          ->orWhereHas('user', function ($uq) use ($search) {
              $uq->where('full_name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
          });
    });
}

// Filter by action category
if ($category = $request->get('category')) {
    $query->where('action', 'like', "{$category}.%");
}

// Filter by date range
if ($from = $request->get('from')) { $query->whereDate('created_at', '>=', $from); }
if ($to = $request->get('to')) { $query->whereDate('created_at', '<=', $to); }

$logs = $query->paginate(25)->appends($request->query());
$totalLogs = AuditLog::count();
```

---

#### Search and Delete Workflow Summary

**Search Workflow:**
1. User enters search query in the search bar on the Users or Audit Logs page.
2. The query is sent as a GET parameter to the controller.
3. The controller builds an Eloquent query with WHERE...LIKE conditions for multiple columns.
4. The database returns filtered results.
5. The controller passes filtered results to the Blade view for display.
6. URL parameters are preserved through pagination links.

**Delete Workflow:**
1. User clicks the delete button on a record row.
2. A confirmation dialog appears (Alpine.js modal).
3. If confirmed, a DELETE request is sent to the server.
4. The controller processes the deletion:
   - For users: AWS Rekognition face records are cleaned up first.
   - For elections: cascade deletes remove positions, candidates, votes, and pivot records.
5. An audit log entry is recorded.
6. The controller redirects with a success message.

---

*End of Documentation*
