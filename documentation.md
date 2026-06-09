# SYSTEM DOCUMENTATION

## Online Voting System with Facial Recognition

**Agusan del Sur State University**  
**ITCC 104 – Database Management System**

---

**Student:** Jover Sabarita  
**Course/Year/Section:** BSIT - 2C  
**Date of Submission:** June 5, 2026  
**Instructor:** BERNIE S. BALIGHOT (Associate Professor I)

---

---

# CHAPTER 1: SYSTEM OVERVIEW

## A. System Overview

**System Name:** Online Voting System

**System Description:** The ADSSU Online Voting System is a web-based application developed using the Laravel 9 framework that integrates AWS Rekognition facial recognition technology to provide secure and verifiable student voting for Agusan del Sur State University. The system enables students to register, authenticate their identity through password and biometric face verification, and cast votes in university elections with integrity and accuracy.

The system addresses several critical problems inherent in traditional paper-based and non-biometric online voting systems. First, it eliminates the risk of voter impersonation by requiring a multi-factor authentication process that combines password knowledge with facial biometric verification using Amazon Web Services Rekognition at a 99% similarity threshold. Second, it streamlines the election management process by providing administrators with tools to create, manage, and monitor elections in real time. Third, it ensures voter privacy through encrypted session management, hashed password storage, and a policy that does not permanently store facial images—only numerical face identifiers (FaceIds) are retained in the database. Fourth, it provides transparency through an audit logging system that records all significant actions within the platform, including authentication events, vote casting, and administrative changes.

The key features of the system include: face registration that captures three frames and indexes them to AWS Rekognition with FaceIds stored in the database; face login that performs a five-frame real-time face detection followed by an AWS 99% similarity match before granting dashboard access; election management capabilities that allow administrators to create elections with positions, candidates, program eligibility filters, and scheduling; OTP email verification powered by the Brevo API during user registration; role-based access control for super_admin, admin, and voter user types; and automated email notifications for election activation, closing reminders, and results publication.

## B. Target Users

The system is designed for three distinct user roles, each with specific responsibilities and access levels within the platform.

**Super Administrator (super_admin):** The super administrator is the highest-level user with unrestricted access to all system features and functionalities. This role is responsible for overseeing the entire election process, managing other administrators, configuring system settings, and accessing comprehensive audit logs for security monitoring. The super administrator has the authority to create, modify, or delete any record within the system, including users, elections, and all related data.

**Administrator (admin):** The administrator role is designated for election officers and authorized personnel responsible for managing elections on a day-to-day basis. Administrators can create and manage elections, define positions and candidates, assign program eligibility, monitor voting progress, and generate results reports. Unlike voters, administrators bypass the facial recognition step during login and access the system through standard password authentication. Administrators also have user management capabilities for creating and managing voter accounts.

**Voter:** The voter role represents the student body eligible to participate in university elections. Voters register through a multi-step process that includes password creation, email OTP verification, and face registration with AWS Rekognition. When logging in, voters must provide their password and then complete a facial verification scan that matches their live face against previously registered biometric data at a 99% threshold. Voters can view active elections, cast votes for candidates within their program-eligible elections, and view published election results.

## C. Scope of the System (User Privileges)

**Super Administrator Privileges:**
- Full access to all system modules and functionalities
- Create, read, update, and delete user accounts of all roles
- Assign and modify user roles (super_admin, admin, voter)
- Create, manage, and delete elections with all associated data
- Override or modify any election status
- View all audit logs and system activity records
- Manage programs and program assignments
- Access comprehensive election results and analytics
- Delete users including their associated face data from AWS Rekognition

**Administrator Privileges:**
- Create and manage elections (title, description, dates, status)
- Define positions within elections with maximum vote counts and display ordering
- Add, edit, and remove candidates for positions
- Assign program eligibility to elections (determines which voter programs can participate)
- Manage voter user accounts (CRUD operations)
- Activate, close, or modify election status
- View real-time voting results and analytics
- Access audit logs relevant to managed elections
- Skip facial verification during login (password-based authentication only)

**Voter Privileges:**
- Register an account with password, email, and face biometrics
- Log in using password and face verification
- View active elections for which their program is eligible
- Cast votes for candidates within open election positions
- View published election results after the election closes
- Receive email notifications regarding election status changes
- Update profile information within allowed parameters

## D. Technology Stack

**Front-End Technologies:**

*HTML (HyperText Markup Language):* Provides the structural foundation for all web pages, defining the layout of form elements, display containers, and content sections that constitute the user interface.

*CSS (Cascading Style Sheets):* Combined with the Tailwind CSS utility-first framework, CSS handles all visual styling, responsive design layouts, animations, and visual feedback elements such as scanning indicators, matched face overlays, and error messages.

*JavaScript:* Powers all client-side interactivity including API communication with the server, asynchronous data loading, and dynamic content updates without page refreshes.

*Alpine.js:* A lightweight JavaScript framework used for reactive data binding and component-based UI state management. It handles all front-end interactivity including form validation states, camera stream management, face detection status, and modal visibility without the overhead of larger frameworks.

*face-api.js (tinyFaceDetector):* A client-side JavaScript library for real-time face detection running directly in the browser. The tinyFaceDetector model, loaded from a CDN, performs five-frame face detection during both registration and login to confirm a face is present and stable before proceeding to AWS server-side verification.

**Back-End Technologies:**

*PHP (Laravel 9):* Laravel serves as the core back-end framework, handling all server-side logic including route management, request validation, database interactions through Eloquent ORM, session handling, authentication, middleware authorization, and scheduled task execution for automated email notifications.

*MySQL:* The relational database management system that stores all persistent data including user accounts, election information, positions, candidates, votes, audit logs, OTP verification records, and program definitions.

*AWS SDK for PHP (Rekognition):* The Amazon Web Services software development kit enables server-side communication with the AWS Rekognition service. It handles IndexFaces operations for registering new facial data during voter enrollment, SearchFacesByImage operations for matching live faces against enrolled data at a 99% similarity threshold, and DeleteFaces operations when user accounts are removed.

**Database:**

*MySQL:* The system uses MySQL as its primary database technology. All table structures are defined through Laravel migration files, which provide version control for schema changes. The database enforces data integrity through primary and foreign key constraints, unique indexes, and cascading delete rules that maintain referential integrity across related tables such as elections, positions, candidates, and votes.

---

---

# CHAPTER 2: SYSTEM ARCHITECTURE

## A. System Architecture Overview

The Online Voting System follows a three-tier client-server architecture that separates the presentation layer (front-end), the application logic layer (back-end), and the data storage layer (database). This architectural pattern ensures modularity, security, and maintainability by clearly defining the responsibilities of each layer and the communication protocols between them.

**Overall System Workflow:**

The system workflow begins when a user accesses the application through a standard web browser. The browser loads HTML pages styled with Tailwind CSS and enhanced with Alpine.js for reactive behavior. User interactions, such as clicking buttons or submitting forms, trigger HTTP requests that are sent to the Laravel back-end server. The Laravel application processes these requests through its routing system, which directs them to appropriate controller methods based on the request method and URL pattern.

For face-related operations, the workflow incorporates an additional step involving the AWS Rekognition service. When a voter registers their face, the front-end captures three frames using the device camera through the WebRTC getUserMedia API. These frames are converted to base64-encoded strings and sent to the Laravel server. The server decodes the images and forwards them to AWS Rekognition via the IndexFaces API operation. AWS processes the images, detects facial features, and returns unique FaceId identifiers for each frame. These FaceIds are stored in the database for future verification.

During login, the process reverses: the front-end performs five-frame face detection using face-api.js, sends the final frame to the server, which forwards it to AWS Rekognition's SearchFacesByImage operation. AWS compares the live image against the collection of registered faces and returns a match result with a similarity percentage. The server verifies that the similarity meets the 99% threshold and that the matched FaceId belongs to the authenticated user before granting access.

**User Interaction Flow:**

