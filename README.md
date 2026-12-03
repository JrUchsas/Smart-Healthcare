<p align="center">
  <h1 align="center">🏥 Smart Healthcare Management System</h1>
  <p align="center">
    <strong>A Modern, Multi-Role Hospital Platform, Practice Management & Real-Time Telehealth Portal built with Laravel 12</strong>
  </p>
  <p align="center">
    <a href="https://smart-healthcare-2f27.onrender.com/" target="_blank">
      <img src="https://img.shields.io/badge/Live%20Demo-Render-0f766e?style=flat-square&logo=render" alt="Live Demo">
    </a>
    <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php" alt="PHP Version">
    <img src="https://img.shields.io/badge/Laravel-v12.x-FF2D20?style=flat-square&logo=laravel" alt="Laravel Version">
    <img src="https://img.shields.io/badge/Bootstrap-v5.3-7952B3?style=flat-square&logo=bootstrap" alt="Bootstrap 5">
    <img src="https://img.shields.io/badge/Currency-Bangladesh%20Taka%20(%E0%A6%B3)-success?style=flat-square" alt="Currency">
    <img src="https://img.shields.io/badge/Test%20Suite-83%20Passed-brightgreen?style=flat-square&logo=pest" alt="Pest Tests">
    <img src="https://img.shields.io/badge/License-MIT-blue?style=flat-square" alt="License">
  </p>
  <p align="center">
    🌐 <strong>Live Deployment:</strong> <a href="https://smart-healthcare-2f27.onrender.com/">https://smart-healthcare-2f27.onrender.com/</a>
  </p>
</p>

---

## 📌 Project Overview

**Smart Healthcare Management System** is a complete, enterprise-grade web application tailored for medical facilities, clinic administrators, doctors, and patients. It unifies hospital administration, department hierarchies, practice shift scheduling, atomic appointment bookings, automated schedule purging & refunding, medical prescriptions with PDF generation, online billing with Bangladesh Taka (`৳`), real-time consultation chat with live active indicators & secure PDF attachment streaming, financial revenue analytics, audit trail logging, and global system settings.

---

## ✨ 17 Core Modules & Features

### 1. 🔑 Multi-Role Authentication & Clinical Landing Page
- Role-Based Access Control powered by `spatie/laravel-permission` with **Admin**, **Doctor**, and **Patient** roles.
- Dedicated patient registration entryway (`/register/patient`) and doctor registration (`/register/doctor`) preventing unauthorized role elevation.
- Interactive landing page mirroring the Patient, Doctor, and Admin portals, paired with split-screen authentication layouts and a persistent Dark/Light theme toggle.

### 2. 📊 Executive Dashboards
- **Admin Dashboard**: Real-time stats (Total Doctors, Pending Approvals, Total Patients, Clickable Total Revenue card), Recent Appointments Monitor (left grid), and Doctor Approval Queue (right grid).
- **Doctor Dashboard**: Today's scheduled visits, completed consultations count, monthly earnings in Taka (`৳`), and practice shift metrics.
- **Patient Dashboard**: Active upcoming appointments, recent prescriptions, and "Find Doctor" shortcuts.

### 3. 👨‍⚕️ Doctor Management
- Interactive **Yajra DataTables** for reviewing, approving, and assigning departments and specializations to doctor registrations.
- Doctor availability toggle and profile management (qualification, experience, consultation fee in `৳`, phone in `+880` format, address, bio).

### 4. 👤 Patient Management & Profiles
- Comprehensive patient profile management (Phone, Address, Date of Birth, Gender, Blood Group, Emergency Contacts in `+880` format).
- Active vs completed appointment history views and prescription history.

### 5. 🏥 Department & Specialization Hierarchy
- Full CRUD for medical **Departments** (e.g. Cardiology, Dermatology) and cascading **Specializations** (e.g. Pediatric Cardiology) with dynamic AJAX dropdown population.

### 6. 📅 Doctor Schedule & Slot Engine
- Practice shift configuration: select work date, shift start/end hours, and consultation fee in Taka (`৳`).
- **Automated Slot Generator (`SlotGenerationService`)**: Generates 15, 30, 45, or 60-minute time slots automatically with duplicate protection.
- Chronologically ordered schedule dates ascending (`04 Aug` → `05 Aug` → `06 Aug`).

### 7. 🧹 Outdated Schedule Auto-Purge & Refund Engine
- **Automated Schedule Purging**: Automatically deletes expired schedule blocks (`schedule_date < TODAY`) on page load or via command `php artisan schedules:purge-expired`.
- **Automatic Cancellation & Money Refunds**: Cancels uncompleted appointments on expired slots and updates payment status to `refunded`. Creates a refund ledger entry (`Payment::create(...)`) for paid bookings (`৳`).
- **Conditional Patient Notifications**: Sends a `Notification` informing paid patients of expired slots and full refund status, or unpaid patients of expired slots.

### 8. 🗓️ Atomic Appointment Booking
- Chronologically ordered time slot selection (`04 Aug` → `05 Aug` → `06 Aug`).
- Pessimistic row locking (`lockForUpdate()`) wrapped in database transactions to eliminate double-booking.
- Rescheduling workflow and automatic slot auto-release on cancellation.

