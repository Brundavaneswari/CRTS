# COMPLAINT REGISTRATION AND TRACKING SYSTEM

## Project Report

Submitted in partial fulfillment of the requirements for the award of the degree of

### MASTER OF COMPUTER APPLICATIONS

**Submitted by**
- Student Name: `[Your Name]`
- Hall Ticket No: `[Your Hall Ticket Number]`

**Under the esteemed guidance of**
- Guide Name: `[Guide Name]`

**Department of Computer Applications**
- Institution Name: `[Your College / University Name]`
- Academic Year: `2024-2025`

---

## CERTIFICATE

This is to certify that the project work entitled **Complaint Registration and Tracking System** is a bona fide work carried out by `[Your Name]` in partial fulfillment of the requirements for the award of the degree of **Master of Computer Applications**.

This report has been prepared under the guidance and supervision of `[Guide Name]` and is submitted as a record of the original work completed during the academic year `2024-2025`.

**Internal Guide** — `[Guide Name]`  
**Head of the Department** — `[HOD Name]`

---

## DECLARATION

I hereby declare that the project report entitled **Complaint Registration and Tracking System** submitted in partial fulfillment of the requirements for the award of the degree of **Master of Computer Applications** is my original work.

I further declare that this work has not been submitted either in part or in full to any other university or institution for the award of any degree, diploma, or certificate.

**Signature of the Student**  
`[Your Name]` — `[Hall Ticket Number]`

---

## ACKNOWLEDGEMENT

I express my sincere gratitude to my guide, `[Guide Name]`, for the valuable guidance, encouragement, and continuous support provided throughout the development of this project.

I also extend my heartfelt thanks to the Head of the Department, faculty members, and management of `[Institution Name]` for providing the facilities and academic environment necessary to complete this work successfully.

Finally, I thank my family and friends for their encouragement and support during the course of this project.

---

## ABSTRACT

The **Complaint Registration and Tracking System (CRTS)** is a web-based application developed to simplify the process of registering, managing, and resolving complaints in an organized and transparent manner. The system allows users to submit complaints online, monitor the status of their requests, and receive updates until final resolution.

The application provides separate modules for users, administrators, and staff members. Users can create complaints, track them, and submit feedback after resolution. Administrators can review complaints, assign them to staff, manage categories and users, and generate reports. Staff members can handle assigned complaints, update progress, and record final resolutions.

This project helps reduce delays and inefficiencies present in traditional complaint handling methods by providing centralized data management, workflow tracking, status visibility, and accountability.

---

## 1. INTRODUCTION

### 1.1 Overview

The Complaint Registration and Tracking System is designed to provide a digital platform for managing public or institutional complaints. Instead of relying on manual registers, emails, or verbal communication, the system offers a structured complaint lifecycle from submission to closure.

The project is implemented using PHP, MySQL, Bootstrap 5, HTML, CSS, and JavaScript. It supports multiple user roles and provides a centralized database for storing complaints, updates, notifications, and feedback.

### 1.2 Need for the Project

In many organizations and institutions, complaint management is handled manually, which leads to delayed registration, poor tracking, lack of accountability, missing communication between departments, and difficulty in generating reports. This project addresses these issues by introducing a role-based tracking system that ensures complaints are recorded, assigned, updated, and resolved transparently.

### 1.3 Objectives

- Provide an online interface for complaint registration
- Enable users to track complaint progress with a unique complaint ID
- Assist administrators in reviewing and assigning complaints
- Help staff members process complaints with proper status updates
- Maintain complaint history, notifications, and user feedback
- Improve efficiency, transparency, and accountability

### 1.4 Scope

The scope includes user registration and login, complaint submission and tracking, admin complaint management and assignment, staff complaint processing and resolution, notifications and feedback handling, and dashboard statistics with reporting.

---

## 2. SYSTEM ANALYSIS AND FEASIBILITY STUDY

### 2.1 Existing System

In the existing manual complaint handling process, complaints are generally recorded using notebooks, spreadsheets, emails, or oral communication. These methods are not efficient when the number of complaints increases. The major drawbacks are: records can be lost or duplicated; status updates are not visible to users; assignment is inconsistent; reporting is time-consuming; and there is no unified complaint history.

### 2.2 Proposed System

The proposed system is a centralized web application that records each complaint with a unique ID and tracks every update made to it. It provides separate dashboards for users, administrators, and staff members. The system supports complaint categorization, priority assignment, status updates, staff allocation, notifications, and feedback collection.

### 2.3 Advantages

- Simple and user-friendly interface
- Centralized complaint storage
- Faster assignment and resolution
- Real-time status tracking
- Better transparency between users and authorities
- Easier maintenance of reports and records