*Voter Registration:* The voter navigates to the registration page and completes a multi-step form. Step one collects personal information including full name, email, student ID, program selection, and password. Step two sends an OTP to the provided email address via the Brevo API, which the voter must enter to verify email ownership. Step three activates the device camera and captures three facial frames, which are submitted to the server for AWS Rekognition indexing. Upon successful registration, the user is redirected to the voter dashboard.

*Voter Login:* The voter enters their email and password on the login page. If the credentials are valid and the user has registered facial data, the system stores the user ID in the session and redirects to the face verification page. The camera activates automatically, performs five-frame face detection, and sends the captured image to the server. The server communicates with AWS Rekognition for face matching at the 99% threshold. Upon successful match, the system logs the user in and redirects to the dashboard.

*Administrator Login:* Administrators bypass the facial recognition step. After successful password verification, they are immediately logged in and redirected to the admin dashboard.

*Voting Process:* The voter navigates to the active elections listing. They select an election, view the positions and candidates, and cast their vote for each position. The system records the vote in the database with a unique constraint that prevents double-voting (one vote per voter per position per election).

**Server Architecture and Hosting:**

The application is hosted on Railway, a cloud platform that provides automatic deployment from GitHub repositories. When changes are pushed to the main branch of the GitHub repository, Railway automatically detects the changes, builds the application using Nixpacks (a buildpack system), runs database migrations, and deploys the updated application. The hosting environment includes:

- A web server process that runs the Laravel application using PHP's built-in development server (as configured for Railway's free tier)
- A MySQL database instance for persistent data storage
- Environment variable management for sensitive configuration values such as database credentials, AWS API keys, and Brevo API keys
- Scheduled task execution for the daily Artisan command that sends election reminder notifications at 8:00 AM

**Database Interaction and Data Flow:**

All database interactions occur through Laravel's Eloquent ORM (Object-Relational Mapping) system. Eloquent provides an active record implementation that maps database tables to PHP model classes. This abstraction layer handles:

- Query building and execution with protection against SQL injection through parameter binding
- Relationship management between related models (one-to-many, many-to-many relationships)
- Data validation and casting (e.g., JSON column serialization/deserialization)
- Timestamp management for created_at and updated_at fields

Data flows through the system in the following pattern:

1. User input is captured by the front-end interface (HTML forms, Alpine.js data bindings)
2. The front-end submits data via HTTP requests (form submissions or JavaScript fetch API calls)
3. Laravel routing directs requests to appropriate controller methods
4. Controller methods validate input through Laravel's Form Request validation
5. Validated data is processed through service classes and Eloquent models
6. Database queries are executed and results are returned
7. Controller methods return responses (JSON for API calls or rendered Blade views for page loads)
8. The front-end displays the response data to the user

**Components and Their Functions:**

*Front-End Components:*
- Blade Templates: Laravel's templating engine generates HTML pages with PHP data
- Alpine.js Components: Manage client-side state and UI interactivity
- face-api.js: Performs client-side face detection for user feedback
- Tailwind CSS: Provides responsive styling across devices

*Back-End Components:*
- Controllers: Handle HTTP requests, validation, and response generation
- Models: Represent database tables and encapsulate business logic
- Services: Contain reusable business logic (AwsRekognitionService, NotificationService)
- Middleware: Handle authentication, role-based access control, and request filtering
- Console Commands: Run scheduled tasks (election notifications)
- Migrations: Manage database schema versioning

*Third-Party Services:*
- AWS Rekognition: Cloud-based facial recognition and biometric matching
- Brevo API: Transactional email delivery for OTPs and notifications
- Google OAuth: Optional social authentication

**Deployment and Installation:**

The system is deployed through a continuous integration pipeline connected to GitHub. The deployment process involves the following steps:

1. Code is committed and pushed to the main branch of the GitHub repository
2. Railway detects the push and initiates the build process
3. Nixpacks identifies the PHP/Laravel project structure and installs dependencies via Composer
4. Environment variables are injected from Railway's configuration
5. The build process runs `php artisan migrate --force` to apply any pending database migrations
6. The application is started with the PHP development server command
7. Railway monitors the application health and restarts if necessary

---

---

# CHAPTER 3: UNIFIED MODELING LANGUAGE (UML)

## A. Introduction to UML

The Unified Modeling Language (UML) is a standardized visual modeling language used in software engineering to specify, visualize, construct, and document the artifacts of a software system. UML provides a set of graphical notation techniques for creating abstract models of systems, enabling developers, stakeholders, and project managers to understand system requirements, design architecture, and plan implementation before writing code.

UML is significant in the context of this project for several reasons. First, it provides a clear and unambiguous representation of system functionality through use case diagrams that document how different user roles interact with the system. Second, it facilitates communication between the development team and stakeholders by presenting complex system behaviors in an accessible visual format. Third, it serves as documentation that can be referenced during system maintenance and future enhancements. Fourth, it helps identify missing requirements or inconsistencies in system design before implementation begins.

The following UML diagrams are relevant to this project:

1. **Use Case Diagram:** Documents the functional requirements of the system by illustrating the interactions between actors (user roles) and use cases (system features).

2. **Sequence Diagram:** Illustrates the sequence of interactions between system components over time for specific use cases, showing how data flows between the user interface, application logic, database, and external services.

## B. Use Case Diagram Description

**Purpose of the Use Case Diagram:**

The Use Case Diagram serves to visualize the functional scope of the Online Voting System by identifying all actors who interact with the system and the use cases they can perform. It provides a high-level view of system functionality that boundaries, showing what the system does without detailing how it accomplishes those functions.

**Actors (Users):**

*Super Administrator:* The super administrator is the primary actor with comprehensive access to all system functionalities. This actor is responsible for system oversight, user management at all levels, and access to sensitive operations such as audit log review and user deletion. The super administrator has no functional restrictions within the system.

*Administrator:* The administrator actor manages day-to-day election operations and non-super-admin user accounts. This actor can create and manage elections, positions, candidates, and voter accounts but cannot modify super administrator accounts or access certain highly sensitive operations.

*Voter:* The voter actor represents the student population that participates in elections. This actor registers through a multi-step process involving password, email verification, and face biometric enrollment. After registration, the voter can log in using password and face verification, view eligible elections, cast votes, and view published results.

**Use Cases (System Functionalities):**

*User Authentication:* This fundamental use case encompasses all login scenarios including password-based authentication for all roles, Google OAuth for social login, and the role-based redirect that ensures each user accesses the appropriate dashboard. The system distinguishes between voters (who require additional face verification) and administrators (who bypass face verification).

*Email OTP Verification:* During voter registration, the system generates a one-time password, sends it to the provided email address via the Brevo API, and requires the user to enter the received code. This use case verifies that the registrant has access to the claimed email address and prevents automated or fraudulent registrations.

*Face Registration:* This use case handles the biometric enrollment process for voters. The system activates the device camera, performs real-time face detection, captures three facial frames with 300-millisecond intervals, converts them to base64 format, sends them to the server, and indexes each frame with AWS Rekognition. The resulting FaceIds are stored in the user's database record.

*Face Verification (Login):* During voter login, after password verification, the system requires a live face scan. The front-end performs five-frame face detection using face-api.js, sends the captured image to the server, which forwards it to AWS Rekognition for matching at a 99% similarity threshold. The system verifies that the matched FaceId belongs to the authenticated user before granting access.

*Election Management:* This use case covers the full lifecycle of an election. Administrators can create elections with titles, descriptions, date ranges, and status settings. They can define positions within elections, specify maximum vote counts per position, and organize display order. Administrators also manage candidates by adding their names, party affiliations, platforms, and optional photographs.

*Voting:* This use case represents the core functionality of the system. Eligible voters can view active elections for which their academic program qualifies, review candidates for each position, and cast their votes. The system enforces constraints including one vote per position per voter, eligibility based on program assignment, and voting only during the specified election date range.

