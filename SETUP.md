# TendeRushQ HQMS – Laravel 13 Setup Instructions

## Requirements
- PHP 8.3+
- Composer
- Node.js 18+ and npm
- MySQL 8+ (recommended) or MariaDB 10.6+

---

## Step 1 – Extract and Enter the Project

```
cd TendeRushQ_Laravel
```

---

## Step 2 – Install PHP Dependencies

```
composer install
```

---

## Step 3 – Install Node Dependencies and Build Assets

```
npm install
npm run build
```

---

## Step 4 – Environment Setup

```
cp .env.example .env
php artisan key:generate
```

---

## Step 5 – Configure Database

Open `.env` and set your database credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tenderushq
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database in MySQL first:

```sql
CREATE DATABASE tenderushq CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## Step 6 – Run Migrations and Seed

```
php artisan migrate:fresh --seed
```

This creates all tables and inserts:
- 6 departments (ER, OPD, Pedia, Cardio, Ortho, Neuro)
- 4 statuses (Waiting, In Progress, Served, Cancelled)
- Default admin account
- Queue counters per department
- QR tokens per department

---

## Step 7 – Start the Development Server

```
php artisan serve
```

Visit: http://127.0.0.1:8000

---

## Default Login Credentials

| Role  | Email                    | Password |
|-------|--------------------------|----------|
| Admin | admin@tenderushq.com     | password |

---

## What Was Ported from PHP Source (v3)

| Feature                        | Laravel Location                          |
|--------------------------------|-------------------------------------------|
| Login with role redirect       | AuthenticatedSessionController            |
| Admin dashboard + dept queues  | DashboardController / dashboard.blade.php |
| Daily reset → archive          | DashboardController@resetAll              |
| Staff queue (Next/Skip/QR)     | StaffQueueController / staff/queue.blade  |
| Patient register (gender field)| PatientController / patients/create       |
| General Report (print/PDF)     | ReportController / report/index.blade     |
| Archive viewer                 | ArchiveController / archive/index.blade   |
| QR Codes (admin view)          | QrCodeController / qr-codes/index.blade   |
| QR Self-registration (public)  | QrCodeController / qr-codes/register      |
| Manage Staff (with dept)       | StaffController / staff views             |
| Login padding fix              | public/css/style.css                      |
| Dark/light theme               | style.css (cookie-based via JS)           |

---

## Notes

- Staff accounts need a department assigned (set in Manage Staff → Edit).
  Staff without a department will be redirected with an error.
- The QR self-registration route (`/register-queue/{token}`) is public — no login needed.
- Reports pull from the `archive_patients` table (populated after Daily Reset).
  Today's live data is shown separately in the report.
- To reset and re-seed during development: `php artisan migrate:fresh --seed`