### 2.4 Feasibility Study

**Technical Feasibility:** The project uses common web technologies such as PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap, which are widely available and can be run easily using XAMPP.

**Economic Feasibility:** The system is developed using open-source technologies. No high licensing cost is required for development or local deployment.

**Operational Feasibility:** Users, admins, and staff can interact with it through a browser-based interface. The workflow is simple and can be adopted without extensive training.

---

## 3. SYSTEM DESIGN

### 3.1 Architecture

The project follows a modular PHP structure:

- `index.php` works as the main entry point and router
- `config/config.php` contains configuration and session handling
- `config/database.php` manages database connectivity through PDO
- `config/functions.php` contains reusable business logic
- `views/` contains role-specific user interfaces
- `database/` contains schema and seed files
- `assets/` stores CSS and JavaScript resources

System architecture diagram:

```mermaid
flowchart TB
    U[User]
    A[Admin]
    S[Staff]

    UI[Frontend Layer<br/>HTML / CSS / Bootstrap / JavaScript]
    APP[Application Layer<br/>PHP Router / Business Logic]
    DBL[Data Layer<br/>PDO Database Access]
    DB[(MySQL / MariaDB<br/>crts_db)]
    DEP[Deployment Environment<br/>XAMPP]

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

### 3.2 User Roles

**User Module:** Register and log in; submit complaints; view complaint history; track complaint status; receive notifications; update profile; submit feedback after resolution.

**Admin Module:** Log in to admin dashboard; view all complaints; filter complaints; assign complaints to staff; manage users, staff, categories, and priorities; view reports and settings; receive notifications.

**Staff Module:** Log in to staff dashboard; view assigned complaints; update complaint status; add notes and resolutions; manage profile; view complaint history and notifications.

### 3.3 Complaint Workflow

1. User submits a complaint.
2. Complaint is stored with status `Pending`.
3. Admin reviews the complaint.
4. Admin assigns the complaint to a staff member.
5. Staff updates the complaint as `Assigned`, `In Progress`, `On Hold`, or `Resolved`.
6. User receives updates and may submit feedback after resolution.

### 3.4 Status Codes

| Status ID | Status Name |
| --- | --- |
| `STS001` | Pending |
| `STS002` | Under Review |
| `STS003` | Assigned |
| `STS004` | In Progress |
| `STS005` | On Hold |
| `STS006` | Resolved |
| `STS007` | Rejected |

---

## 4. DATABASE AND MODULE DESIGN

### 4.1 Database Design

The project uses MySQL as the backend database. The major tables are:

- `users`, `admins`, `staff` — account data
- `complaint_categories`, `priority_levels`, `complaint_status` — lookup tables
- `complaints` — core complaint records
- `complaint_updates` — status change history
- `feedback` — user feedback after resolution
- `notifications` — in-app notifications
- `system_settings` — configuration

**Main Relationships:** One user can register many complaints. Each complaint belongs to one category, has one priority level, and one status. A complaint may be assigned to one staff member. One complaint can have multiple update records, and one resolved complaint can have one feedback entry.

### 4.2 Module Description

- **User Registration and Login:** Allows new users to register and existing users to log in securely. Passwords are hashed using PHP password hashing functions.
- **Complaint Registration:** Users submit complaints by selecting a category, priority, title, description, and location. A unique complaint ID is generated automatically.
- **Complaint Tracking:** Users track progress through their dashboard and complaint detail pages, with status history and update logs.
- **Admin Management:** Administrators monitor all complaints, assign them to staff, manage users and staff, maintain categories and priorities, and review reports.
- **Staff Processing:** Staff review assigned complaints, update statuses, add notes, and mark final resolutions.
- **Notification Module:** Generates in-app notifications for users, admins, and staff whenever important complaint-related actions take place.
- **Feedback Module:** After resolution, users submit ratings and feedback to evaluate service quality.

---

## 5. REQUIREMENTS

### 5.1 Software Requirements

- Operating System: Windows
- Server: Apache through XAMPP
- Backend Language: PHP
- Database: MySQL / MariaDB
- Frontend: HTML, CSS, Bootstrap 5, JavaScript
- Browser: Google Chrome, Edge, or any modern browser

### 5.2 Hardware Requirements

- Processor: Intel i3 or above
- RAM: 4 GB or above
- Storage: 10 GB free space
- Internet Browser: any modern browser

---

## 6. IMPLEMENTATION

### 6.1 Project Structure

```text
CRTS/
|-- assets/       CSS and JavaScript resources
|-- config/       Configuration, database, and functions
|-- database/     Schema and seed files
|-- views/        Role-specific user interfaces
|-- index.php     Main entry point and router
|-- README.md     Project documentation
```

### 6.2 Installation Steps

1. Copy the project folder to `C:\xampp\htdocs\CRTS`
2. Start Apache and MySQL in XAMPP
3. Create a database named `crts_db`
4. Import `database/schema.sql`, `database/sample_data.sql`, and `database/staff_insert.sql`
5. Open `http://localhost/CRTS`