*Real-time Results:* After an election closes, or during the election period for authorized viewers, the system calculates and displays voting results. Results include per-candidate vote counts, vote percentages, total votes per position, and margin of victory calculations. Results are displayed with formatting that highlights the winning candidate for each position.

*Audit Logging:* The system automatically records significant actions in an audit log table. Logged events include successful and failed authentication attempts, face registration and verification activities, vote casting, election status changes, and user management operations. Each log entry includes the user responsible, the action performed, a description, the affected entity, the IP address of the requester, and a timestamp.

*Email Notifications:* The system sends automated email notifications through the Brevo API for various events. When an election is activated, eligible voters receive notification. When an election is approaching its closing date, reminder notifications are sent. When results are published, voters receive a notification with a link to view results. A scheduled Artisan command runs daily at 8:00 AM to dispatch these notifications.

*User Management:* Authorized administrators can perform CRUD (Create, Read, Update, Delete) operations on user accounts. This includes creating new voter accounts, modifying user details, changing user status (active/inactive), assigning roles, and deleting accounts with associated face data from AWS Rekognition.

## C. Use Case Descriptions

### Use Case 1: User Authentication

| Field | Description |
|---|---|
| **Use Case Name** | User Authentication |
| **Actor** | Super Administrator, Administrator, Voter |
| **Description** | The user provides their email and password to gain access to the system. The system validates credentials and redirects to the appropriate dashboard based on role. Voters proceed to face verification; administrators are logged in directly. |
| **Preconditions** | The user must have a registered account with valid credentials. The system must be operational. |
| **Main Flow** | 1. User navigates to the login page. 2. User enters email and password. 3. System validates the credentials against the database. 4. If credentials are valid and user role is voter, system stores user ID in session and redirects to face verification page. 5. If credentials are valid and user role is admin or super_admin, system logs the user in and redirects to the appropriate dashboard. 6. Audit log entry is created for the authentication event. |
| **Alternative Flow** | 3a. If credentials are invalid, system displays an error message and does not proceed with login. 4a. If voter has no registered face data (legacy users), system logs them in directly with an information message. 4b. If voter has legacy face_embedding data but no AWS FaceIds, system converts them or allows login with a banner. |
| **Postconditions** | User is authenticated and granted access to authorized system features. Session is established with appropriate role permissions. |

### Use Case 2: Email OTP Verification

| Field | Description |
|---|---|
| **Use Case Name** | Email OTP Verification |
| **Actor** | Voter |
| **Description** | During registration, the system sends a one-time password to the user's email address. The user must enter the received code to verify email ownership and proceed to the face registration step. |
| **Preconditions** | The user must have completed the registration form with basic information and password. The email address must not already be registered. |
| **Main Flow** | 1. System generates a random OTP code. 2. System stores the OTP, email, and registration form data in the otp_verifications table with an expiration timestamp. 3. System sends the OTP to the user's email via the Brevo API. 4. User enters the received OTP code. 5. System verifies the code against the stored hash and checks expiration. 6. If valid, system marks the email as verified and proceeds to the face registration step. |
| **Alternative Flow** | 5a. If OTP is expired, system displays an error and offers to resend a new OTP. 5b. If OTP is incorrect, system increments the attempts counter. After exceeding the maximum attempts, the OTP is invalidated. 5c. User can request OTP resend, which generates a new code (rate-limited to 3 requests per 10 minutes). |
| **Postconditions** | Email address is verified. User proceeds to the face registration step with registration data preserved in session. |

### Use Case 3: Face Registration

| Field | Description |
|---|---|
| **Use Case Name** | Face Registration |
| **Actor** | Voter |
| **Description** | The user captures three frames of their face using the device camera. The images are sent to the server, which indexes each frame with AWS Rekognition and stores the resulting FaceIds in the user's database record. |
| **Preconditions** | Email must be verified via OTP. Device camera must be accessible. Face detection models must be loaded. |
| **Main Flow** | 1. System activates the device camera via getUserMedia API. 2. face-api.js tinyFaceDetector performs real-time face detection. 3. After five stable frames confirm a face is present, the system displays a "Capture Photo" button. 4. User clicks the capture button. 5. System captures three frames at 300-millisecond intervals. 6. Each frame is converted to a base64 JPEG string. 7. The array of images is sent to the server via a POST request. 8. Server calls AwsRekognitionService::ensureCollection() to create the face collection if it does not exist. 9. Server calls AwsRekognitionService::indexFaces() for each image, which forwards the image to AWS Rekognition IndexFaces API. 10. AWS returns FaceId identifiers for each successfully indexed face. 11. Server stores the FaceIds array in the user's aws_face_ids JSON column and the first FaceId in aws_face_id for backward compatibility. 12. Server creates the user account with all registration data. 13. Server logs the user in and redirects to the dashboard. |
| **Alternative Flow** | 9a. If no face is detected in any image (empty FaceIds returned), server returns an error message asking the user to retry. 4a. If face detection is lost before capture, the capture button is disabled until face detection resumes. |
| **Postconditions** | User account is created with facial biometric data registered in AWS Rekognition. User is logged in and redirected to the dashboard. |

### Use Case 4: Face Verification (Login)

| Field | Description |
|---|---|
| **Use Case Name** | Face Verification (Login) |
| **Actor** | Voter |
| **Description** | After password validation, the voter undergoes a live face scan. The system performs five-frame detection, captures the image, sends it to the server for AWS Rekognition matching at a 99% threshold, and verifies the matched face belongs to the authenticated user. |
| **Preconditions** | User must have completed password authentication successfully. User must have registered face data (aws_face_ids must not be null/empty). Device camera must be accessible. |
| **Main Flow** | 1. System stores the authenticated user ID in the session and redirects to the face verification page. 2. System activates the device camera. 3. face-api.js tinyFaceDetector performs real-time detection. 4. After five stable frames, the system captures the current frame as a JPEG image. 5. The base64-encoded image is sent to the server via a POST request. 6. Server calls AwsRekognitionService::searchFace() with the image and a 99.0 threshold. 7. AWS Rekognition SearchFacesByImage API compares the image against the collection and returns matches. 8. If a match is found with >= 99% similarity, server verifies that the matched FaceId exists in the user's aws_face_ids array. 9. If ownership is verified, server logs the user in and returns a success response with the redirect URL. 10. Front-end displays the success animation and redirects to the dashboard. |
| **Alternative Flow** | 8a. If no match is found (AWS returns null), the server returns a failure response. The front-end increments the consecutive failure counter and retries. After 5 consecutive failures, the system stops scanning and shows a "Verification Failed" message with a retry button. 8b. If the matched FaceId does not belong to the authenticated user (cross-user match), the server logs a security warning and returns a failure response. 4a. If no face is detected within 30 seconds, the system shows a timeout message with a retry button. |
| **Postconditions** | User is authenticated and logged into the system with a valid session. |

### Use Case 5: Election Management

| Field | Description |
|---|---|
| **Use Case Name** | Election Management |
| **Actor** | Super Administrator, Administrator |
| **Description** | The authorized user creates and manages elections including defining positions, candidates, program eligibility, and scheduling. |
| **Preconditions** | User must be logged in with super_admin or admin role. Programs must be defined in the system. |
| **Main Flow** | 1. Admin navigates to the election management page. 2. Admin clicks "Create Election" and fills in the title, description, start date, and end date. 3. Admin selects program(s) eligible to participate in the election. 4. Admin submits the form; system creates the election record with status "pending." 5. Admin adds positions to the election (title, max votes, display order). 6. Admin adds candidates to each position (name, party, platform, optional photo). 7. Admin updates the election status to "active" when ready. 8. System sends email notifications to eligible voters via Brevo API. |
| **Alternative Flow** | 7a. When status changes to "closed," the system sends results notification emails to eligible voters. 6a. Admin can edit or delete candidates and positions at any time before voting begins. |
| **Postconditions** | Election is created with all associated data. Eligible voters receive notification when the election is activated. |

