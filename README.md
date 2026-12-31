# MediCare — Hospital Management System

A Laravel web application for managing a hospital online:
**browse doctors and book appointments**, **manage consultations as a doctor**, and **administer doctors, patients and appointments as an admin**.

## Modules

| Module | What users can do | Entities |
|---|---|---|
| **1. Public Website** | View the hospital home page with featured doctors, search and filter the doctor directory, open doctor profiles, read About and send a message from Contact | Doctors |
| **2. Patient Panel** | Register/login, book an appointment with a doctor, date and time slot, view/edit/cancel appointments, upload medical files, update profile and password | Patients, Appointments, Medical Files |
| **3. Doctor Panel** | View today's, upcoming and completed appointments, accept/decline/complete appointments, add clinical notes and prescriptions, view their patients, update professional profile, schedule and photo | Doctors, Appointments, Patients |
| **4. Admin Panel** | View dashboard statistics, full doctor management (create, read, update, delete), search and view patients, filter appointments and approve/reject them with a reason | Doctors, Patients, Appointments |

Everything is free to run: no paid APIs, SMS or payment gateways.

## Requirements coverage

| Requirement | Where |
|---|---|
| Authentication + roles | Laravel Breeze auth, Spatie Laravel Permission roles (`admin` / `doctor` / `user`, where `user` = patient) |
| CRUD with Eloquent | Doctors (full CRUD), Appointments, Patients, Medical Files |
| Validation | Inline validation rules in controllers; errors shown on the forms |
| File uploads | Doctor photo and patient medical documents: `Storage` public disk, with download through an authenticated route |
| Search | Doctors (keyword, specialty), patients (keyword, blood group), appointments (status, doctor, date) |
| Pagination | Doctor directory and admin/doctor/patient lists |
| Custom middleware | `AdminMiddleware` (alias `admin`) protects `/admin/*`, `DoctorMiddleware` (alias `doctor`) protects `/doctor/*`, Spatie `role` middleware protects `/patient/*` |
| Authorization | Role-based panels; patients only see their own appointments and files, doctors only see appointments booked with them |
| Blade | `layouts/` (public, admin, doctor, patient), `partials/` (alerts, pagination, status badges, empty states), `components/` |
| Website + admin templates | Bootstrap-based public website and panel templates, customized for MediCare; Vite + Tailwind CSS for frontend assets |

## Requirements

- PHP 8.2+
- Composer
- MySQL (e.g. XAMPP) — SQLite can also be configured
- Node.js and npm (for building frontend assets with Vite)
- Git

## Setup

```bash
git clone https://github.com/xainabshehxadi786/hospital-management.git
cd hospital-management
composer install
cp .env.example .env
php artisan key:generate
```

On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

Create an empty MySQL database named `hospital_db`, then update `.env`:

```env
APP_NAME=MediCare
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_db
DB_USERNAME=root
DB_PASSWORD=
MAIL_MAILER=log
```

Run migrations, seed demo data, create the storage symlink, build the frontend assets, and start the server:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

> **Note:** `migrate:fresh` deletes all existing tables and data. Use plain `php artisan migrate` if you want to keep your current database.

Open http://127.0.0.1:8000 (Admin panel: http://127.0.0.1:8000/admin)

The seeders are important: they create the `admin`, `doctor` and `user` roles, demo doctors, demo patients and sample appointments.

### Demo accounts

The password for every demo account is `password`.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@medicare.test` | `password` |
| Doctor | `ayesha@medicare.test` | `password` |
| Doctor | `usman@medicare.test` | `password` |
| Doctor | `sara@medicare.test` | `password` |
| Patient | `patient1@medicare.test` | `password` |
| Patient | `patient2@medicare.test` | `password` |

These accounts are only for local demonstration. Change or remove the demo passwords before deploying the project publicly. New patients can also create their own account from the Register page.

## How to use

**Patients:** register, then (1) browse doctors on the public website, (2) open *Book Appointment* and select a doctor, date and time slot, describe your symptoms and optionally attach medical files, (3) track, edit or cancel your appointments from your panel, and (4) upload or delete personal medical documents from your profile.

**Doctors:** log in and open your panel: see today's, upcoming and completed appointments, accept or decline new bookings, complete consultations and record clinical notes and prescriptions, view the patients who booked with you, and update your profile, schedule and photo.

**Admin:** log in and open *Admin panel*: dashboard statistics for doctors, patients and appointments, full doctor management with search, specialty filter and pagination, patient list and details, and appointment approval/rejection with a rejection reason.

## Screenshots

<img src="docs/home.png" alt="Home page" width="800" />

<img src="docs/patient.png" alt="Patient dashboard" width="800" />

<img src="docs/doctor.png" alt="Doctor dashboard" width="800" />

<img src="docs/admin.png" alt="Admin dashboard" width="800" />

## Team

- Zainab Shehzadi
- Yasmeen

## Tech

Laravel 12 · PHP 8.2+ · MySQL · Blade · Bootstrap 5 · Tailwind CSS · Vite · Laravel Breeze · Spatie Laravel Permission · Git/GitHub
