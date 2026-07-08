<h1 align="center">🏫 School Management System</h1>
<h3 align="center">PTA Fee & Student Management Platform</h3>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Vite-Frontend-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite" />
  <img src="https://img.shields.io/badge/Status-Active_Development-22C55E?style=for-the-badge" alt="Status" />
</p>

<p align="center">
  A full-featured web-based School Management System built for <strong>Kibalamag Elementary School</strong>.
  Currently live with a complete PTA Fee Management module, with more modules actively being developed.
</p>

---

## 📋 Table of Contents

- [About the Project](#-about-the-project)
- [✅ Currently Built — PTA Fee Management](#-currently-built--pta-fee-management)
- [🗺️ System Roadmap — Future Modules](#️-system-roadmap--future-modules)
- [🛠️ Tech Stack](#️-tech-stack)
- [⚙️ Installation & Setup](#️-installation--setup)
- [📸 Screenshots](#-screenshots)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)

---

## 🎯 About the Project

This project is a **School Management Information System** designed to digitize and streamline administrative operations for elementary schools. The goal is to eliminate paper-based record keeping by centralizing student data, fees, payments, grades, attendance, and more into a single, easy-to-use web platform.

> Built with **Laravel 13**, **MySQL**, and a clean Blade + Vite frontend, this system is designed to be fast, reliable, and expandable — module by module.

---

## ✅ Currently Built — PTA Fee Management

The **PTA Fee Management System** is the first fully implemented module. It handles all aspects of student fee collection and financial tracking for the school.

### 🔑 Core Features

| Feature | Description |
|---|---|
| **Student Management** | Register and manage student profiles with grade level, section, and school year |
| **PTA Fee Configuration** | Create and manage different fee types per school year |
| **Payment Tracking** | Record full and partial payments with real-time balance computation |
| **Sibling Discounts** | Automatic sibling grouping for discounted fee calculations |
| **School Year Management** | Organize students and fees per academic year |
| **Section Management** | Assign students to class sections per grade level |
| **Grade Promotion** | Promote students to the next grade at year-end (Kinder → Grade 6) |
| **Payment Reports** | Generate per-section, per-grade, and school-wide payment summaries |
| **PDF Export** | Print official payment reports and student receipts via DomPDF |
| **Excel Import** | Bulk-import students from Excel spreadsheets via Maatwebsite |
| **Audit Logs** | Track all critical actions (payments, edits, deletions) for accountability |
| **Role-Based Auth** | Secure login system using Laravel Breeze authentication |
| **Dashboard** | At-a-glance overview of collection rates, outstanding balances, and statistics |

### 📁 Current Module Structure

```
app/
├── Models/
│   ├── Student.php          # Student profile, payment helpers, grade map
│   ├── Payment.php          # Fee payment records
│   ├── PtaFee.php           # Fee definitions per school year
│   ├── Section.php          # Class sections
│   ├── SchoolYear.php       # Academic year management
│   ├── AuditLog.php         # Change tracking
│   └── User.php             # Authenticated users
├── Http/Controllers/
│   ├── DashboardController.php
│   ├── StudentsController.php
│   ├── PaymentsController.php
│   ├── PtaFeesController.php
│   ├── SchoolYearsController.php
│   ├── SectionsController.php
│   ├── ReportsController.php
│   ├── ReportsPdfController.php
│   ├── PrintController.php
│   ├── StudentsImportController.php
│   └── AuditLogsController.php
├── Exports/                 # Excel export classes
├── Imports/                 # Excel import classes
└── Services/                # Business logic services
```

---

## 🗺️ System Roadmap — Future Modules

The following modules are **planned and will be built progressively**. Each module is designed to integrate seamlessly with the existing system.

### 🎓 Module 2 — Student Enrollment System
> *Planned*

- Register new students at the start of each school year
- Track complete student profiles, guardian information, and required documents
- Generate official enrollment forms and class lists
- Manage grade level promotions with a streamlined workflow

---

### 📝 Module 3 — Grading & Report Card System
> *Planned*

- Encode and manage student grades per quarter per subject
- Automatically generate and print official report cards
- Track class rankings and identify honor roll students
- Monitor academic performance across subjects and grade levels

---

### 📅 Module 4 — Attendance Monitoring System
> *Planned*

- Record daily student attendance (Present / Absent / Late) per class
- Generate per-class and per-student attendance reports
- Send absence notices and alerts to parents/guardians
- Flag and track habitual absenteeism with automated monitoring

---

### 📖 Module 5 — Library Management System
> *Planned*

- Catalog books and learning materials with full metadata
- Track book borrowing and return transactions
- Manage overdue notices and compute fines
- Generate library inventory and usage reports

---

### 👩🏫 Module 6 — Faculty & Staff Record System
> *Planned*

- Maintain complete teacher profiles and credentials (licenses, TIN, etc.)
- Track teacher assignments per grade level and section
- Manage leave requests and leave balances
- Store and manage Daily Time Records (DTR)

---

### 💊 Module 7 — School Clinic / Health Record System
> *Planned*

- Log and maintain individual student medical records
- Track vaccination history and medical clearances
- Record clinic visits, diagnoses, and treatments
- Generate health summary and medical incident reports

---

### 🏆 Module 8 — Awards & Recognition System
> *Planned*

- Manage academic, sports, and extracurricular awards per school year
- Automatically generate personalized certificates
- Track and display student achievements across multiple school years

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| **Backend Framework** | [Laravel 13](https://laravel.com/) (PHP 8.3) |
| **Database** | MySQL |
| **Authentication** | Laravel Breeze |
| **Frontend Build** | Vite |
| **PDF Generation** | [barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf) |
| **Excel Import/Export** | [Maatwebsite/Laravel-Excel](https://laravel-excel.com/) |
| **ORM** | Eloquent ORM with Soft Deletes |
| **Testing** | Pest PHP |

---

## ⚙️ Installation & Setup

### Prerequisites

- PHP **8.3+**
- Composer
- Node.js & npm
- MySQL

### Quick Setup

```bash
# 1. Clone the repository
git clone https://github.com/your-username/pta_fee_system.git
cd pta_fee_system

# 2. Run the automated setup script
composer run setup
```

> The `composer run setup` command will automatically:
> - Install PHP dependencies (`composer install`)
> - Copy `.env.example` to `.env` and generate an app key
> - Run all database migrations
> - Install and build frontend assets

### Manual Setup

```bash
# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure your database in .env, then run migrations
php artisan migrate

# Install and build frontend assets
npm install
npm run build
```

### Environment Configuration

Open `.env` and set:

```env
APP_NAME="PTA Fee System"
SCHOOL_NAME="Your School Name Here"

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pta_fee_system
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Running the Development Server

```bash
# Runs Laravel server + queue worker + Vite simultaneously
composer run dev
```

Then visit: **http://localhost:8000**

---

## 📸 Screenshots

> *Screenshots will be added as the project progresses.*

---

## 🤝 Contributing

This is a personal/school project, but suggestions and feedback are welcome! Feel free to open an issue or submit a pull request.

---

## 📄 License

This project is open-source and available under the [MIT License](https://opensource.org/licenses/MIT).

---

<p align="center">
  Built with ❤️ for <strong>Kibalamag Elementary School</strong> · Powered by <strong>Laravel</strong>
</p>