### Use Case 6: Voting

| Field | Description |
|---|---|
| **Use Case Name** | Voting |
| **Actor** | Voter |
| **Description** | An eligible voter casts their vote for candidates in an active election. The system records each vote and prevents double-voting. |
| **Preconditions** | Voter must be logged in and have a valid session. Voter must be assigned to a program that is eligible for the election. Election must have status "active" and current date must be within the election date range. |
| **Main Flow** | 1. Voter navigates to the active elections listing. 2. Voter selects an election to view. 3. System displays each position and the associated candidates. 4. Voter selects a candidate for each position. 5. Voter submits the ballot. 6. System validates that the voter has not already voted in this election. 7. System creates a vote record for each position with voter_id, election_id, position_id, candidate_id, and voted_at timestamp. 8. Audit log entry is created for the voting action. |
| **Alternative Flow** | 6a. If the voter has already cast a vote for any position, the system displays an error and does not process duplicate votes (enforced by unique constraint on voter_id + election_id + position_id). |
| **Postconditions** | Vote is recorded in the database. Voter is redirected to a confirmation page. Audit trail is created. |

### Use Case 7: Real-time Results

| Field | Description |
|---|---|
| **Use Case Name** | Real-time Results |
| **Actor** | Super Administrator, Administrator, Voter |
| **Description** | Authorized users view voting results including vote counts, percentages, and statistical analyses for closed elections. |
| **Preconditions** | Election must be in "closed" status for general viewing. Results must have been generated. |
| **Main Flow** | 1. User navigates to the results page. 2. System retrieves all votes for the specified election. 3. System groups votes by position and candidate, calculates totals and percentages. 4. System displays results including vote count per candidate, vote percentage, total votes per position, and margin of victory. 5. The winning candidate for each position is visually highlighted. |
| **Alternative Flow** | None. |
| **Postconditions** | Results are displayed to the user. |

---

---

# CHAPTER 4: SEQUENCE DIAGRAMS

## A. Sequence Diagram: User Authentication

**Description:** This sequence diagram illustrates the interactions between the user (voter or administrator), the web browser (front-end interface), the Laravel application server (back-end logic), and the MySQL database during the authentication process. The sequence covers the complete login flow including role-based routing after successful authentication.

**Step-by-Step Interaction Flow:**

1. **User → Browser:** The user navigates to the login page and enters their email address and password into the login form fields, then clicks the "Login" button.

2. **Browser → Server:** The browser sends an HTTP POST request containing the email and password credentials to the Laravel server's authentication route.

3. **Server → Database:** The Laravel `AuthController` validates the input format and queries the `users` table in the MySQL database to find a user record matching the provided email address.

4. **Database → Server:** If a matching user record is found, the database returns the user record including the hashed password, role, status, and face registration status.

5. **Server → Server:** The server uses PHP's `Hash::check()` function to compare the provided password against the stored bcrypt hash. If the passwords match and the user status is "active," the server proceeds with authentication.

6. **Server → Server:** The server inspects the user's role. If the role is "voter" and the user has registered face data (`hasFace()` returns true), the server stores the user ID in the session with `login_step = 'face'` and prepares a response indicating that face verification is required.

7. **Server → Browser:** If the user is an administrator (super_admin or admin), the server creates a session, generates a session token, stores it in the database, and returns a JSON response with `success: true` and a redirect URL to the admin dashboard.

8. **Server → Browser:** If the user is a voter requiring face verification, the server returns a JSON response with `success: true` and a redirect URL to the face verification page.

9. **Browser → User:** If login is successful, the browser redirects to the appropriate dashboard. If face verification is required, the browser loads the face verification page.

10. **Browser → User (Error):** If credentials are invalid, the browser displays an error message on the login form.

**Layers Involved:**
- **Actor Layer:** User (provides credentials)
- **System Interface (Browser):** Login form, HTTP request submission, response handling
- **Application Logic (Server):** AuthController, request validation, authentication logic, session management
- **Database (MySQL):** users table query for credential verification

## B. Sequence Diagram: Email OTP Verification

**Description:** This sequence diagram depicts the multi-step process of email verification during voter registration. It shows how the system generates a one-time password, sends it through the Brevo API, and validates the user's input.

**Step-by-Step Interaction Flow:**

1. **User → Browser:** The user completes the registration form with personal details and password, then clicks "Register" or "Next."

2. **Browser → Server:** The browser sends the registration form data to the server via an HTTP POST request.

3. **Server → Server:** The server validates the input (required fields, email format, password strength, unique email check). If valid, the server generates a random numeric OTP and a hash of the OTP using `Hash::make()`.

4. **Server → Database:** The server stores the registration data (as JSON-encoded form_data), the hashed OTP, the email address, and an expiration timestamp in the `otp_verifications` table.

5. **Server → Brevo API:** The server calls the Brevo transactional email API to send an email containing the OTP code to the user's email address.

6. **Brevo API → Server:** The Brevo API confirms that the email was successfully queued for delivery.

7. **Server → Browser:** The server returns a response indicating that the OTP has been sent, and the browser displays the OTP input form.

8. **User → Browser:** The user checks their email, retrieves the OTP code, and enters it into the OTP input field.

9. **Browser → Server:** The browser sends the OTP code to the server for verification.

10. **Server → Database:** The server queries the `otp_verifications` table for records matching the user's email and retrieves the stored OTP hash and expiration.

11. **Server → Server:** The server checks if the OTP has expired by comparing the current time against the `expires_at` timestamp. If expired, the server returns an error. The server uses `Hash::check()` to compare the user-provided OTP against the stored hash. If the OTP is correct, the server clears the OTP record (sets `otp` to null or marks as used) and updates the session to indicate the email is verified.

12. **Server → Browser:** If OTP verification succeeds, the server returns a success response and the browser redirects to the face registration page.

**Layers Involved:**
- **Actor Layer:** User (provides registration data and OTP)
- **System Interface (Browser):** Registration form, OTP input form, submission handling
- **Application Logic (Server):** AuthController, OTP generation, hash verification, session management
- **External Service:** Brevo API (email delivery)
- **Database (MySQL):** otp_verifications table for storage and retrieval

## C. Sequence Diagram: Face Registration

**Description:** This sequence diagram illustrates the biometric enrollment process where the voter captures facial images, the system indexes them with AWS Rekognition, and stores the resulting FaceIds in the database. The diagram spans from camera activation through account creation.

**Step-by-Step Interaction Flow:**

1. **Browser → Browser:** After OTP verification, the browser loads the face registration page. Alpine.js initializes the `faceCapture` component, which calls `_loadModels()` to download face-api.js tinyFaceDetector and faceLandmark68TinyNet model files from the CDN.

2. **Browser → User:** Once models are loaded, the page displays an "Allow Camera & Start" button.

3. **User → Browser:** The user clicks the button to start the camera.

4. **Browser → Browser:** The browser requests camera access via `navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } })`. The `startBackgroundDetection()` method begins a continuous detection loop.

5. **Browser → Browser:** The detection loop uses `faceapi.detectSingleFace(canvas)` to check for a face on each animation frame. When a face is detected for five consecutive frames (stableFrames >= 5), the `captureReady` property is set to true, enabling the "Capture Photo" button.

6. **User → Browser:** The user clicks "Capture Photo."

7. **Browser → Browser:** The system captures three frames at 300-millisecond intervals by drawing the video element to an off-screen canvas and converting each frame to a base64 JPEG string using `canvas.toDataURL('image/jpeg', 0.85)`. The images are stored in `imageDataList`.

8. **Browser → Server:** The browser sends an HTTP POST request containing the array of three base64 images to the server's `register.face.store` route.

9. **Server → Server:** The `FaceAuthController@register` method validates the request (`images` array, min 1 max 10). It retrieves the registration data from the session and calls `AwsRekognitionService::ensureCollection()` to verify the face collection exists.

