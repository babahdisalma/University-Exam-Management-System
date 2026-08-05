# University Exam Management System

A web-based **University Exam Management System** using **CodeIgniter 4, PHP, and MySQL**.

The application provides a centralized platform for managing students, professors, modules, grades, and exam-related activities.

## 🚀 Features

The system includes three main user roles:

### 👨‍💼 Administrator

* Manage user accounts
* Manage students and professors
* Manage modules
* Manage application data
* Access the administration dashboard

### 👨‍🏫 Professor

* Access the professor dashboard
* View assigned modules/students
* Enter and manage student grades
* Manage exam-related information

### 👨‍🎓 Student

* Access a personal dashboard
* View grades and academic results
* Consult registered modules
* Submit/view exam-related claims or complaints

## 🛠️ Technologies

* **PHP**
* **CodeIgniter 4**
* **MySQL**
* **HTML5**
* **CSS3**
* **JavaScript**
* **Bootstrap**

## 📂 Project Structure

```text
app/
├── Controllers/
│   ├── AuthentifController.php
│   ├── AdminLogin_Controller.php
│   ├── Admin_DashboardController.php
│   ├── Admin_CRUD_controller.php
│   ├── DashboardAdmin.php
│   ├── ProfDashboard_Controller.php
│   ├── StudentDashboard_Controller.php
│   ├── StudentController.php
│   ├── ModuleController.php
│   └── BaseController.php
│
├── Models/
│   ├── AccountModel.php
│   ├── AdminModel.php
│   ├── AdminCRUDModel.php
│   ├── ProfModel.php
│   ├── StudentModel.php
│   ├── UserModel.php
│   └── NoteModel.php
│
└── Views/
    ├── admin/
    ├── professor/
    ├── student/
    ├── login/
    └── ...
```

## 🗄️ Database

The project uses **MySQL** as its relational database.

The database structure and required SQL queries are available in:

```text
app/DB.sql
```

## 📄 License

This project was developed for educational purposes.

