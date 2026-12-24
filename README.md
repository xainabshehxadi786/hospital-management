MediCare — Hospital Management System
MediCare is a full-fledged hospital management web application built with Laravel 12. It provides a public hospital website and three role-based panels for administrators, doctors, and patients.
Patients can register, browse doctors, book appointments, upload medical documents, and track appointment status. Doctors can manage their appointments, view their patients, and record clinical notes and prescriptions. Administrators can manage doctors, view patients, and approve or reject appointments.
Group Members
Zainab shehzadi
Yasmeen
Features
Public Website
Hospital home page with featured doctors
Doctor directory with search, specialty filter, and pagination
Individual doctor profile pages
About and contact pages
Patient Panel
Registration, login, and logout
Book an appointment with a selected doctor, date, and time slot
Doctor availability and already-booked slot checks
View appointment history and appointment details
Cancel pending or approved upcoming appointments
Attach medical files to an appointment
Update personal profile and change password
Upload, download, and delete personal medical documents
Doctor Panel
Dashboard with today's, upcoming, and completed appointments
View and search appointments
Accept, decline, and complete appointments
Add clinical notes and prescriptions
View patients who have booked appointments with the doctor
Update professional profile, schedule, photo, and password
Admin Panel
Dashboard with doctor, patient, and appointment statistics
Full doctor management: create, read, update, and delete
Doctor search, specialty filter, and pagination
Patient list, search, blood-group filter, and patient details
Appointment list with status, doctor, and date filters
Approve or reject appointments with a rejection reason
Technologies Used
PHP 8.2+
Laravel 12
Laravel Breeze for authentication
Spatie Laravel Permission for role-based access control
Eloquent ORM
Blade templates with reusable layouts and partials
Bootstrap-based website and admin panel templates, customized for MediCare
SQLite by default; MySQL can also be configured
Vite and Tailwind CSS for frontend assets
Requirements
Before installing the project, make sure you have:
PHP 8.2 or newer
Composer
Node.js and npm
SQLite, or MySQL if you prefer to use it
Installation
Clone the repository:
git clone https://github.com/xainabshehxadi786/hospital-management.git
cd hospital-management
Install PHP dependencies:
composer install
Create the environment file:
cp .env.example .env
On Windows Command Prompt, use:
copy .env.example .env
Generate the application key:
php artisan key:generate
The default .env.example uses SQLite. Create the SQLite database file:
touch database/database.sqlite
On Windows, create an empty file named database.sqlite inside the database folder.
Run the migrations and seeders:
php artisan migrate --seed
The seeders are important because they create the admin, doctor, and user roles, demo doctors, demo patients, and sample appointments.
Create the public storage link so uploaded doctor photos can be displayed:
php artisan storage:link
Install frontend dependencies and build the assets:
npm install
npm run build
Start the development server:
php artisan serve
Open the application in your browser:
http://127.0.0.1:8000
Demo Accounts
After running php artisan migrate --seed, the following demo accounts are available. The password for every demo account is:
password
Role
Email
Admin
admin@medicare.test
Doctor
ayesha@medicare.test
Doctor
usman@medicare.test
Doctor
sara@medicare.test
Patient
patient1@medicare.test
Patient
patient2@medicare.test
These accounts are only for local demonstration. Change or remove the demo passwords before deploying the project publicly.
New patients can also create their own account from the Register page.
How to Use
Open the home page and browse the available doctors.
Register as a patient or log in with a demo patient account.
Open Book Appointment, select a doctor, date, and time slot, describe the symptoms, and optionally attach medical files.
Log in as the doctor or admin to approve or reject the appointment.
Log in as the doctor to complete the consultation and add clinical notes or a prescription.
Log in as the admin to add, edit, search, or delete doctors and to view patients and appointments.
Project Structure
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/       Admin dashboard, doctors, patients, appointments
│   │   ├── Doctor/      Doctor dashboard, appointments, patients, profile
│   │   ├── Patient/     Patient dashboard, appointments, profile
│   │   └── Auth/        Laravel Breeze authentication controllers
│   └── Middleware/      Custom admin and doctor middleware
└── Models/              User, Doctor, Patient, Appointment, MedicalFile

database/
├── migrations/          Database table definitions
└── seeders/             Roles and demo data

resources/views/
├── admin/               Admin panel views
├── doctor/              Doctor panel views
├── patient/             Patient panel views
├── pages/               Public website pages
├── layouts/             Public, admin, doctor, and patient layouts
└── partials/            Reusable Blade partials

routes/
├── web.php              Public and role-based application routes
└── auth.php             Authentication routes
Academic Requirements Covered
User registration, login, and logout using Laravel authentication
Role-based access control for admin, doctor, and patient/user
CRUD operations using Eloquent ORM, including full doctor management and appointment management
Server-side validation with validation errors displayed in Blade forms
Secure file uploads for doctor photos/documents and patient medical files
Search functionality for doctors, patients, and appointments
Pagination on doctor, patient, and appointment lists
Custom admin and doctor middleware
Blade layouts, partials, and reusable components
Customized website and admin panel templates
Git version control with feature branches and pull requests
Running Tests
Run the automated tests with:
php artisan test
Notes
Patient medical files are stored on the private local disk and can only be downloaded by an authorized admin, the owning patient, or the relevant doctor.
Doctor photos are stored on the public disk and require php artisan storage:link.
If you change the database settings in .env, run php artisan config:clear and then run the migrations again.
License
This project was developed for academic purposes.