10. **Server → AWS Rekognition:** The server sends a `CreateCollection` request (or silently handles the `ResourceAlreadyExistsException` if the collection already exists).

11. **Server → Server:** The server calls `AwsRekognitionService::indexFaces()`, which iterates over each image, decodes the base64 string, and calls `IndexFaces` on AWS Rekognition.

12. **Server → AWS Rekognition:** For each image, the server sends an `IndexFaces` request with the image bytes, collection ID, and a unique external image ID.

13. **AWS Rekognition → Server:** AWS processes each image, detects facial features, and returns `FaceRecords` containing FaceId identifiers for each successfully indexed face.

14. **Server → Database:** The server creates a new user record in the `users` table with all registration data, the array of FaceIds stored in the `aws_face_ids` JSON column, and the first FaceId in `aws_face_id`.

15. **Server → Server:** The server logs the user in by creating a session and generating a session token.

16. **Server → Browser:** The server returns a JSON response with `success: true` and a redirect URL to the voter dashboard.

17. **Browser → User:** The browser displays a success message and redirects to the dashboard.

**Layers Involved:**
- **Actor Layer:** User (initiates camera and capture)
- **System Interface (Browser):** Camera API (WebRTC), face-api.js detection, canvas capture
- **Application Logic (Server):** FaceAuthController, AwsRekognitionService
- **External Service:** AWS Rekognition (IndexFaces API)
- **Database (MySQL):** users table for account creation

## D. Sequence Diagram: Face Verification (Login)

**Description:** This sequence diagram shows the interactions during the face verification step of voter login. It covers the camera activation, face detection, image capture, AWS Rekognition matching at 99%, ownership verification, and session establishment.

**Step-by-Step Interaction Flow:**

1. **Browser → Browser:** After password authentication succeeds, the server redirects to the face verification page. Alpine.js initializes the `faceVerify` component and loads face-api.js models from the CDN.

2. **Browser → User:** Once models are loaded and the camera is ready, scanning begins automatically with the "Scanning face..." indicator visible.

3. **Browser → Browser:** The `startFastScan()` method runs a continuous detection loop using `faceapi.detectSingleFace(canvas)`. Each frame is drawn from the video to the canvas and analyzed.

4. **Browser → Browser:** When a face is detected for five consecutive frames, the system captures the current canvas frame as a base64 JPEG image.

5. **Browser → Server:** The browser sends an HTTP POST request containing the base64 image to the server's `login.face.verify` route.

6. **Server → Server:** The `FaceAuthController@verify` method validates the request and retrieves the authenticated user ID from the session. It verifies that the user has registered face data.

7. **Server → AWS Rekognition:** The server calls `AwsRekognitionService::searchFace()` with the base64 image and a threshold of 99.0. The service decodes the image and sends a `SearchFacesByImage` request to AWS Rekognition with the collection ID, image bytes, face match threshold, and max faces set to 1.

8. **AWS Rekognition → Server:** AWS compares the submitted image against all faces in the collection and returns any matches that meet the threshold. If a match is found, the response includes the FaceId, similarity percentage, and external image ID.

9. **Server → Server:** If a match is returned, the server checks whether the matched FaceId exists in the authenticated user's `aws_face_ids` array using PHP's `in_array()` function. This step prevents cross-user spoofing by ensuring the matched face was registered by the same user who provided the password.

10. **Server → Browser:** If the face matches and belongs to the user, the server creates a session, generates a session token, stores it in the database, logs the event in the audit log, and returns a JSON response with `success: true` and a redirect URL to the dashboard.

11. **Browser → User:** The browser displays a "Face Matched!" animation with a green checkmark and redirects to the voter dashboard.

12. **Server → Browser (Failure):** If the face does not match or does not belong to the user, the server returns a JSON response with `success: false` and an error message. The front-end increments the failure counter and retries the scan up to 5 times.

**Layers Involved:**
- **Actor Layer:** User (presents face to camera)
- **System Interface (Browser):** Camera API, face-api.js detection, canvas capture
- **Application Logic (Server):** FaceAuthController, AwsRekognitionService, ownership verification
- **External Service:** AWS Rekognition (SearchFacesByImage API)
- **Database (MySQL):** Session and user data retrieval

## E. Sequence Diagram: Election Management

**Description:** This sequence diagram illustrates the process of an administrator creating and configuring an election, including defining positions, adding candidates, setting program eligibility, and activating the election.

**Step-by-Step Interaction Flow:**

1. **Admin → Browser:** The administrator navigates to the election management page and clicks "Create Election."

2. **Browser → Server:** The browser sends a GET request to load the election creation form.

3. **Server → Browser:** The server returns the election creation Blade view with the programs data for the eligibility selection.

4. **Admin → Browser:** The administrator fills in the election title, description, start date, end date, selects eligible programs, and submits the form.

5. **Browser → Server:** The browser sends a POST request with the form data to the server's election store route.

6. **Server → Database:** The `ElectionController@store` method validates the input and inserts a new record into the `elections` table with status set to "pending."

7. **Server → Database:** The server inserts records into the `election_program` pivot table to establish the many-to-many relationship between the election and eligible programs.

8. **Server → Browser:** The server redirects to the election detail page with a success message.

9. **Admin → Browser:** The administrator adds positions by providing a title, max votes, and display order for each position.

10. **Browser → Server:** The form data is submitted to the positions store route.

11. **Server → Database:** The `PositionController` validates and inserts a new record into the `positions` table with a foreign key referencing the election.

12. **Admin → Browser:** The administrator adds candidates to each position by providing full name, party, platform, and optional photo.

13. **Browser → Server:** The candidate form data is submitted to the server.

14. **Server → Database:** The `CandidateController` validates and inserts a new record into the `candidates` table with a foreign key referencing the position.

15. **Admin → Browser:** The administrator sets the election status to "active."

16. **Server → Server:** The `ElectionController@update` method detects the status change and calls `NotificationService::sendElectionActivated()`.

17. **Server → Brevo API:** The notification service queries eligible voters (active users with matching program_id) and sends activation emails via the Brevo API.

18. **Server → Browser:** The server confirms the status change and email notifications.

**Layers Involved:**
- **Actor Layer:** Administrator (creates and configures elections)
- **System Interface (Browser):** Election forms, position forms, candidate forms
- **Application Logic (Server):** ElectionController, PositionController, CandidateController, NotificationService
- **External Service:** Brevo API (email notifications)
- **Database (MySQL):** elections, positions, candidates, election_program tables

## F. Sequence Diagram: Voting

**Description:** This sequence diagram shows the complete voting process from an eligible voter selecting an election through casting and confirmation of their vote.

**Step-by-Step Interaction Flow:**

1. **Voter → Browser:** The voter clicks on "Active Elections" from the dashboard.

2. **Browser → Server:** The browser sends a GET request to retrieve the list of active elections.

3. **Server → Database:** The `ElectionController` queries the `elections` table joined with `election_program` and `programs` to find elections where the voter's program is eligible and the election status is "active."

4. **Database → Server:** The database returns the eligible elections.

5. **Server → Browser:** The server renders the voter election listing view with the eligible elections.

6. **Voter → Browser:** The voter clicks on an election to view it.

7. **Browser → Server:** The browser requests the election details.

8. **Server → Database:** The server queries the `positions` table for positions belonging to the election, ordered by `display_order`. For each position, the server queries associated candidates from the `candidates` table.

9. **Server → Server:** The server checks the `votes` table to determine if the voter has already cast a vote for any positions in this election.

10. **Server → Browser:** The server renders the voting ballot view with positions, candidates, and voting status.

11. **Voter → Browser:** The voter selects a candidate for each position and clicks "Submit Vote."

12. **Browser → Server:** The browser sends a POST request with the selected candidate IDs.

13. **Server → Database:** The `VoteController@store` method validates that each position has exactly one candidate selected, then begins a database transaction. For each position, the server inserts a record into the `votes` table with voter_id, election_id, position_id, candidate_id, and the current timestamp.