### 9. 💳 Online Payment Gateway & Bangladesh Taka (`৳`)
- Integrated checkout workflow (`PaymentController`) handling credit card/gateway checkout in Bangladesh Taka (`৳`), payment status tracking, and paid invoice linking.

### 10. 🧾 Invoice Generation & PDF Receipts
- Automatic invoice number generation (`INV-YYYYMMDD-XXXX`) upon appointment payment.
- Invoice receipt view (`invoices.show`) displaying fees in Taka (`৳`) and printable receipt layouts.

### 11. 💊 Prescription Builder & PDF Download
- Comprehensive digital prescription builder:
  - **Symptoms**, **Diagnosis**, **Dynamic Medicine Table** (Name, Dosage, Duration, Instructions), **Advice**, **Flatpickr Follow-up Date** (`d M Y` format), and **Doctor Signature**.
- Instant PDF generation & streaming via `barryvdh/laravel-dompdf` for both Doctors and Patients.

### 12. 📜 Medical & Consultation History
- Patient appointment history grouped by status (`?type=booked` vs `?type=completed`).
- Doctor completed consultations history (`/doctor/completed-consultations`).
- Admin appointment history filterable by status (`Pending`, `Confirmed`, `Completed`, `Cancelled`) sorted in ascending date order.

### 13. 💬 Real-Time Chat, Live Active Indicator & Secure PDF Viewer
- Real-time messenger split interface between Patients and Doctors.
- **`ChatService`**: Image/document attachment processing with `Intervention\Image` scaling.
- **Real-Time Active Now Indicator**: Live heartbeat cache tracking displaying green `🟢 Active Now` or `Active X mins ago` badges.
- **Secure PDF Streaming**: Dedicated `/chat/messages/{message}/attachment` endpoint serving PDF attachments inline in browser without 403 permission errors.
- **Chat Notifications**: Automated notifications sent to recipient when a message or file is received with direct `[ 💬 Open Chat ]` action button.

### 14. 🔔 Notifications & System Alerts
- Top navbar **Bell Notification 🔔 Icon** with a red unread badge counter for Doctors and Patients.
- Dedicated Notification hub (`/notifications`) displaying slot expiration, money refunds, and chat message alerts with bulk clear actions.

### 15. 📈 Reports & Financial Analytics
- **Admin Revenue & Financial Reports (`/admin/reports/revenue`)**:
  - Stat cards: Total Gross Revenue (`৳`), Selected Month Revenue (`৳`), Today's Revenue (`৳`), Paid Invoices Count.
  - Department revenue breakdown table (doctors count, paid consultations count, monthly & all-time revenue).
  - Detailed paid invoices & payment ledgers with month and department filters.

### 16. 🛡️ System Audit Trail & Activity Logs
- Audit logging system (`activity_logs` table & `ActivityLog::log()` helper) tracking system actions.
- Displays sequential row numbering (`#1`, `#2`, `#3`), User & Role pills, System Module badges, event action pills, detailed descriptions, and relative time diffs.
- Bulk deletion ("Delete Selected Logs") and "Clear All Logs" actions with safety confirmations.

### 17. ⚙️ Global System Settings
- Configurable clinic parameters (`/admin/settings`):
  - **Clinic Identity**: Hospital Name, Tagline, Contact Email, Phone (`+880`), Emergency Hotline (`+880`), Address.
  - **Financial Rules**: Currency Symbol (`৳`), Tax Percentage (`%`), Default Consultation Fee (`৳`), Payment Mode (`Sandbox` vs `Live`).
  - **Scheduling Rules**: Cancellation Window (Hours), Default Slot Duration (Minutes), Max Advance Days, Auto-Confirm Paid Appointments.
  - **Feature Toggles**: Email Notifications, SMS Alerts, Patient Chat Access, Legal Prescription Notice text.

---

## 🛠️ Technology Stack

