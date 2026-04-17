# ADSSU Online Voting System — Mermaid Diagrams

These diagrams can be pasted into app.diagrams.net (Extras → Edit Diagram → switch to Mermaid) or any Mermaid renderer.

---

## 1. System Architecture Diagram

```mermaid
graph TB
    subgraph Client["🌐 Client Layer (Browser)"]
        A1["HTML5 + Tailwind CSS 3.x"]
        A2["Alpine.js 3.x"]
        A3["Google OAuth 2.0 Redirect"]
    end

    subgraph Server["⚙️ Application Server (Laravel 10.x / PHP 8.x)"]
        B1["Routes (web.php)"]
        B2["Middleware (auth, role:admin)"]
        B3["Controllers"]
        B4["Eloquent Models"]
        B5["Blade Views"]
        B6["Laravel Socialite"]

        B1 --> B2 --> B3 --> B4
        B3 --> B5
        B6 -.-> B3
    end

    subgraph DB["🗄️ Database Server (MySQL 8.x)"]
        C1["users"]
        C2["elections"]
        C3["programs"]
        C4["election_program"]
        C5["positions"]
        C6["candidates"]
        C7["votes"]
    end

    Client -->|"HTTP Request/Response"| Server
    Server -->|"Eloquent Queries (SQL)"| DB

    style Client fill:#D1FAE5,stroke:#047857,color:#064E3B
    style Server fill:#A7F3D0,stroke:#047857,color:#064E3B
    style DB fill:#ECFDF5,stroke:#047857,color:#064E3B
```

---

## 2. Use Case Diagram

```mermaid
graph LR
    subgraph System["ADSSU Online Voting System"]
        UC1["Register Account"]
        UC2["Login (Manual / Google)"]
        UC3["Edit Profile"]
        UC4["View Active Elections"]
        UC5["Cast Vote"]
        UC6["View Results"]
        UC7["Logout"]
        UC8["Create Election"]
        UC9["Add Position"]
        UC10["Add Candidate"]
        UC11["Manage Election Programs"]
        UC12["Activate/Close Election"]
        UC13["Manage Users"]
        UC14["Check Program Eligibility"]
        UC15["Filter by Program"]
    end

    Voter((Voter))
    Admin((Admin))
    SuperAdmin((Super Admin))

    Voter --> UC1
    Voter --> UC2
    Voter --> UC3
    Voter --> UC4
    Voter --> UC5
    Voter --> UC6
    Voter --> UC7

    Admin --> UC2
    Admin --> UC8
    Admin --> UC9
    Admin --> UC10
    Admin --> UC11
    Admin --> UC12
    Admin --> UC6
    Admin --> UC7

    SuperAdmin --> Admin
    SuperAdmin --> UC13

    UC5 -.->|"<<include>>"| UC14
    UC4 -.->|"<<include>>"| UC15

    style System fill:#D1FAE5,stroke:#047857
    style Voter fill:#FEF3C7,stroke:#D97706
    style Admin fill:#A7F3D0,stroke:#047857
    style SuperAdmin fill:#DDD6FE,stroke:#7C3AED
```

---

## 3. Sequence Diagram — Voter Registration (CREATE)

```mermaid
sequenceDiagram
    actor V as Voter (Browser)
    participant S as Laravel Server<br/>(AuthController)
    participant D as MySQL Database

    V->>S: GET /register
    S->>D: SELECT * FROM programs ORDER BY college, name
    D-->>S: Return 27 programs
    S-->>V: Return register view with program dropdown

    V->>S: POST /register {name, email, student_id, program_id, username, password}
    S->>S: Validate input + check @adssu.edu.ph domain
    S->>D: INSERT INTO users (username, password, full_name, email, student_id, program_id, role)
    D-->>S: Confirm insert (user_id)
    S-->>V: Redirect to /login with success message
```

---

## 4. Sequence Diagram — Login as Voter (READ/AUTH)

```mermaid
sequenceDiagram
    actor V as Voter (Browser)
    participant S as Laravel Server<br/>(AuthController)
    participant D as MySQL Database

    V->>S: GET /login
    S-->>V: Return login view

    V->>S: POST /login {username, password}
    S->>D: SELECT * FROM users WHERE username = ?
    D-->>S: Return user record
    S->>S: Hash::check(password, user.password)
    S->>S: Auth::login(user)
    S-->>V: Redirect to / (Vote Now dashboard)
```

---

## 5. Sequence Diagram — Cast Vote (CREATE)