14. **Database → Server:** The database enforces the unique constraint on (voter_id, election_id, position_id). If the voter has already cast a vote for any position, the constraint violation triggers a rollback.

15. **Server → Database:** An audit log entry is created documenting the voting action.

16. **Server → Browser:** The server returns a success response with a confirmation message.

17. **Browser → Voter:** The browser displays a vote confirmation page.

**Layers Involved:**
- **Actor Layer:** Voter (selects candidates and submits ballot)
- **System Interface (Browser):** Election listing, ballot display, confirmation page
- **Application Logic (Server):** VoteController, transaction handling, audit logging
- **Database (MySQL):** votes table with unique constraint enforcement

---

---

# CHAPTER 5: DATABASE DESIGN

## A. Entity Relationship Diagram Overview

The Online Voting System database consists of nine primary tables that collectively store all data necessary for system operation. Each table represents a distinct entity within the system domain, with relationships established through foreign key constraints that maintain referential integrity.

**Entities and Their Purposes:**

*users:* The central entity representing all system users regardless of role. This table stores authentication credentials (password hash, session token), personal information (full name, email, student ID), role assignment (super_admin, admin, voter), account status (active, inactive), program affiliation, optional Google OAuth integration data, and facial recognition identifiers (FaceIds from AWS Rekognition).

*programs:* Represents academic programs offered by the university, organized by college. Each program has a unique abbreviation and full name. Programs are used to determine voter eligibility for elections and to organize the student body.

*elections:* Represents a voting event with a defined time period. Each election has a title, description, start date, end date, and status (pending, active, closed). Elections are associated with programs through a many-to-many relationship to determine eligibility.

*positions:* Represents an office or role within an election that voters cast votes for. Each position belongs to a single election, has a title, optional description, maximum number of votes allowed per voter, and a display order for ballot presentation.

*candidates:* Represents individuals running for a position in an election. Each candidate belongs to a single position, has a full name, optional party affiliation, platform statement, and optional photograph URL.

*votes:* Records the act of a voter selecting a candidate for a position in an election. Each vote links a voter (user), an election, a position, and a candidate, with a timestamp of when the vote was cast. A unique constraint prevents a voter from voting for the same position twice in the same election.

*election_program:* A pivot (junction) table that establishes the many-to-many relationship between elections and programs. It determines which academic programs are eligible to participate in which elections.

*otp_verifications:* Stores one-time password records for email verification during user registration. Each record contains the target email, the hashed OTP code, the registration form data (JSON-encoded), expiration timestamp, attempt counter, and timestamps.

*audit_logs:* Records significant system events for security monitoring and troubleshooting. Each log entry records the user who performed the action, the action type, a description, the affected entity type and ID, the request IP address, and a timestamp.

## B. Database Schema (Data Dictionary)

### Table: users

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | - | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each user |
| username | VARCHAR | 50 | UNIQUE, NOT NULL | Unique username for login |
| password | VARCHAR | 255 | NOT NULL | Bcrypt-hashed password |
| full_name | VARCHAR | 100 | NOT NULL | User's complete name |
| email | VARCHAR | 100 | UNIQUE, NOT NULL | Email address used for login and notifications |
| student_id | VARCHAR | 50 | NULLABLE | University-assigned student ID number |
| program_id | BIGINT UNSIGNED | - | FOREIGN KEY → programs(id), NULLABLE | Academic program affiliation |
| google_id | VARCHAR | 255 | UNIQUE, NULLABLE | Google OAuth identifier for social login |
| avatar | VARCHAR | 255 | NULLABLE | URL to the user's profile photo |
| session_token | VARCHAR | 100 | NULLABLE | Token for session validation |
| face_embedding | TEXT | - | NULLABLE | Legacy field for pre-AWS face descriptors |
| aws_face_id | VARCHAR | 255 | NULLABLE | Primary AWS Rekognition FaceId |
| aws_face_ids | JSON | - | NULLABLE | Array of all AWS Rekognition FaceIds from registration |
| role | ENUM | - | NOT NULL, DEFAULT 'voter' | User role: super_admin, admin, or voter |
| status | ENUM | - | NOT NULL, DEFAULT 'active' | Account status: active or inactive |
| created_at | TIMESTAMP | - | NULLABLE | Timestamp of account creation |
| updated_at | TIMESTAMP | - | NULLABLE | Timestamp of last account update |

### Table: programs

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | - | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each program |
| college | VARCHAR | 150 | NOT NULL | College or institute offering the program |
| name | VARCHAR | 200 | NOT NULL | Full name of the academic program |
| abbreviation | VARCHAR | 30 | NOT NULL | Short form abbreviation of the program name |

### Table: elections

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | - | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each election |
| title | VARCHAR | 200 | NOT NULL | Name of the election |
| description | TEXT | - | NULLABLE | Detailed description of the election purpose |
| start_date | DATE | - | NOT NULL | Date when voting begins |
| end_date | DATE | - | NOT NULL | Date when voting ends |
| status | ENUM | - | NOT NULL, DEFAULT 'pending' | Election status: pending, active, or closed |
| created_at | TIMESTAMP | - | NULLABLE | Timestamp of election creation |
| updated_at | TIMESTAMP | - | NULLABLE | Timestamp of last election update |

### Table: positions

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | - | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each position |
| election_id | BIGINT UNSIGNED | - | FOREIGN KEY → elections(id), NOT NULL, ON DELETE CASCADE | Election to which this position belongs |
| title | VARCHAR | 100 | NOT NULL | Name of the position (e.g., President, Secretary) |
| description | TEXT | - | NULLABLE | Description of the position's responsibilities |
| max_votes | INT | - | NOT NULL, DEFAULT 1 | Maximum number of votes a voter can cast for this position |
| display_order | INT | - | NOT NULL, DEFAULT 0 | Order in which this position appears on the ballot |
| created_at | TIMESTAMP | - | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Timestamp of position creation |

### Table: candidates

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | - | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each candidate |
| position_id | BIGINT UNSIGNED | - | FOREIGN KEY → positions(id), NOT NULL, ON DELETE CASCADE | Position for which this candidate is running |
| full_name | VARCHAR | 100 | NOT NULL | Full name of the candidate |
| party | VARCHAR | 100 | NULLABLE | Party or political affiliation |
| platform | TEXT | - | NULLABLE | Candidate's platform statement or goals |
| photo_url | VARCHAR | 255 | NULLABLE | URL to the candidate's photograph |
| created_at | TIMESTAMP | - | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Timestamp of candidate creation |

### Table: votes

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | - | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each vote record |
| voter_id | BIGINT UNSIGNED | - | FOREIGN KEY → users(id), NOT NULL, ON DELETE CASCADE | User who cast the vote |
| election_id | BIGINT UNSIGNED | - | FOREIGN KEY → elections(id), NOT NULL, ON DELETE CASCADE | Election in which the vote was cast |
| position_id | BIGINT UNSIGNED | - | FOREIGN KEY → positions(id), NOT NULL, ON DELETE CASCADE | Position being voted for |
| candidate_id | BIGINT UNSIGNED | - | FOREIGN KEY → candidates(id), NOT NULL, ON DELETE CASCADE | Candidate who received the vote |
| voted_at | TIMESTAMP | - | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Timestamp when the vote was cast |

**Constraints:** UNIQUE (voter_id, election_id, position_id) — prevents double-voting for the same position in the same election.

### Table: election_program (Pivot Table)

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| election_id | BIGINT UNSIGNED | - | FOREIGN KEY → elections(id), NOT NULL, ON DELETE CASCADE, PRIMARY KEY (composite) | Reference to the election |
| program_id | BIGINT UNSIGNED | - | FOREIGN KEY → programs(id), NOT NULL, ON DELETE CASCADE, PRIMARY KEY (composite) | Reference to the eligible program |

**Composite Primary Key:** (election_id, program_id)

