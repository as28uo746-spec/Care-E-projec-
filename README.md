# CARE - Medical Appointment Booking Website (PHP + MySQL)

A complete PHP frontend + backend website for CARE Group based on the eProject documentation.
Theme: Light Blue & White.

## Features
- **Public**: Home, About, Diseases & Cures info, Medical News, Search Doctors by City/Specialist
- **Patient**: Register, Login, Search & Book Appointment, View My Appointments
- **Doctor**: Login, View/Edit Profile, Manage Availability, View Appointments
- **Admin**: Manage Cities, Doctors, Patients, Users, News/Info

## Setup (XAMPP / WAMP / LAMP)

1. Copy the `care-php` folder into your web root:
   - **XAMPP**: `C:\xampp\htdocs\care-php`
   - **WAMP**:  `C:\wamp64\www\care-php`
   - **LAMP**:  `/var/www/html/care-php`

2. Start **Apache** and **MySQL** from XAMPP/WAMP control panel.

3. Open **phpMyAdmin** → http://localhost/phpmyadmin
   - Create a database named **`care_db`**
   - Click on `care_db` → Import → choose `database/schema.sql` → Go

4. (Optional) Edit DB credentials in `includes/db.php` if your MySQL user is not `root` with empty password.

5. Open the site:
   - http://localhost/care-php/

## Default Logins (after importing schema.sql)

| Role     | Username        | Password   |
|----------|-----------------|------------|
| Admin    | admin           | admin123   |
| Doctor   | dr.sharma       | doctor123  |
| Patient  | patient1        | patient123 |

## Folder Structure
```
care-php/
├── assets/           Logo, CSS, images
├── includes/         db.php, header.php, footer.php, auth.php
├── database/         schema.sql  (run this once)
├── admin/            Admin panel pages
├── doctor/           Doctor panel pages
├── patient/          Patient panel pages
├── index.php         Home page
├── about.php
├── doctors.php       Search doctors
├── book.php          Book appointment
├── news.php          Medical news / info
├── login.php
├── register.php
└── logout.php
```
