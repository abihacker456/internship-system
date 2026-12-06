# Student Internship Matching and Placement Management System

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.2](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net)
[![Tests](https://img.shields.io/badge/tests-51%20passing-brightgreen)](tests/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
[![Deployment](https://img.shields.io/badge/deploy-Fly.io-8B5CF6?style=flat&logo=fly.io&logoColor=white)](docs/03-deployment.md)

A complete web-based internship matching and placement management system built with **Laravel 12**, **Blade**, **Bootstrap 5**, and **Chart.js**. It connects students, companies, supervisors, and administrators in one workflow: internship posting, weighted matching, applications, placements, logbooks, evaluations, notifications, and reports.

This project was built for a third-year Internet Programming course and is also documented as a Systems Analysis and Design project. It uses only free and open-source software and runs locally on Windows with XAMPP, and deploys to a free Fly.io production environment.

---

## Table of Contents

- [Features](#features)
- [Screenshots](#screenshots)
- [Technology Stack](#technology-stack)
- [Requirements](#requirements)
- [Installation on Windows with XAMPP](#installation-on-windows-with-xampp)
- [Demo Accounts](#demo-accounts)
- [Matching Algorithm](#matching-algorithm)
- [Business Rules](#business-rules)
- [Testing](#testing)
- [Deployment (Fly.io)](#deployment-flyio)
- [Project Structure](#project-structure)
- [Documentation](#documentation)
- [Security Notes](#security-notes)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)
- [License](#license)

---

## Features

### Student
- Register and log in with role-based redirection.
- Complete a profile with student number, department, GPA, preferred location, availability, skills, and CV.
- Upload a CV as **PDF only, maximum 2 MB** (stored privately with a random filename).
- Download their own CV.
- Browse and search open internships with department and location filters.
- See a personalised match score and recommended internships.
- Apply to internships, withdraw pending applications, and track application status.
- View active placement details.
- Submit weekly logbook entries and view supervisor comments.
- View performance evaluations submitted by supervisors and companies.
- Read announcements from the administrator.
- Receive and manage notifications.

### Company
- Register (account remains **pending until an administrator approves it**).
- Maintain a company profile.
- Create, edit, and delete internship postings.
- View applicants ranked by match score.
- Download applicant CVs.
- Shortlist, accept, or reject applications.
- Accepting an applicant automatically creates a placement, enforces slot limits, rejects the student's other pending applications, and notifies the student.
- Submit company evaluations for placed interns.
- Receive and manage notifications.

### Supervisor
- View assigned students and their placements.
- Review weekly logbook entries and add comments.
- Submit supervisor evaluations for assigned placements.
- Receive and manage notifications.

### Administrator
- Dashboard with statistics and charts.
- Approve or reject company accounts.
- Manage users (activate, suspend, delete, filter, search).
- Manage the skill catalogue.
- View, create, update, and delete placements.
- Run the automatic placement algorithm (minimum 50% match).
- View all supervisor and company evaluations with average scores.
- Post announcements that notify all active users.
- View reports: placement rate, internships by department, application status breakdown, placed/unplaced students.
- Export active placements to **PDF** and **CSV**.

### Cross-cutting
- Server-side role isolation for all four roles.
- One application per student per internship.
- One active placement per student.
- Internship deadlines and closed status are enforced.
- Accepted applications cannot exceed available slots.
- Notifications for approvals, applications, placements, logbook reviews, evaluations, and announcements.
- No-cache headers on authenticated pages so the browser back button cannot reveal protected pages after logout.

---

## Screenshots

> The interface uses a custom teal design system (Bootstrap 5 + Chart.js) with a role-based sidebar, stat cards, and responsive layout. See `docs/` for the full Systems Analysis and Design diagrams.

| Administrator dashboard | Company approval |
|---|---|
| ![Admin dashboard](docs/screenshots/admin-dashboard.jpg) | ![Company management](docs/screenshots/admin-companies.jpg) |

| Student internships (ranked by match) | Match score breakdown |
|---|---|
| ![Student internships](docs/screenshots/student-internships.jpg) | ![Internship detail](docs/screenshots/student-internship-detail.jpg) |

| Company applicants | Supervisor logbook review |
|---|---|
| ![Company applicants](docs/screenshots/company-applicants.jpg) | ![Supervisor logbook](docs/screenshots/supervisor-logbook.jpg) |

---

## Technology Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 12 (PHP 8.2) |
| Frontend | Blade, Bootstrap 5, Bootstrap Icons, Chart.js |
| Database | MySQL / MariaDB (XAMPP) |
| Authentication | Laravel session authentication (hand-written controller) |
| PDF export | `barryvdh/laravel-dompdf` |
| Spreadsheet export | CSV streaming response (no paid or unstable package required) |
| Mail | `log` driver (no external mail service) |
| Asset pipeline | Plain CSS in `public/css/app.css` (Vite removed for simplicity) |

---

## Requirements

- Windows 10 or later
- XAMPP with **PHP 8.2 or later** and **MariaDB/MySQL**
- Composer (included instructions use `C:\xampp\php\composer.phar`)
- A modern browser

> The project uses no Node.js, React, Breeze, Jetstream, paid APIs, or paid hosting.

---

## Installation on Windows with XAMPP

### 1. Place the project

Copy the project folder to a convenient location, for example:

```text
C:\Users\<your-name>\internship-system
```

### 2. Start XAMPP services

Open the XAMPP Control Panel and start **Apache** (optional) and **MySQL**.

If you use the command line instead:

```powershell
C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\xampp\mysql\bin\my.ini --standalone --console
```

### 3. Create the database

Using phpMyAdmin (`http://localhost/phpmyadmin`) or the MySQL CLI:

```sql
CREATE DATABASE internship_system
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

CLI example:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE internship_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 4. Configure the environment

Copy `.env.example` to `.env`:

```powershell
Copy-Item .env.example .env
```

Edit `.env` and confirm these values:

```dotenv
APP_NAME="Internship Matching System"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=internship_system
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=log
FILESYSTEM_DISK=local
```

> **Port note:** XAMPP normally uses port `3306`. This development machine runs MariaDB on port `3307` because the default instance was unavailable, so the included `.env` uses `DB_PORT=3307`. Change it to `3306` if your XAMPP MySQL uses the default port.

### 5. Install dependencies

```powershell
cd C:\Users\<your-name>\internship-system
C:\xampp\php\php.exe C:\xampp\php\composer.phar install
```

If Composer is available globally, `composer install` is enough.

### 6. Generate the application key

```powershell
C:\xampp\php\php.exe artisan key:generate
```

### 7. Create the private storage link and directories

The CV files are stored in `storage/app/private/cvs`. The directory is created automatically, but you can ensure it exists:

```powershell
New-Item -ItemType Directory -Force storage\app\private\cvs
```

No public symlink is needed because CVs are intentionally private.

### 8. Run migrations and seed demo data

```powershell
C:\xampp\php\php.exe artisan migrate:fresh --seed
```

This creates all tables and realistic demo data. The seeder uses a fixed random seed, so the accounts and records below are identical on every run:

- 1 administrator
- 20 students with profiles, skills, and generated PDF CVs
- 10 approved companies plus 1 pending company for the approval demo
- 30 internships with required skills
- 72 applications
- 8 placements with supervisors
- 4 supervisors
- Weekly logbook entries with supervisor comments
- Sample evaluations
- 47 skills

The command prints the demo credentials at the end.

### 9. Start the development server

```powershell
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
```

Open:

```text
http://127.0.0.1:8000
```

---

## Demo Accounts

All demo accounts use the password:

```text
password
```

| Role | Email |
|---|---|
| Administrator | `admin@test.com` |
| Students | `student1@test.com` through `student20@test.com` |
| Companies | `company1@test.com` through `company10@test.com` |
| Supervisors | `supervisor1@test.com` through `supervisor4@test.com` |
| Pending company (approval demo) | `pending.company@test.com` |

The pending company is seeded so you can demonstrate the administrator approval workflow. It becomes usable after an administrator approves it.

The welcome page also displays these credentials for convenience.

---

## Matching Algorithm

The match score is calculated by `App\Services\MatchingService` and uses the documented weights:

```text
Score = 0.50 × SkillMatch
      + 0.20 × DepartmentMatch
      + 0.15 × GPAScore
      + 0.10 × LocationMatch
      + 0.05 × Availability
```

Where:

| Component | Calculation |
|---|---|
| SkillMatch | Matching student skills ÷ required internship skills. If the internship requires no skills, the value is `1`. |
| DepartmentMatch | `1` when the student department equals the internship department (case-insensitive), otherwise `0`. |
| GPAScore | `GPA ÷ 4.0`, capped at `1`. Missing GPA gives `0`. |
| LocationMatch | `1` when the preferred location equals the internship location (case-insensitive), otherwise `0`. |
| Availability | `1` when the student is available on or before the internship start date, otherwise `0`. |

The final score is returned as a percentage out of 100 and stored on each application so it can be ranked later.

The administrator's automatic placement feature applies the same score and only places students whose best match is at least **50%**, while respecting slot limits and the one-active-placement rule.

---

## Business Rules

The system enforces the following rules on the server, not just in the interface:

1. Only **active** users can access role areas. Suspended and pending users are blocked.
2. Company accounts require **administrator approval** before login or internship posting.
3. A student may submit **only one application per internship** (database unique constraint).
4. Applications are rejected when the internship is closed or past its deadline.
5. A student with an **active placement cannot apply** to more internships.
6. A student can have **only one active placement** at a time.
7. The number of **accepted** applications cannot exceed the internship's available slots.
8. Accepting an applicant automatically:
   - creates an active placement,
   - rejects the student's other pending/shortlisted applications,
   - sends a notification.
9. Students can withdraw only `pending` or `shortlisted` applications.
10. A student can access and withdraw only their own applications.
11. Companies can manage only their own internships and applicants.
12. Supervisors can review and evaluate only their assigned placements.
13. Role middleware prevents students, companies, and supervisors from accessing other role dashboards.
14. CV uploads must be PDF files no larger than 2 MB and are stored on a private disk.
15. Logout invalidates the session, and authenticated responses send no-cache headers to stop the browser back button from showing protected pages.

---

## Testing

The project includes **51 tests** (50 feature tests + 1 unit test) covering authentication, role isolation, applications, matching, placements, evaluations, announcements, and notifications.

Run the test suite:

```powershell
C:\xampp\php\php.exe artisan test
```

The test suite uses an in-memory SQLite database configured in `phpunit.xml`, so it does **not** modify your MySQL demo data.

If the `vendor/phpunit` installation is unavailable because of a network restriction, a standalone PHPUnit PHAR is included:

```powershell
C:\xampp\php\php.exe phpunit.phar --configuration phpunit.xml
```

Test coverage includes:

- Login, logout, and role-based redirects.
- Suspended and pending account blocking.
- Student/company/supervisor role isolation.
- Apply, duplicate apply, deadline, closed internship, and active-placement rules.
- Withdrawal ownership and status rules.
- Matching score weights and recommendation ordering.
- Company shortlist/accept/reject and slot limits.
- One active placement per student.
- Supervisor and company evaluation authorization.
- Announcement visibility and admin-only posting.
- Notification ownership and read operations.

---

## Deployment (Fly.io)

The application is containerised and deploys to a **free Fly.io** production environment (Linux VM, HTTPS, 3 GB persistent MySQL volume). The Docker image builds PHP 8.2 + Nginx, runs migrations and seeders on boot, and exposes a `/health` endpoint for Fly's health checks.

**Live demo:** `https://internship-system.fly.dev`

**Quick deploy:**

```powershell
# 1. Install the Fly CLI and log in
iwr https://fly.io/install.ps1 -useb | iex
fly auth login

# 2. Create the MySQL app + volume (one-time)
fly apps create internship-system-db
fly volumes create mysql_data --size 3 --region ord --app internship-system-db
fly machine run --app internship-system-db --region ord --vm-memory 512mb `
  --volume mysql_data:/var/lib/mysql --port 3306:3306 `
  -e MYSQL_ROOT_PASSWORD=RootPass123! -e MYSQL_DATABASE=internship_system `
  -e MYSQL_USER=laravel -e MYSQL_PASSWORD=LaravelPass123! docker.io/library/mysql:8.0

# 3. Set secrets and deploy
fly secrets set DB_HOST=internship-system-db.internal DB_DATABASE=internship_system `
  DB_USERNAME=laravel DB_PASSWORD=LaravelPass123! --app internship-system
fly deploy --app internship-system
```

> The full step-by-step guide, free-tier limits, and troubleshooting are in [`docs/03-deployment.md`](docs/03-deployment.md).

---

## Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php
│   │   ├── AnnouncementController.php
│   │   ├── AuthController.php
│   │   ├── CompanyController.php
│   │   ├── CompanyInternshipController.php
│   │   ├── EvaluationController.php
│   │   ├── NotificationController.php
│   │   ├── StudentController.php
│   │   └── SupervisorController.php
│   └── Middleware/
│       ├── NoCacheHeaders.php
│       └── RoleMiddleware.php
├── Models/
│   ├── Announcement.php
│   ├── Application.php
│   ├── Company.php
│   ├── Evaluation.php
│   ├── Internship.php
│   ├── LogbookEntry.php
│   ├── Notification.php
│   ├── Placement.php
│   ├── Skill.php
│   ├── Student.php
│   └── User.php
└── Services/
    └── MatchingService.php

database/
├── migrations/          # 16 schema migrations
└── seeders/
    ├── AdminSeeder.php
    ├── DatabaseSeeder.php
    └── DemoSeeder.php

resources/views/
├── admin/               # dashboard, companies, users, skills, placements,
│                        # evaluations, announcements, reports, exports
├── announcements/       # read-only announcement board for all users
├── auth/                # login and registration
├── company/             # dashboard, profile, internships, applicants
├── evaluations/         # shared evaluation form
├── layouts/             # application layout and role sidebar
├── notifications/       # notification centre
├── student/             # dashboard, profile, internships, applications, logbook
├── supervisor/          # dashboard, students, logbook
└── welcome.blade.php

routes/web.php           # all role-prefixed route groups
tests/Feature/           # feature tests
tests/Unit/              # unit tests
public/css/app.css       # compiled design system (served directly)
resources/css/app.css    # source design system

Dockerfile               # PHP 8.2 + Nginx production image
docker/nginx.conf        # Nginx server block (IPv6 + PHP-FPM)
docker/start.sh          # entrypoint: migrate, seed, start FPM + Nginx
fly.toml                 # Fly.io app + health-check configuration
docs/                    # full project & course documentation
```

---

## Documentation

This repository ships a complete documentation set for both developers and the Systems Analysis and Design course:

| Document | Contents |
|---|---|
| [`docs/01-requirements.md`](docs/01-requirements.md) | Software Requirements Specification (SRS): scope, actors, functional & non-functional requirements |
| [`docs/02-design.md`](docs/02-design.md) | System Design Document (SDD): architecture, ER model, use-case & sequence descriptions |
| [`docs/03-deployment.md`](docs/03-deployment.md) | Production deployment on Fly.io (free tier), environment variables, operations |
| [`docs/04-routes.md`](docs/04-routes.md) | Complete route & endpoint reference for all four roles |
| [`docs/05-testing.md`](docs/05-testing.md) | Test strategy, coverage matrix, and how to run the suite |
| [`docs/06-proposal.md`](docs/06-proposal.md) | Project proposal: problem, objectives, scope, methodology, timeline, budget, risks |
| [`docs/07-defense-presentation.md`](docs/07-defense-presentation.md) | Defense pack: slide outline, speaker notes, demo script, timing, anticipated Q&A |
| [`docs/README.md`](docs/README.md) | Documentation index and PDF build instructions |
| [`CONTRIBUTING.md`](CONTRIBUTING.md) | Development workflow, coding standards, commit conventions |

### Generating the PDF documentation

The documentation is written in Markdown and rendered to styled A4 PDFs (cover page, table of contents, page numbers) with DomPDF:

```powershell
C:\xampp\php\php.exe artisan docs:pdf              # all documents + combined report
C:\xampp\php\php.exe artisan docs:pdf --only=06    # one document by number
C:\xampp\php\php.exe artisan docs:pdf --combined   # combined report only
```

Generated files are written to `docs/pdf/` and are committed with the repository for submission.

---

## Security Notes

- Passwords are hashed with Laravel's `hashed` cast and `Hash::make`.
- All forms use CSRF tokens.
- Blade escapes output by default.
- Database access uses Eloquent and parameter binding; no raw user input is concatenated into SQL.
- Validation is performed with request validation rules and form requests where appropriate.
- Role middleware (`role:student`, `role:company`, `role:admin`, `role:supervisor`) protects every role area.
- Ownership checks prevent cross-student, cross-company, and cross-supervisor access.
- CV uploads are restricted to PDF, limited to 2 MB, stored with random names on the private disk, and served only through authorised download routes.
- Authenticated responses include `Cache-Control: no-store` headers to prevent back-button access after logout.

---

## Troubleshooting

### `SQLSTATE[HY000] [2002] Connection refused`
Start MySQL/MariaDB in XAMPP and confirm `DB_PORT` in `.env` matches the running instance. This project was developed with MariaDB on port `3307`.

### `Disk [private] does not have a configured driver`
Ensure `config/filesystems.php` contains the `private` disk. It is included in this project.

### `Vite manifest not found`
Vite is intentionally not used. The layout loads `public/css/app.css` directly with `asset('css/app.css')`. Do not run `npm` commands.

### Blade changes not appearing
Clear compiled views:

```powershell
C:\xampp\php\php.exe artisan view:clear
```

### Class not found after installing a package
Regenerate the autoloader and discover packages:

```powershell
C:\xampp\php\php.exe C:\xampp\php\composer.phar dump-autoload
C:\xampp\php\php.exe artisan package:discover
```

### Excel export
The project exports placements as **CSV**, which opens directly in Excel or Google Sheets. This avoids the PHP 8.3 requirement of newer `maatwebsite/excel` releases and keeps the project fully compatible with PHP 8.2 and zero-budget constraints.

---

## Contributing

Contributions are welcome. Please read [`CONTRIBUTING.md`](CONTRIBUTING.md) for the development workflow, coding standards, and commit message conventions before opening a pull request.

---

## License

This project is provided for educational use under the [MIT License](LICENSE). It uses the MIT-licensed Laravel framework and other free and open-source packages.