### Table: otp_verifications

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | - | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each OTP record |
| email | VARCHAR | 100 | NOT NULL | Email address being verified |
| otp | VARCHAR | 255 | NOT NULL | Hashed one-time password code |
| attempts | TINYINT UNSIGNED | - | NOT NULL, DEFAULT 0 | Number of verification attempts made |
| form_data | TEXT | - | NOT NULL | JSON-encoded registration form data |
| expires_at | TIMESTAMP | - | NOT NULL | Timestamp when the OTP expires |
| created_at | TIMESTAMP | - | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Timestamp of OTP record creation |
| updated_at | TIMESTAMP | - | NULLABLE | Timestamp of last OTP record update |

### Table: audit_logs

| Field Name | Data Type | Length | Constraints | Description |
|---|---|---|---|---|
| id | BIGINT UNSIGNED | - | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each audit log entry |
| user_id | BIGINT UNSIGNED | - | FOREIGN KEY → users(id), NULLABLE, ON DELETE SET NULL | User who performed the action |
| action | VARCHAR | 255 | NOT NULL, INDEXED | Type of action performed |
| description | TEXT | - | NOT NULL | Human-readable description of the event |
| subject_type | VARCHAR | 255 | NULLABLE | Type of entity affected by the action |
| subject_id | BIGINT UNSIGNED | - | NULLABLE | ID of the affected entity |
| ip_address | VARCHAR | 45 | NULLABLE | IP address from which the action was performed |
| created_at | TIMESTAMP | - | NOT NULL, DEFAULT CURRENT_TIMESTAMP, INDEXED | Timestamp when the action occurred |

## C. Relationship Descriptions

**Users and Programs (Many-to-One):** Each user belongs to exactly one academic program through the `program_id` foreign key, while each program can have many users associated with it. This relationship is essential for determining voter eligibility, as elections are restricted to specific programs. The foreign key uses ON DELETE SET NULL, meaning that if a program is deleted, the program_id of associated users is set to null rather than deleting the users.

**Elections and Programs (Many-to-Many):** An election can be eligible for multiple programs, and a program can participate in multiple elections. This many-to-many relationship is implemented through the `election_program` pivot table, which contains foreign keys referencing both `elections.id` and `programs.id` as a composite primary key. This design allows flexible eligibility configuration where administrators can select which programs can vote in which elections.

**Elections and Positions (One-to-Many):** Each election can have multiple positions (e.g., President, Vice President, Secretary), but each position belongs to exactly one election. The `positions` table contains an `election_id` foreign key that enforces this relationship. When an election is deleted, all its associated positions are automatically deleted through the ON DELETE CASCADE constraint.

**Positions and Candidates (One-to-Many):** Each position can have multiple candidates running for it, while each candidate belongs to exactly one position. The `candidates` table contains a `position_id` foreign key. When a position is deleted, all its candidates are automatically deleted.

**Users and Votes (One-to-Many):** Each user (voter) can cast multiple votes across different elections and positions, but each vote belongs to exactly one user. The `votes` table contains a `voter_id` foreign key referencing `users.id`. The unique constraint on (voter_id, election_id, position_id) ensures that a voter cannot vote more than once for the same position in the same election.

**Elections and Votes (One-to-Many):** Each election can receive many votes, but each vote belongs to exactly one election. The `votes` table contains an `election_id` foreign key.

**Positions and Votes (One-to-Many):** Each position can receive many votes, but each vote belongs to exactly one position. The `votes` table contains a `position_id` foreign key.

**Candidates and Votes (One-to-Many):** Each candidate can receive many votes, but each vote belongs to exactly one candidate. The `votes` table contains a `candidate_id` foreign key.

**Users and Audit Logs (One-to-Many):** Each user can have multiple audit log entries associated with their actions. The `audit_logs` table contains a `user_id` foreign key with ON DELETE SET NULL, ensuring audit history is preserved even if a user account is deleted.

---

---

# CHAPTER 6: SQL IMPLEMENTATION OF CRUD OPERATIONS

## A. Data Entry (CREATE)

Data entry in the Online Voting System occurs through multiple forms and interfaces, each corresponding to different system entities. The primary data entry operations are described below.

**User Registration:**

User registration is the most complex data entry process, occurring through a multi-step form. After email OTP verification and face capture, the system creates the user record. The data flow begins with the front-end Alpine.js component collecting form data. The `AuthController@register` method processes the registration after OTP verification, and the `FaceAuthController@register` method completes the process after face indexing.

The following SQL INSERT operation is executed when a new user is created after successful face registration:

```sql
INSERT INTO users (
    username, password, full_name, email, student_id, 
    program_id, role, status, aws_face_id, aws_face_ids,
    created_at, updated_at
) VALUES (
    'john.doe',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'John Doe',
    'john.doe@example.com',
    '2024-00001',
    5,
    'voter',
    'active',
    'a1b2c3d4-e5f6-7890-abcd-ef1234567890',
    '["a1b2c3d4-e5f6-7890-abcd-ef1234567890", "b2c3d4e5-f6a7-8901-bcde-f12345678901", "c3d4e5f6-a7b8-9012-cdef-123456789012"]',
    CURRENT_TIMESTAMP,
    CURRENT_TIMESTAMP
);
```

The data flow for this operation proceeds as follows:

1. The front-end captures three base64-encoded face images and sends them with a POST request to the server.
2. The `FaceAuthController@register` method receives the request, validates the images array, and retrieves the registration data from the session.
3. The controller calls `AwsRekognitionService::indexFaces()` for each image, which communicates with AWS Rekognition.
4. AWS returns FaceId identifiers for successfully indexed faces.
5. The controller constructs the user data array with all registration fields.
6. Laravel's `User::create($userData)` method executes the INSERT query via Eloquent ORM.
7. The created user record is returned and used to log the user in.

**Election Creation:**

Election creation involves inserting records into multiple tables. The administrator fills in the election form with title, description, dates, and program eligibility selections.

```sql
-- Insert the election record
INSERT INTO elections (title, description, start_date, end_date, status, created_at, updated_at)
VALUES (
    'Student Government Elections 2026',
    'Annual election for student government officers',
    '2026-06-15',
    '2026-06-20',
    'pending',
    CURRENT_TIMESTAMP,
    CURRENT_TIMESTAMP
);

-- Insert program eligibility records
INSERT INTO election_program (election_id, program_id)
VALUES 
    (1, 1),
    (1, 2),
    (1, 3),
    (1, 4);
```

**Position and Candidate Creation:**

After an election is created, the administrator adds positions and candidates through separate forms.

```sql
-- Insert a position
INSERT INTO positions (election_id, title, description, max_votes, display_order, created_at)
VALUES (
    1,
    'President',
    'Chief executive officer of the student government',
    1,
    1,
    CURRENT_TIMESTAMP
);

-- Insert candidates for the position
INSERT INTO candidates (position_id, full_name, party, platform, photo_url, created_at)
VALUES 
    (1, 'Alice Santos', 'Unity Party', 'Promoting academic excellence and student welfare', 'candidates/photo1.jpg', CURRENT_TIMESTAMP),
    (1, 'Bob Reyes', 'Progress Coalition', 'Digital transformation and campus modernization', 'candidates/photo2.jpg', CURRENT_TIMESTAMP);
```

**Form Validation:**

Laravel provides built-in validation for all data entry operations. The following example shows validation rules for user creation:

```php
$request->validate([
    'username' => 'required|string|max:50|unique:users',
    'email' => 'required|email|max:100|unique:users',
    'password' => 'required|string|min:8',
    'full_name' => 'required|string|max:100',
    'student_id' => 'nullable|string|max:50',
    'program_id' => 'required|exists:programs,id',
]);
```

**OTP Verification Data Entry:**

When a user requests email verification during registration, the system stores the OTP record:

