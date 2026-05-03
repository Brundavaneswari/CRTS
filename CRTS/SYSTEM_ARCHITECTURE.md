# SYSTEM ARCHITECTURE DIAGRAM

The following diagram represents the architecture of the Complaint Registration and Tracking System (CRTS).

## Mermaid Diagram

```mermaid
flowchart TB
    U[User]
    A[Admin]
    S[Staff]

    UI[Frontend Layer<br/>HTML<br/>CSS<br/>Bootstrap<br/>JavaScript]
    APP[Application Layer<br/>PHP<br/>index.php Router<br/>config/functions.php]
    DBL[Data Layer<br/>PDO Database Access<br/>config/database.php]
    DB[(MySQL / MariaDB<br/>crts_db)]
    DEP[Deployment Environment<br/>XAMPP<br/>Apache + PHP + MySQL<br/>http://localhost/CRTS]

    U <--> UI
    A <--> UI
    S <--> UI

    UI <--> APP
    APP <--> DBL
    DBL <--> DB
    DEP --- UI
    DEP --- APP
    DEP --- DBL
    DEP --- DB
```

## Simple Text Diagram

```text
User / Admin / Staff
        |
        v
Frontend Layer
HTML, CSS, Bootstrap, JavaScript
views/, assets/
        |
        v
Application Layer
PHP
index.php
config/config.php
config/functions.php
        |
        v
Data Access Layer
PDO
config/database.php
        |
        v
Database Layer
MySQL / MariaDB
crts_db
        |
        v
Deployment Environment
XAMPP (Apache + PHP + MySQL)
http://localhost/CRTS
```

## Explanation

- `User`, `Admin`, and `Staff` access the system through browser-based interfaces.
- The frontend is built with PHP views, HTML, CSS, Bootstrap, and JavaScript.
- `index.php` acts as the main router and loads role-specific modules.
- `config/functions.php` contains reusable business logic such as complaint creation, assignment, notifications, and status updates.
- `config/database.php` connects the application to MySQL using PDO.
- The project is deployed locally using XAMPP on `localhost`.