- **Backend Framework:** [Laravel 12](https://laravel.com/) (PHP 8.2+)
- **Role-Based Access Control (RBAC):** [Spatie Laravel-Permission](https://spatie.be/docs/laravel-permission/v6/introduction)
- **Frontend & Styling:** Bootstrap 5.3, Tailwind CSS, Alpine.js, Bootstrap Icons, `Instrument Sans` & `JetBrains Mono`, Daylight Clinical theme ([`public/css/clinical.css`](public/css/clinical.css)), Flatpickr Datepicker
- **Email Delivery:** [Resend PHP](https://resend.com/) (`resend/resend-php`) with configurable `MAIL_MAILER` (`log` locally, `resend` on Render)
- **DataTables Engine:** Yajra DataTables (`yajra/laravel-datatables-oracle`)
- **PDF Generation:** Barryvdh Laravel DomPDF (`barryvdh/laravel-dompdf`)
- **Image Processing:** Intervention Image (`intervention/image-laravel`)
- **Alerts & Dialogs:** SweetAlert2
- **Testing Framework:** [Pest PHP 3](https://pestphp.com/)
- **Database Engine:** MySQL 8.0+ / PostgreSQL (Render Postgres & NeonDB supported) / SQLite

---

## 🔑 Pre-Seeded Default Credentials

Executing the database seeder (`php artisan migrate:fresh --seed`) populates the system with initial roles and ready-to-use accounts:

| User Role | Email Address | Password | Access Rights |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@smarthealthcare.com` | `admin12345` | System Analytics, Doctor Approvals, Revenue Reports, Activity Logs, Settings |
| **Doctor** | `doctor@smarthealthcare.com` | `doctor12345` | Practice Shifts, Slot Generator, Consultations, Prescription Builder, Telehealth Chat |
| **Patient** | Register at `/register/patient` | Custom | Find Doctor, Atomic Appointment Booking, Payments (`৳`), Prescriptions, Real-Time Chat |

---

## 🚀 Quick Start & Installation

### Prerequisites
- PHP `>= 8.2`
- Composer `>= 2.x`
- Node.js `>= 18.x` & NPM
- MySQL Database Engine

### Setup Instructions

1. **Clone the Repository:**
   ```bash
   git clone https://github.com/JrUchsas/Smart-Healthcare.git
   cd Smart-Healthcare
   ```

2. **Install PHP Dependencies:**
   ```bash
   composer install
   ```

3. **Install JavaScript Dependencies:**
   ```bash
   npm install
   ```

4. **Configure Environment File:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure Database Settings:**
   Open `.env` and set your MySQL database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=smart_healthcare
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Create Storage Symlink:**
   ```bash
   php artisan storage:link
   ```

7. **Run Database Migrations & Seeders:**
   ```bash
   php artisan migrate:fresh --seed
   ```

8. **Compile Assets & Start Development Server:**
   ```bash
   npm run build
   php artisan serve
   ```

   Visit the application at: **`http://127.0.0.1:8000`**

---

## ☁️ Deploying to Render (Docker + PostgreSQL / NeonDB)

**Live Deployment:** [https://smart-healthcare-2f27.onrender.com/](https://smart-healthcare-2f27.onrender.com/)

This repository is pre-configured for Render using [`render.yaml`](render.yaml), [`Dockerfile`](Dockerfile), [`conf/nginx/nginx-site.conf`](conf/nginx/nginx-site.conf), [`conf/entrypoint.sh`](conf/entrypoint.sh), and [`scripts/00-laravel-deploy.sh`](scripts/00-laravel-deploy.sh).

### Option A: Deploy with Render Blueprint (Recommended)
1. Push your latest commits to GitHub (`main` branch).
2. Open [Render Blueprints](https://dashboard.render.com/blueprints) (or **Blueprints** in the Render sidebar → **New Blueprint Instance**).
3. Connect **`JrUchsas/Smart-Healthcare`** (`main` branch) and click **Deploy Blueprint**.
4. Render provisions `smart-healthcare-web` (Docker) and `smart-healthcare-db` (PostgreSQL), compiles Vite & Composer assets, runs migrations, seeds initial roles/accounts once, and verifies health via `/up`.
5. Log in using the default seeded credentials above and **change both passwords immediately**.

### Option B: Manual Setup (Without Blueprint)
1. Create a **PostgreSQL** instance on Render (or an external Postgres DB like **NeonDB**) and copy its connection string.
2. Generate an application key locally:
   ```bash
   php artisan key:generate --show
   ```
3. Create a **Web Service** on Render connected to this repo with **Runtime: Docker** and **Health Check Path: `/up`**.
4. Add the environment variables from [`render.yaml`](render.yaml) (`PORT=10000`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `DB_CONNECTION=pgsql`, `DATABASE_URL`, `DB_URL`, `DB_SSLMODE`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`, `LOG_CHANNEL=stderr`, `MAIL_MAILER=resend`, `RESEND_API_KEY`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`, `SEED_ON_DEPLOY=true`).

### Using NeonDB (External Serverless PostgreSQL)
Render's free PostgreSQL expires after its free trial period, so you can use **NeonDB** instead:
1. Create a free database on [Neon](https://neon.tech/) and copy the **Direct** connection string (`postgresql://...?sslmode=require`).
2. In [`render.yaml`](render.yaml), replace `fromDatabase` on `DATABASE_URL` and `DB_URL` with `sync: false`, set `DB_SSLMODE` to `require`, and remove the `databases:` block at the bottom (or set `DATABASE_URL`, `DB_URL`, and `DB_SSLMODE=require` directly in the Render service's **Environment** tab).

> **Render Free-Tier Notes:** Free web services sleep after 15 minutes of inactivity, and local container storage (`storage/app/public`) is ephemeral across redeploys unless backed by a Render Persistent Disk or S3-compatible object storage.

---

## 🧪 Testing & Verification

The application maintains 100% passing Pest feature test coverage for core business logic, atomic row-locking transactions, schedule auto-purging & refunds, prescriptions, chat room workflows, notifications, revenue analytics, and activity logs deletion.

Run the test suite using Artisan:
```bash
php artisan test --compact
```
*(All 83 Pest tests passing cleanly with 223 assertions)*

---

## 📜 License

This project is open-sourced software licensed under the [MIT license](LICENSE).