### 6.3 Default Credentials

Password for all seeded accounts: `password`

- **Admin:** `admin@crts.com`
- **Staff:** `john.smith@crts.com`, `sarah.johnson@crts.com`, `mike.williams@crts.com`, `emily.davis@crts.com`, `robert.brown@crts.com`
- **Users:** `alice.williams@email.com`, `bob.johnson@email.com`, `charlie.davis@email.com`, `diana.martinez@email.com`, `edward.garcia@email.com`

---

## 7. TECHNOLOGIES USED

**PHP:** A server-side scripting language used for routing, authentication, form handling, complaint logic, session management, and database operations.

**MySQL:** A relational database management system used to store user accounts, complaints, updates, notifications, feedback records, and system settings.

**Bootstrap:** A frontend CSS framework used to build responsive dashboards, forms, tables, alerts, buttons, and role-based pages with consistent styling.

**JavaScript:** Used to improve user interaction on the frontend through dynamic UI behavior such as notifications, form interactions, and client-side usability improvements.

**XAMPP:** A local development environment bundling Apache, PHP, and MySQL, used to run the application locally during development and testing.

---

## 8. TESTING

Testing is performed to verify that the project functions correctly for all user roles and workflows.

- **Unit Testing:** Validates specific features such as user registration, login validation, complaint creation, status update, and notification creation.
- **Integration Testing:** Verifies interaction between modules such as complaint submission and database storage, complaint assignment and staff dashboard update, resolution update and feedback availability, and notification generation after complaint events.
- **User Acceptance Testing:** Ensures the application behaves correctly from the perspective of end users, administrators, and staff members.

### Sample Test Cases

| Test Case | Expected Result |
| --- | --- |
| User logs in with valid credentials | Login successful |
| User submits complaint | Complaint stored with unique ID |
| Admin assigns complaint | Assigned staff updated |
| Staff resolves complaint | Complaint status becomes resolved |
| User submits feedback | Feedback stored successfully |

---

## 9. SYSTEM EVALUATION

### 9.1 Advantages

- Reduces manual paperwork
- Improves transparency in complaint handling
- Enables faster response and assignment
- Provides role-based dashboards
- Stores complaint history centrally
- Supports reporting and feedback collection

### 9.2 Limitations

- Email notifications are not fully implemented in the current codebase
- Attachment handling is not fully developed as a complete upload workflow
- API routes are referenced in `index.php` but corresponding files are not present
- The project is currently optimized for local deployment

### 9.3 Future Enhancements

- Email and SMS notifications
- File upload support for complaint evidence
- Mobile-responsive enhancements and mobile application
- REST API development for third-party integration
- Complaint escalation rules
- Real-time analytics dashboards with charts and graphs
- Audit trails for administrative actions
- AI-based complaint categorization and priority suggestion

---

## 10. SAMPLE CODING

### 10.1 Main Routing and Access Control (index.php)

```php
<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'config/functions.php';

$page = $_GET['page'] ?? 'home';

$publicPages = [
    'home',
    'user/login',
    'user/register',
    'user/forgot-password',
    'admin/login',
    'staff/login'
];

if (!in_array($page, $publicPages) && !authCheck()) {
    redirect('?page=home');
}

switch ($page) {
    case 'user/login':
        include 'views/user/login.php';
        break;
    case 'user/register':
        include 'views/user/register.php';
        break;
    case 'user/dashboard':
        include 'views/user/dashboard.php';
        break;
    case 'admin/dashboard':
        include 'views/admin/dashboard.php';
        break;
    case 'staff/dashboard':
        include 'views/staff/dashboard.php';
        break;
    default:
        include 'views/home.php';
        break;
}
?>
```

### 10.2 Database Connection (config/database.php)

```php
<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'crts_db';
    private $username = 'root';
    private $password = '';
    private $conn = null;

    public function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];
        $this->conn = new PDO($dsn, $this->username, $this->password, $options);
    }

    public function selectOne($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    public function insert($table, $data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($data);
    }
}
?>
```

### 10.3 User Registration

