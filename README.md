# Online Examination System

A web-based Online Examination System developed using **CodeIgniter 4, PHP, MySQL, HTML, CSS, and JavaScript**.

This system provides a platform for conducting online examinations and managing students, teachers, subjects, and examination activities.

## Project Overview

The Online Examination System is designed to simplify the examination process. It provides separate functionalities for administrators, teachers, and students.

## Key Features

### Admin Module
- Admin login
- Admin dashboard
- Student management
- Teacher management
- Subject management
- Course and examination management
- View student and examination details

### Teacher Module
- Teacher login
- Manage examination-related activities
- Manage questions and examination details

### Student Module
- Student registration and login
- Student dashboard
- View available examinations
- Attempt online examinations
- View examination results

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend Development |
| CodeIgniter 4 | PHP Framework |
| MySQL | Database |
| HTML | Web Page Structure |
| CSS | Styling |
| JavaScript | Frontend Functionality |
| Bootstrap | Responsive UI |

## System Requirements

- PHP 8.1 or higher
- MySQL
- Apache Server
- XAMPP
- Composer
- PHP Extensions: `intl`, `mbstring`

## Installation and Setup

Follow these steps to run the project locally.

### 1. Clone the Repository

```bash
git clone https://github.com/Afrinshaikh17/Online-Examination-System-.git
```

### 2. Move Project Folder

Move the project folder into:

```text
C:\xampp\htdocs\
```

### 3. Start XAMPP

Start the following services:
- Apache
- MySQL

### 4. Install Dependencies

Open the project folder in the terminal and run:

```bash
composer install
```

### 5. Configure Environment

Copy the `env` file and rename the copy to `.env`.

Update the database configuration in `.env` according to your local MySQL settings.

### 6. Create Database

- Open phpMyAdmin.
- Create a new MySQL database.
- Import the provided SQL database file.
- Update the database name and credentials in `.env`.

### 7. Run the Project

From the project directory, execute:

```bash
php spark serve
```

Open your browser and visit:

```text
http://localhost:8080
```

## Project Structure

```text
Online-Examination-System/
│
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Views/
│   └── Config/
│
├── public/
├── system/
├── tests/
├── writable/
│
├── composer.json
├── spark
├── README.md
└── .gitignore
```

## Database

The project uses MySQL to store application data, including student, teacher, subject, and examination information.

## Author

**Afrin Shaikh**

MCA Student | Aspiring IT Professional

GitHub: [Afrinshaikh17](https://github.com/Afrinshaikh17)

---

*This project was developed as part of academic learning to gain practical experience in PHP, CodeIgniter, MySQL, and web application development.*
## Project Screenshots

### Admin Dashboard Page
![Admin Dashboard](screenshots/admin.png)

### Home page
![Home page](screenshots/home.png)

### Student Dashboard
![Student Dashboard](screenshots/student.png)