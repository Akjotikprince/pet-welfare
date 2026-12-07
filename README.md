# PetWelfare — Community Pet Care & Welfare Management System

> **Live Demo Link:** `[Pending Deployment — Paste your live URL here after hosting]`
>
> **Student:** Md Mehedi Hasan  
> **Student ID:** `0932310005101001`  
> **Framework:** Laravel 12 (MVC Architecture) with MySQL

---

## 1. Project Overview

**PetWelfare** is a full-stack web application designed to help local communities protect, rescue, and care for pets. It brings together pet owners, volunteer rescuers, veterinarians, and platform administrators in one centralized portal.

### Key Features by Role

#### Public & Registered User Features (`user`, `volunteer`, `vet`)
- **Authentication & Role Selection:** Secure registration, login, and logout (`user`, `volunteer`, `vet` roles) with hashed passwords and CSRF-protected forms.
- **Lost Pet Reports:** Submit missing pet flyers with photo uploads, filter by species/location/keyword, view dedicated detail pages, and contact the owner directly.
- **Found / Spotted Pet Reports:** Report sightings of stray or lost animals with photo uploads and location filters so owners can coordinate recovery.
- **Adoption Center:** Browse available rescue pets, list pets for adoption, view full profiles, and submit adoption requests (automatically updating status from `available` to `adopted`).
- **Veterinarian Directory:** Search veterinary clinics and doctors by clinic name, doctor name, or address. Users with the `vet` or `admin` role can register new clinics.
- **Community Forum:** Publish pet care questions, tips, and community updates with role badges (`Admin`, `Volunteer`, `Veterinarian`).
- **Personal Dashboard & Profile:** View personal lost/found reports and forum posts in one tabbed dashboard, and update account name, email, or password.

#### Administrator Features (`admin` — Protected Admin Panel)
- **Admin Overview Dashboard:** Live counts of users, lost reports, spotted pets, adoption listings, forum topics, and clinics, plus recently joined members.
- **User & Role Management:** Promote/demote user roles (`user`, `volunteer`, `vet`, `admin`) or delete accounts (with cascade cleanup and self-deletion protection).
- **Pet Reports Moderation:** Toggle lost pet statuses (`lost` ↔ `found`) or remove inappropriate lost/found reports.
- **Adoption Moderation:** Toggle adoption availability (`available` ↔ `adopted`) or delete listings.
- **Forum Moderation:** Review and delete community forum threads that violate guidelines.

---

## 2. System Architecture (MVC Pattern)

PetWelfare follows Laravel's **Model–View–Controller (MVC)** architectural pattern to cleanly separate data logic, user interface, and request handling:

```text
Browser Request (URL)
        │
        ▼
  routes/web.php  ──►  Middleware (auth, guest, AdminMiddleware)
        │
        ▼
   Controller (app/Http/Controllers/*.php)
     ├── Calls Models (app/Models/*.php) to query/save MySQL data
     └── Returns a Blade View (resources/views/**/*.blade.php) with data
        │
        ▼
   HTML Response sent back to Browser
```

### Concrete File Examples in This Project

| Layer | Responsibility | Examples in This Repository |
|-------|----------------|-----------------------------|
| **Routes** | Maps incoming URLs & HTTP methods to controller actions and applies middleware | `routes/web.php` |
| **Middleware** | Intercepts requests to verify login status or admin role before reaching controllers | `app/Http/Middleware/AdminMiddleware.php` |
| **Models (M)** | Represents MySQL tables via Eloquent ORM, defines `$fillable` fields & relationships (`hasMany`, `belongsTo`) | `app/Models/User.php`, `app/Models/LostPet.php`, `app/Models/FoundPet.php`, `app/Models/Adoption.php`, `app/Models/ForumPost.php`, `app/Models/Vet.php` |
| **Controllers (C)** | Handles validation, business logic, image uploads, and passes data to views | `app/Http/Controllers/LostPetController.php`, `AdoptionController.php`, `VetController.php`, `Admin/UserController.php`, `Admin/ReportController.php` |
| **Views (V)** | Renders responsive Bootstrap 5 UI templates using Blade syntax (`@extends`, `@foreach`, `@csrf`) | `resources/views/layouts/app.blade.php`, `resources/views/home.blade.php`, `resources/views/lost/show.blade.php`, `resources/views/admin/dashboard.blade.php` |