```mermaid
sequenceDiagram
    actor V as Voter (Browser)
    participant S as Laravel Server<br/>(VoteController)
    participant D as MySQL Database

    V->>S: GET /vote/{election}
    S->>D: SELECT * FROM elections WHERE id = ?
    D-->>S: Return election
    S->>D: SELECT * FROM election_program WHERE election_id = ?
    D-->>S: Return eligible program_ids
    S->>S: Check voter.program_id in eligible programs
    S->>D: SELECT * FROM votes WHERE voter_id = ? AND election_id = ?
    D-->>S: Return empty (not voted yet)
    S->>D: SELECT positions + candidates WHERE election_id = ?
    D-->>S: Return ballot data
    S-->>V: Return ballot view

    V->>S: POST /vote/{election} {votes: {position_id: candidate_id}}
    S->>S: Re-validate program access + duplicate vote
    S->>D: BEGIN TRANSACTION
    loop For each position
        S->>D: INSERT INTO votes (voter_id, election_id, position_id, candidate_id)
    end
    S->>D: COMMIT
    D-->>S: Confirm all inserts
    S-->>V: Redirect with success "🎉 Vote submitted!"
```

---

## 6. Sequence Diagram — View Results (READ)

```mermaid
sequenceDiagram
    actor U as User (Browser)
    participant S as Laravel Server<br/>(VoteController)
    participant D as MySQL Database

    U->>S: GET /results/{election}
    S->>S: Check user role + program access
    S->>D: SELECT positions, candidates, COUNT(votes) GROUP BY candidate_id
    D-->>S: Return vote counts per candidate
    S->>D: SELECT COUNT(DISTINCT voter_id) FROM votes WHERE election_id = ?
    D-->>S: Return total voters
    S->>D: SELECT COUNT(*) FROM users WHERE program_id IN (eligible programs)
    D-->>S: Return eligible voter count
    S->>S: Calculate turnout % = total_voters / eligible_voters
    S-->>U: Return results view with stats, progress bars, winner badges
```

---

## 7. Sequence Diagram — Edit Profile (UPDATE)

```mermaid
sequenceDiagram
    actor U as User (Browser)
    participant S as Laravel Server<br/>(ProfileController)
    participant D as MySQL Database

    U->>S: GET /profile
    S->>D: SELECT * FROM users WHERE id = ? WITH program
    D-->>S: Return user + program
    S->>D: SELECT * FROM programs ORDER BY college, name
    D-->>S: Return all programs
    S-->>U: Return profile view with edit form

    U->>S: PUT /profile {full_name, student_id, program_id, new_password?}
    S->>S: Validate input
    S->>D: UPDATE users SET full_name=?, student_id=?, program_id=? WHERE id=?
    D-->>S: Confirm update
    S-->>U: Redirect with success "Profile updated!"
```

---

## 8. Sequence Diagram — Create Election (CREATE)

```mermaid
sequenceDiagram
    actor A as Admin (Browser)
    participant S as Laravel Server<br/>(ElectionController)
    participant D as MySQL Database

    A->>S: POST /elections {title, description, start_date, end_date, program_ids[]}
    S->>S: Validate input
    S->>D: INSERT INTO elections (title, description, start_date, end_date, status='pending')
    D-->>S: Return election_id
    S->>D: INSERT INTO election_program (election_id, program_id) FOR EACH program_id
    D-->>S: Confirm pivot inserts
    S-->>A: Redirect to /elections with success
```

---

## 9. Sequence Diagram — Logout

```mermaid
sequenceDiagram
    actor U as User (Browser)
    participant S as Laravel Server<br/>(AuthController)

    U->>S: POST /logout
    S->>S: Auth::logout()
    S->>S: Session::invalidate()
    S-->>U: Redirect to /login
```

---

## 10. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users {
        bigint id PK
        varchar username UK
        varchar password
        varchar full_name
        varchar email UK
        varchar student_id
        bigint program_id FK
        varchar google_id
        varchar avatar
        enum role
        varchar status
        timestamp created_at
        timestamp updated_at
    }

    elections {
        bigint id PK
        varchar title
        text description
        date start_date
        date end_date
        enum status
        timestamp created_at
        timestamp updated_at
    }

    programs {
        bigint id PK
        varchar college
        varchar name
        varchar abbreviation
    }

    election_program {
        bigint election_id FK
        bigint program_id FK
    }

    positions {
        bigint id PK
        bigint election_id FK
        varchar title
        text description
        int max_votes
        int display_order
        timestamp created_at
        timestamp updated_at
    }

    candidates {
        bigint id PK
        bigint position_id FK
        varchar full_name
        varchar party
        text platform
        timestamp created_at
        timestamp updated_at
    }

    votes {
        bigint id PK
        bigint voter_id FK
        bigint election_id FK
        bigint position_id FK
        bigint candidate_id FK
        timestamp created_at
        timestamp updated_at
    }

    programs ||--o{ users : "has many"
    programs ||--o{ election_program : "participates in"
    elections ||--o{ election_program : "restricted to"
    elections ||--o{ positions : "has many"
    positions ||--o{ candidates : "has many"
    users ||--o{ votes : "casts"
    elections ||--o{ votes : "receives"
    positions ||--o{ votes : "tallied for"
    candidates ||--o{ votes : "voted for"
```
