# Task Management System (Mini ERP)

> Technical Assignment | XAMPP Stack | PHP & MySQL

---

## Tech Stack
- **OS / Server:** Windows (XAMPP)  
- **Web Server:** Apache  
- **Backend:** PHP 8.x (Core PHP – No Frameworks)  
- **Database:** MySQL (Minimum 5 tables with foreign key relationships)  
- **Frontend:** HTML5, CSS3, Bootstrap 5  
- **Client-Side:** jQuery / AJAX  
- **API Style:** RESTful APIs (GET, POST, PUT, DELETE)  

---

## Features Implemented

### 1. Authentication & Authorization
- Secure **Login & Logout** system  
- Session-based authentication  
- **Role-based access control:**
  - **Admin (Manager)**  
  - **User (Employee)**  
- Password hashing using `password_hash()`  
- Prepared statements for secure database interaction  

---

### 2. Employee (User) Features
After login, employees can:  
- View assigned tasks  
- Update task status (Pending / In Progress / Completed)  
- Apply for leave and check leave status  
- Fill daily attendance  
- Access help desk / support system  
- View profile & logout  

---

### 3. Manager (Admin) Features
Managers can:  
- Create, assign, update, and delete tasks  
- Manage users and employee data  
- Approve / reject leave requests  
- View attendance records  
- Manage support tickets  

---

### 4. Core CRUD Modules
Implemented for all major modules:
- Employee Management  
- Task Management  
- Leave Management  
- Attendance Management  
- Help Desk System  

Each module supports full **CRUD** operations (Create, Read, Update, Delete).  

---

### 5. Database Design
- **Minimum 5 tables:** `users`, `tasks`, `leaves`, `attendance`, `helpdesk`  
- Proper foreign key relationships  
- Auditing fields: `created_at`, `updated_at`  
- SQL file available: `/database/tms_db.sql`  

---

### 6. REST-style APIs
APIs implemented for core modules:  

**Task APIs Example**  
- GET `/api/tasks.php` – Fetch tasks  
- POST `/api/tasks.php` – Create task  
- PUT `/api/tasks.php?id={id}` – Update task  
- DELETE `/api/tasks.php?id={id}` – Delete task  

> All APIs tested successfully using **Postman**.  

---

### 7. Security Implementation
- Password hashing (bcrypt)  
- Prepared statements to prevent SQL injection  
- Server-side input validation  
- Session management  
- Role-based route protection  

---

## Setup Instructions

1. Install **XAMPP**  
2. Move project folder to: `/xampp/htdocs/`  
3. Import database:
   - Open **phpMyAdmin**  
   - Create a new database  
   - Import `/database/tms_db.sql`  
4. Update database credentials in: `includes/connection.php`  
5. Start **Apache** & **MySQL**  
6. Open browser: `http://localhost/task_management_system/`  

---

## Test Credentials

### Admin (Manager)
- Email: `admin@example.com`  
- Password: `Admin@123`  

### Employee (User)
- Email: `employee@example.com`  
- Password: `User@123`  

---

## Live Demo & Video

- **Live Demo URL:** [Click to Open](https://tasksystem.liveblog365.com/)  
- **Demo Video:** [Watch Walkthrough](https://drive.google.com/file/d/1XJ5nt01UKgfxOsrvq4tWGGEkRWnCrkgQ/view?usp=sharing)  

> Live demo shows full application including login, dashboard, CRUD, tasks, leave management, attendance, and support system.  

---

## Development Note
> This project was initially developed locally and not started on GitHub from day one.  
> Later, the full project was pushed to a GitHub repository to maintain meaningful commits and version control.  
> All files, APIs, and database schema are included in the repository.  

---

## Known Limitations
- No email notifications  
- No profile image upload  
- Pagination not implemented  
- Basic UI (focus on functionality)  

---

## Usage Overview
1. **Login System** – Employees and Managers access via role-based login  
2. **Dashboard** – Displays tasks, leave, attendance  
3. **Task Management** – Create, assign, update, delete tasks (Manager)  
4. **Leave Management** – Apply and approve leaves  
5. **Attendance System** – Daily attendance marking and review  
6. **Help Desk / Support** – Employees can raise tickets, Managers can respond  
7. **REST APIs** – Fully tested using Postman  

---

## Evaluation Alignment
This project fulfills the assignment objective:
- End-to-end system design  
- Clean PHP & MySQL code  
- Authentication, CRUD, and APIs  
- Independent deployment on free hosting  
- Documented technical decisions  

> Assignment criteria include Database Design, Code Quality, Functionality, Deployment, Documentation, and Security.  

---