### Route-Parameter MVC Flow (Assignment Demo)
Every page is returned from a Controller method (`routes/web.php` never returns a view directly). Dynamic URL parameters flow **Route → Controller → Blade View**:
- `/greeting/{name?}` → `HomeController@greeting` → `resources/views/greeting.blade.php`
- `/lost-pets/{id}` → `LostPetController@show` → `resources/views/lost/show.blade.php`
- `/found-pets/{id}` → `FoundPetController@show` → `resources/views/found/show.blade.php`
- `/adoption/{id}` → `AdoptionController@show` → `resources/views/adoption/show.blade.php`
- `/veterinarians/{id}` → `VetController@show` → `resources/views/vets/show.blade.php`

---

## 3. Tech Stack

- **Backend Framework:** Laravel 12 (`laravel/framework: ^12.0`)
- **Language:** PHP 8.2+
- **Database:** MySQL / MariaDB (configured via `.env` and `config/database.php`)
- **Templating & UI:** Laravel Blade + Bootstrap 5.3.3 + FontAwesome 6 + Animate.css
- **Asset Bundler:** Vite 7 + Tailwind CSS v4 (optional; main styles are served from `public/assets/css/style.css`)
- **Testing:** PHPUnit 11 (`tests/Feature/PetWelfareTest.php`)

---

## 4. Step-by-Step Local Installation Guide

### Prerequisites
- **PHP 8.2+** with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml` extensions enabled
- **Composer** (PHP dependency manager)
- **MySQL** or **MariaDB** (e.g., via XAMPP, MAMP, Laragon, or Homebrew MySQL)
- *(Optional)* **Node.js & npm** (only needed if recompiling Vite assets)

### Step 1: Clone the Repository
```bash
git clone <your-github-repo-url>
cd Md_Mehedi_Hasan_0932310005101001-app
```

### Step 2: Install PHP Dependencies
```bash
composer install
```

### Step 3: Configure Environment Variables (`.env`)
Copy `.env.example` to `.env` if `.env` does not exist yet, then generate an application key:
```bash
cp .env.example .env
php artisan key:generate
```
Verify your MySQL settings in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pet_welfare_db
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4: Set Up the MySQL Database (Choose Option A or Option B)

#### Option A — Import the Ready-Made SQL Dump (`database/pet_welfare_db.sql`)
1. Open **phpMyAdmin** (e.g., `http://localhost/phpmyadmin`) or your MySQL client.
2. Create a new database named **`pet_welfare_db`** (collation: `utf8mb4_unicode_ci`).
3. Select `pet_welfare_db` → click **Import** → choose `database/pet_welfare_db.sql` → click **Go**.

Or import from the terminal:
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS pet_welfare_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root pet_welfare_db < database/pet_welfare_db.sql
```

#### Option B — Run Laravel Migrations & Seeder
1. Create an empty database named `pet_welfare_db` in MySQL.
2. Run:
```bash
php artisan migrate:fresh --seed
```

### Step 5: Run the Application Locally
```bash
php artisan serve
```
Open your browser and visit: **http://127.0.0.1:8000**

### Step 6: Run Automated Tests (Optional)
```bash
php artisan test
```
*(Tests run against an isolated in-memory SQLite database defined in `phpunit.xml` so your MySQL data stays untouched.)*

---

## 5. Default Demo Login Credentials

The database dump (`database/pet_welfare_db.sql`) and `DatabaseSeeder.php` include four ready-to-use demo accounts:

| Role | Name | Email | Password | Permissions |
|------|------|-------|----------|-------------|
| **Admin** | Admin Administrator | `admin@petwelfare.org` | `admin123` | Full Admin Panel (`/admin`), user/report/adoption/forum moderation, clinic registration |
| **Vet** | Dr. Robert Vet | `robert@petcare.com` | `vet1234` | Register veterinary clinics, post in forum, report pets |
| **User** | Jane Doe | `jane@example.com` | `jane123` | Report lost/found pets, adopt pets, post in forum |
| **Volunteer** | Mike Volunteer | `mike@helper.org` | `mike123` | Report spotted/found pets, adopt pets, post in forum |

---

## 6. Live Deployment Files Included

This repository includes ready-to-use deployment configurations for both container/PaaS platforms and traditional PHP/MySQL shared hosting:
- `Dockerfile` & `docker/start.sh` — For Docker-based PaaS hosting such as **Render** or **Railway**
- `render.yaml` — Blueprint configuration for **Render.com**
- `Procfile` — Process definition for **Railway** / **Heroku**
- `public/.htaccess` — Apache URL rewriting for **InfinityFree**, **000webhost**, or cPanel shared hosting
- `database/pet_welfare_db.sql` — Ready-to-import MySQL schema and seed data for phpMyAdmin

---

## 7. Notes
- Uploaded pet photos are saved in `public/uploads/pets/`.
- All sensitive files (`.env`, `/vendor`) are excluded via `.gitignore`, while `.env.example` and `database/pet_welfare_db.sql` remain tracked for easy setup.
