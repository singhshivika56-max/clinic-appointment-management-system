# Clinic Appointment Management System

A web-based Clinic Appointment Management System developed using **PHP, MySQL, HTML, and CSS**. The project helps manage patients, doctors, and medical appointments through a simple web interface backed by a relational database.

## Project Overview

The Clinic Appointment Management System is designed to simplify basic clinic operations by organizing patient records, doctor information, and appointment schedules in one centralized database.

It demonstrates database design, relational database management, CRUD operations, SQL queries, and PHP-MySQL connectivity.

## Features

- **Dashboard:** Displays an overview of patients, doctors, and appointments.
- **Patient Management:** Add, view, update, delete, and search patient records.
- **Doctor Management:** Manage doctor details and specializations.
- **Appointment Management:** Schedule, view, update, and delete appointments.
- **Appointment Search:** Filter appointments using patient, doctor, date, and status.
- **Database Relationships:** Uses primary keys and foreign keys to maintain relational integrity.
- **Appointment Validation:** Prevents duplicate bookings for the same doctor, date, and time slot.

## Tech Stack

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Relational database |
| HTML | Page structure |
| CSS | Styling |
| PDO | PHP-MySQL database connectivity |
| XAMPP | Local development environment |
| phpMyAdmin | Database administration |
| Visual Studio Code | Code editor |

## Database Design

**Database Name:** `clinic_db`

The database consists of three main tables:

1. **Patients** – Stores patient information such as name, date of birth, gender, contact details, and address.
2. **Doctors** – Stores doctor information, specialization, contact details, and consultation fees.
3. **Appointments** – Stores appointment dates, times, reasons, statuses, and references to patients and doctors.

### Entity Relationships

- One patient can have multiple appointments.
- One doctor can have multiple appointments.
- Patients and doctors have a many-to-many relationship through the Appointments table.

## Project Structure

```text
clinic_app/
│
├── config.php
├── config.example.php
├── index.php
├── patients.php
├── doctors.php
├── appointments.php
├── search_appointments.php
│
└── includes/
    ├── header.php
    └── footer.php
```

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/singhshivika56-max/clinic-appointment-management-system.git
```

### 2. Move the Project

Place the project folder inside your XAMPP `htdocs` directory.

```text
C:\xampp\htdocs\clinic_app
```

### 3. Create the Database

- Start Apache in XAMPP.
- Open phpMyAdmin at `http://localhost/phpmyadmin`.
- Create a database named `clinic_db`.
- Create the Patients, Doctors, and Appointments tables using the project database schema.

### 4. Configure Database Connection

- Copy `config.example.php`.
- Rename the copy to `config.php`.
- Update the MySQL username, password, and database details according to your local setup.

**Note:** The actual `config.php` file is excluded from GitHub to protect database credentials.

### 5. Run the Application

Open the following URL in your browser:

```text
http://localhost/clinic_app/
```

## Learning Outcomes

- Designing relational databases.
- Implementing primary and foreign key constraints.
- Performing CRUD operations.
- Writing SQL queries using JOINs and aggregate functions.
- Connecting PHP applications with MySQL using PDO.
- Building a basic database-driven web application.

## Future Enhancements

- User authentication and role-based access.
- Appointment reminders and notifications.
- Doctor availability management.
- Improved dashboard analytics.
- Online appointment booking.

## Author

**Shivika Singh**

BSc in Artificial Intelligence and Machine Learning  
Tata Institute of Social Sciences – School of Skill Education

---

*Academic project developed as part of the Database Management Systems and Data Warehousing coursework.*