```sql
INSERT INTO otp_verifications (email, otp, form_data, expires_at, created_at)
VALUES (
    'john.doe@example.com',
    '$2y$10$hashedOtpValueHere',
    '{"username":"john.doe","password":"realpw","full_name":"John Doe","email":"john.doe@example.com","program_id":5}',
    DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 15 MINUTE),
    CURRENT_TIMESTAMP
);
```

## B. Data Views (READ)

Data retrieval operations are used extensively throughout the system to display information to users. The following examples demonstrate key read operations.

**User Login Verification:**

When a user attempts to log in, the system retrieves their record by email:

```sql
SELECT id, username, password, full_name, email, role, status, 
       aws_face_id, aws_face_ids
FROM users
WHERE email = 'john.doe@example.com'
LIMIT 1;
```

**Retrieving Active Elections for a Voter:**

When a voter views the active elections page, the system queries elections eligible for their program:

```sql
SELECT e.id, e.title, e.description, e.start_date, e.end_date, e.status
FROM elections e
INNER JOIN election_program ep ON e.id = ep.election_id
WHERE ep.program_id = 5
  AND e.status = 'active'
  AND e.start_date <= CURDATE()
  AND e.end_date >= CURDATE()
ORDER BY e.start_date ASC;
```

**Retrieving Positions and Candidates for a Ballot:**

When a voter opens an election to cast their vote, the system retrieves all positions and candidates:

```sql
-- Retrieve positions ordered by display_order
SELECT p.id, p.title, p.description, p.max_votes, p.display_order
FROM positions p
WHERE p.election_id = 1
ORDER BY p.display_order ASC;

-- For each position, retrieve candidates
SELECT c.id, c.full_name, c.party, c.platform, c.photo_url
FROM candidates c
WHERE c.position_id = 1
ORDER BY c.full_name ASC;
```

**Checking if a Voter Has Already Voted:**

Before displaying the ballot, the system checks if the voter has already cast votes:

```sql
SELECT position_id, candidate_id
FROM votes
WHERE voter_id = 42
  AND election_id = 1;
```

**Generating Election Results:**

When viewing results, the system aggregates vote data:

```sql
SELECT 
    p.id AS position_id,
    p.title AS position_title,
    c.id AS candidate_id,
    c.full_name AS candidate_name,
    COUNT(v.id) AS vote_count,
    ROUND(COUNT(v.id) * 100.0 / total_pos_votes.total, 2) AS vote_percentage
FROM positions p
INNER JOIN candidates c ON c.position_id = p.id
LEFT JOIN votes v ON v.candidate_id = c.id AND v.position_id = p.id
INNER JOIN (
    SELECT position_id, COUNT(*) AS total
    FROM votes
    WHERE election_id = 1
    GROUP BY position_id
) total_pos_votes ON total_pos_votes.position_id = p.id
WHERE p.election_id = 1
GROUP BY p.id, c.id, total_pos_votes.total
ORDER BY p.display_order ASC, vote_count DESC;
```

**Audit Log Retrieval:**

Administrators can view audit logs filtered by action type, user, or date range:

```sql
SELECT al.id, u.full_name, u.email, al.action, al.description, 
       al.subject_type, al.subject_id, al.ip_address, al.created_at
FROM audit_logs al
LEFT JOIN users u ON al.user_id = u.id
WHERE al.created_at >= '2026-06-01'
  AND al.created_at <= '2026-06-30'
ORDER BY al.created_at DESC
LIMIT 100;
```

## C. Data Manipulation (UPDATE)

Update operations modify existing records in the database. The system uses updates for various purposes including status changes, profile updates, and session management.

**Election Status Update:**

When an administrator activates or closes an election:

```sql
UPDATE elections
SET status = 'active', updated_at = CURRENT_TIMESTAMP
WHERE id = 1;

-- Or to close the election:
UPDATE elections
SET status = 'closed', updated_at = CURRENT_TIMESTAMP
WHERE id = 1;
```

**User Session Token Update:**

After authentication, the system generates and stores a new session token:

```sql
UPDATE users
SET session_token = '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8',
    updated_at = CURRENT_TIMESTAMP
WHERE id = 42;
```

**User Account Update:**

Administrators or users can update profile information:

```sql
UPDATE users
SET full_name = 'John Michael Doe',
    student_id = '2024-00001',
    program_id = 8,
    updated_at = CURRENT_TIMESTAMP
WHERE id = 42;
```

**User Status Toggle (Activate/Deactivate):**

Administrators can activate or deactivate user accounts:

```sql
UPDATE users
SET status = 'inactive', updated_at = CURRENT_TIMESTAMP
WHERE id = 42;
```

**Candidate Update:**

Administrators can modify candidate details:

```sql
UPDATE candidates
SET full_name = 'Alice Marie Santos',
    party = 'Unity Party',
    platform = 'Promoting academic excellence, student welfare, and campus sustainability',
    photo_url = 'candidates/updated_photo.jpg'
WHERE id = 1;
```

**Password Update:**

The system uses Laravel's `Hash::make()` to hash passwords before storage:

```sql
UPDATE users
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    updated_at = CURRENT_TIMESTAMP
WHERE id = 42;
```

## D. Search and Delete Records (DELETE)

**Search Functionality:**

The system implements search functionality using SQL WHERE clauses with pattern matching and filtering conditions.

Search for users by name or email:

```sql
SELECT id, username, full_name, email, student_id, role, status, created_at
FROM users
WHERE full_name LIKE '%John%'
   OR email LIKE '%john%'
ORDER BY full_name ASC;
```

Filter users by role and status:

```sql
SELECT id, username, full_name, email, student_id, role, status
FROM users
WHERE role = 'voter'
  AND status = 'active'
ORDER BY full_name ASC;
```

Search elections by title:

```sql
SELECT id, title, start_date, end_date, status
FROM elections
WHERE title LIKE '%Student%'
ORDER BY start_date DESC;
```

**Delete Operations:**

Delete operations in the system are governed by referential integrity constraints (foreign keys) and cascading rules.

Delete a user account (removes associated votes, audit logs reference preserved, AWS face data deleted via service):

```sql
-- Step 1: Delete associated AWS face data (performed by AwsRekognitionService)
-- This happens in PHP before the SQL delete

-- Step 2: Delete the user
DELETE FROM users WHERE id = 42;

-- Associated votes are automatically deleted due to ON DELETE CASCADE
-- Audit logs user_id is set to NULL due to ON DELETE SET NULL
```

Delete a candidate:

```sql
DELETE FROM candidates WHERE id = 1;

-- Associated votes for this candidate are automatically deleted
```

Delete a position and all associated candidates:

```sql
DELETE FROM positions WHERE id = 1;

-- Associated candidates are automatically deleted due to ON DELETE CASCADE
-- Associated votes for those candidates are also cascaded
```

Delete an election and all associated data:

```sql
DELETE FROM elections WHERE id = 1;

-- The following are automatically deleted due to ON DELETE CASCADE:
--   - election_program records for this election
--   - positions belonging to this election
--   - candidates belonging to those positions
--   - votes associated with those candidates/positions
```

Delete expired OTP records (cleanup operation):

```sql
DELETE FROM otp_verifications
WHERE expires_at < DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 24 HOUR);
```

**Data Flow for Delete Operations:**

1. The administrator initiates the delete action from the user interface.
2. The front-end sends a DELETE request to the server route.
3. The controller method receives the request and validates the user's authorization (middleware checks role).
4. For user deletion, the `UserController@destroy` method first calls `AwsRekognitionService::deleteFaces()` to remove the user's facial data from AWS Rekognition.
5. If the AWS deletion succeeds, the controller calls `$user->delete()`.
6. Laravel Eloquent ORM executes the DELETE query.
7. The database enforces foreign key constraints, automatically cascading the deletion to related records where applicable (votes) or setting foreign keys to NULL (audit_logs).
8. An audit log entry is created documenting the deletion.
9. The server returns a success response, and the front-end updates the user listing.

---

**END OF DOCUMENTATION**
