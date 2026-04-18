# Activity 2 - Laravel CRUD Application (Student Management System)

A sleek, modern Laravel-based web application for managing student records. This project demonstrates core CRUD (Create, Read, Update, Delete) functionalities using the Laravel framework, complete with a custom dark-theme glassmorphism user interface.

## ✨ Features
* **Create:** Add new student records (Student ID, Name, Course, Year Level, Email).
* **Read:** View a comprehensive list of all students and view individual student details.
* **Update:** Edit and update existing student information.
* **Delete:** Remove student records securely with a custom JavaScript confirmation modal.
* **Modern UI:** Custom CSS featuring a dark glassmorphism design, semantic color-coded buttons, and a responsive layout.

## 🛠️ Prerequisites
Before you begin, ensure you have the following installed on your local machine:
* [PHP](https://www.php.net/) (v8.1 or higher recommended)
* [Composer](https://getcomposer.org/)
* A local database server (MySQL, SQLite, PostgreSQL, etc.)

## 🚀 Installation & Setup Instructions

Follow these step-by-step instructions to clone the repository and run the application locally.

**1. Clone the repository:**
```bash
git clone [https://github.com/NesteaApple/Activity-2---Laravel-CRUD-Application.git](https://github.com/NesteaApple/Activity-2---Laravel-CRUD-Application.git)
cd Activity-2---Laravel-CRUD-Application
```

**2. Install PHP dependencies:**
```bash
composer install
```

**3. Set up the environment configuration file:**
Create a copy of the example environment file.
```bash
cp .env.example .env
```

**4. Generate an application key:**
```bash
php artisan key:generate
```

**5. Configure the Database:**
Open the newly created `.env` file in your code editor and update your database credentials. For example, if you are using MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management
DB_USERNAME=root
DB_PASSWORD=
```
*(Make sure to actually create a database named `student_management` in your MySQL server before proceeding to the next step!)*

**6. Run the database migrations:**
This command will create the necessary `students` table in your database.
```bash
php artisan migrate
```

**7. Start the local development server:**
```bash
php artisan serve
```

🎉 **You're all set!** Open your web browser and visit `http://127.0.0.1:8000` to view the application.
