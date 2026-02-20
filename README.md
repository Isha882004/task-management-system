# Task Management System

## Tech Stack
- Windows (XAMPP Environment)
- Apache Server
- PHP 8.x (Core PHP – No Frameworks)
- MySQL Database
- HTML5 / CSS3
- Bootstrap 5
- jQuery / AJAX
- REST-style APIs (GET, POST, PUT, DELETE)

---

## Features Implemented

### 1. Authentication & Authorization
- Secure Login & Logout system
- Session-based authentication
- Role-based access control:
  - Admin (Manager)
  - User (Employee)
- Password hashing using PHP `password_hash()`
- Prepared statements for secure database interaction

---

### 2. Employee Features (User Role)
After login, employees can:

- View Assigned Tasks
- Update Task Status (Pending / In Progress / Completed)
- Apply for Leave
- Check Leave Status
- Fill Daily Attendance
- Access Help Desk / Support System
- View Profile & Logout

---

### 3. Manager Features (Admin Role)

Managers can:

- Create Tasks
- Assign Tasks to Employees
- Update/Delete Tasks
- Manage Users
- Approve/Reject Leave Requests
- View Attendance Records
- Manage Support Tickets
- Monitor Dashboard Summary

---

### 4. Core CRUD Modules
- Employee Management
- Task Management
- Leave Management
- Attendance Management
- Help Desk System

Each module includes:
- Create
- Read
- Update
- Delete

---

### 5. Database Design

- Minimum 5+ tables
- Proper foreign key relationships
- Created_at & Updated_at fields for auditing

Example tables:
- users
- tasks
- leaves
- attendance
- Help desk

Database file available in:
`/database/schema.sql`

---

### 6. REST-style APIs Implemented

APIs implemented for core modules using:

- GET
- POST
- PUT / PATCH
- DELETE

Tested using Postman.

---

### 7. Security Implementation

- Password hashing (bcrypt)
- Prepared statements (SQL injection prevention)
- Input validation (Server-side)
- Session management
- Role-based route protection

---

## Setup Instructions

1. Install XAMPP
2. Move project to: /xampp/htdocs/
3. Import database:
- Open phpMyAdmin
- Create new database:
- Import `/database/schema.sql`
4. Update database credentials in: includes/connection.php
5. Start Apache & MySQL
6. Open in browser: http://localhost/task management system
7. Clone repository:  git clone https://github.com/Isha882004/task-management-system.git
  
---

---

## Test Credentials

### Admin (Manager)
Email: admin@example.com  
Password: Admin123

### Employee (User)
Email: employee@example.com  
Password: User123

---

## API Endpoints

### Task APIs
- GET /api/tasks.php
- POST /api/tasks.php
- PUT /api/tasks.php?id={id}
- DELETE /api/tasks.php?id={id}

### Leave APIs
- GET /api/leaves.php
- POST /api/leaves.php

### Attendance APIs
- GET /api/attendance.php
- POST /api/attendance.php

(All APIs tested using Postman)

---

## Known Limitations

- No email notification system
- No file upload for profile images
- Pagination not implemented
- Basic UI (Focused more on functionality)

---

## Screenshots



Example:
- Login Page
- Admin Dashboard
- Employee Dashboard
- Task Management Page
- Leave Management Page
- API Testing via Postman
-  ---
 ## Development Note

This project was initially developed locally using XAMPP and later structured and pushed to GitHub with meaningful commits representing development phases.