```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password === $confirm_password && strlen($password) >= 6) {
        $userId = generateId('USR', 'users', 'user_id', $db);

        $db->insert('users', [
            'user_id' => $userId,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'username' => $username,
            'password' => hashPassword($password),
            'status' => 'active'
        ]);

        showToast('Registration successful! Please login.', 'success');
        redirect('?page=user/login');
    }
}
?>
```

### 10.4 Complaint Creation

```php
<?php
function createComplaint($data) {
    global $db;

    $complaintId = generateId('CMP', 'complaints', 'complaint_id', $db);
    $data['complaint_id'] = $complaintId;
    $data['status_id'] = 'STS001';

    $db->insert('complaints', $data);

    $updateId = generateId('UPD', 'complaint_updates', 'update_id', $db);
    $db->insert('complaint_updates', [
        'update_id' => $updateId,
        'complaint_id' => $complaintId,
        'status_from' => null,
        'status_to' => 'STS001',
        'updated_by' => $data['user_id'],
        'user_type' => 'user',
        'notes' => 'Complaint submitted'
    ]);

    return $complaintId;
}
?>
```

### 10.5 Admin Assignment Flow

```php
<?php
function assignComplaintToStaff($complaintId, $staffId, $adminId) {
    global $db;

    $db->update(
        'complaints',
        ['assigned_staff_id' => $staffId, 'status_id' => 'STS003'],
        'complaint_id = :id',
        ['id' => $complaintId]
    );

    $updateId = generateId('UPD', 'complaint_updates', 'update_id', $db);
    $staff = getStaffById($staffId);

    $db->insert('complaint_updates', [
        'update_id' => $updateId,
        'complaint_id' => $complaintId,
        'status_from' => 'STS002',
        'status_to' => 'STS003',
        'updated_by' => $adminId,
        'user_type' => 'admin',
        'notes' => 'Assigned to ' . $staff['first_name'] . ' ' . $staff['last_name']
    ]);

    return true;
}
?>
```

### 10.6 Staff Status Update

```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $complaintId !== '') {
    $newStatusId = sanitize($_POST['status_id']);
    $notes = sanitize($_POST['notes']);
    $status = getStatusById($newStatusId);

    updateComplaintStatus($complaintId, $newStatusId, $staffId, 'staff', $notes);

    createNotification(
        $complaint['user_id'],
        'user',
        'Complaint Status Updated',
        "Your complaint {$complaintId} status has been updated.",
        'info',
        '?page=user/complaint-details&id=' . $complaintId
    );

    notifyAdmins(
        'Complaint Status Updated',
        "Complaint {$complaintId} was updated to {$status['status_name']}.",
        'info',
        '?page=admin/all-complaints'
    );
}
?>
```

### 10.7 Notification Helper

```php
<?php
function createNotification($userId, $userType, $title, $message, $type = 'info', $link = null) {
    global $db;

    $notificationId = generateId('NOT', 'notifications', 'notification_id', $db);

    $db->insert('notifications', [
        'notification_id' => $notificationId,
        'user_id' => $userId,
        'user_type' => $userType,
        'title' => $title,
        'message' => $message,
        'type' => $type,
        'link' => $link
    ]);
}
?>
```

### 10.8 SQL Table Sample

```sql
CREATE TABLE complaints (
    id INT PRIMARY KEY AUTO_INCREMENT,
    complaint_id VARCHAR(20) UNIQUE NOT NULL,
    user_id VARCHAR(20) NOT NULL,
    category_id VARCHAR(20) NOT NULL,
    priority_id VARCHAR(20) NOT NULL,
    assigned_staff_id VARCHAR(20),
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(255),
    attachments VARCHAR(500),
    status_id VARCHAR(20) DEFAULT 'STS001',
    resolved_date TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

---

## 11. CONCLUSION

The **Complaint Registration and Tracking System** is a useful web application for managing complaint registration, assignment, tracking, and resolution in a structured manner. It provides transparency to users and improves administrative efficiency through centralized record management and workflow control.

The project demonstrates the practical use of PHP and MySQL in building a multi-user complaint management solution. It is suitable for academic presentation and can be extended further into a production-ready platform.

---

## 12. REFERENCES

1. PHP Official Documentation — https://www.php.net/docs.php
2. MySQL Official Documentation — https://dev.mysql.com/doc/
3. Bootstrap Official Documentation — https://getbootstrap.com/docs/
4. Mozilla Developer Network (MDN) — https://developer.mozilla.org/
5. XAMPP Documentation — https://www.apachefriends.org/

---

## 13. APPENDIX

### Seeded Complaint Categories
Infrastructure, Sanitation, Water Supply, Electricity, Transportation, Noise Pollution, Illegal Construction, Environmental

### Priority Levels
Low, Medium, High, Critical

