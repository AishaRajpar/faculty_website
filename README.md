# Faculty Management Website

A full-featured **Faculty Management Website** developed using **PHP, MySQL, HTML, CSS, Bootstrap, and JavaScript**. The system provides separate dashboards for **Admin**, **Teachers**, and **Students**, along with a responsive public website for visitors.

---

## Features

### Public Website
- Home page with department and program information
- Faculty/Teacher directory with search functionality
- News and Announcements
- Events and Academic Calendar
- Class Timetable
- Contact Form
- Facilities Page

### Authentication
- User Registration and Login
- Role-based access (Admin, Teacher, Student)
- Email Verification
- Forgot Password / Reset Password
- Remember Me functionality

### Admin Panel
- Dashboard with statistics
- Manage Teachers
- Manage Students
- Manage Academic Programs
- Manage News and Announcements
- Manage Events
- Manage Timetables
- Attendance Management
- Assignment Management
- Result/Marks Management
- Contact Message Inbox
- Search and Filter functionality

### Teacher Panel
- Manage Personal Profile
- Upload Profile Picture
- Manage Skills, Education, Projects, Awards, and Publications
- Mark Student Attendance
- Upload Assignments
- Enter Student Results
- View Personal Timetable

### Student Dashboard
- View Personal Profile
- Upload Profile Picture
- View Attendance Percentage
- View Assignments
- View Results
- View Timetable

### User Interface
- Fully Responsive Design
- Mobile, Tablet, and Desktop Support
- Bootstrap 5 UI
- Custom Typography
- Notification System for News and Events

---

## Technologies Used

### Frontend
- HTML5
- CSS3
- Bootstrap 5
- JavaScript

### Backend
- PHP (mysqli)

### Database
- MySQL / MariaDB

### Development Environment
- XAMPP (Apache, PHP, MySQL)

---

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/AishaRajpar/faculty_website.git
```

Or download the ZIP file and extract it into:

```
C:\xampp\htdocs\
```

---

### 2. Start XAMPP

Start:

- Apache
- MySQL

---

### 3. Create Database

Open:

```
http://localhost/phpmyadmin
```

Create a database named:

```
faculty_db
```

---

### 4. Import Database

Import the following file into **faculty_db**:

```
faculty_db.sql
```


### 5. Configure Database Connection

Open:

```
db.php
```

Update the credentials if necessary:

```php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "faculty_db";
```

---

### 6. Run the Project

Open your browser and visit:

```
http://localhost/faculty_website/index1.php
```

---

## Default User Roles

| Role | Permissions |
|------|-------------|
| Admin | Full system access |
| Teacher | Manage profile, attendance, assignments, results |
| Student | View profile, attendance, assignments, results |

---

## Project Structure

```
faculty_website/
│
├── admin/
├── assets/
│   ├── css/
│   ├── student/
│   └── uploads/
│
├── database/
│   ├── faculty_db.sql
│  
│
├── header.php
├── footer.php
├── index1.php
├── login.php
├── register.php
├── forgot_password.php
├── verify.php
├── teachers.php
├── news.php
├── events.php
├── timetable.php
├── contact.php
├── facilities.php
├── db.php
└── README.md
```

---

## Future Improvements

- Online Assignment Submission
- Student Performance Analytics
- Email Notifications
- PDF Report Generation
- REST API Integration

---

## Author

**Aisha Rajpar**

- GitHub: https://github.com/AishaRajpar

---
