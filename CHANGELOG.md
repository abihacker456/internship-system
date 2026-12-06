# Changelog

All notable changes to this project are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-05

### Added

- Role-based authentication for students, companies, supervisors, and administrators.
- Student profiles with skills, GPA, department, preferred location, availability, and private PDF CV upload.
- Internship catalogue with search, filters, and per-student match scores.
- Weighted matching service: 50% skills, 20% department, 15% GPA, 10% location, 5% availability.
- Application lifecycle: apply, withdraw, shortlist, accept, reject, and placement creation.
- Company dashboard with applicants ranked by match score.
- Supervisor logbook review, comments, and placement evaluations.
- Administrator dashboard with Chart.js charts, company approval, user management, and skill catalogue.
- Manual placement and automatic placement with a 50% minimum score.
- Notifications, read state, unread badge, and an announcement board.
- Reports with placement rate, department distribution, application status, and latest placements.
- PDF placement export (DomPDF) and streamed CSV export.
- Responsive teal design system served from `public/css/app.css`, with no Node build step.
- Demo seeder: 20 students, 10 approved companies plus 1 pending company, 30 internships, 4 supervisors, applications, placements, weekly logbook entries, evaluations, and generated PDF CVs. The seeder uses a fixed random seed, so demo data is reproducible.
- README screenshot gallery for the administrator, student, company, and supervisor views.
- Feature test suite: 56 tests / 129 assertions covering authentication, applications, matching, placements, evaluations, announcements, notifications, and language switching.
- Multilingual interface: English, Amharic (`am`), and Afaan Oromoo (`om`), selectable from a header dropdown and remembered in the session and a cookie.
- Docker image (PHP 8.2-FPM + Nginx) and Fly.io deployment configuration with a `/health` endpoint.
- Documentation set: README, SRS, SDD, deployment guide, route reference, testing strategy, project proposal, and defense pack.
- `php artisan docs:pdf` command that renders the Markdown documentation to styled, paginated PDFs.
- MIT license, contribution guide, security policy, issue forms, pull-request template, and GitHub Actions CI.

### Changed

- Interface language can be switched between English, Amharic, and Afaan Oromoo without re-login; the choice persists via session and cookie.

### Security

- Server-side enforcement of active accounts, company approval, deadlines, one application per internship, one active placement per student, and slot limits.
- Ownership checks for cross-user resources.
- CSRF protection, output escaping, Eloquent-only queries, and validated uploads.
- `Cache-Control: no-store` on authenticated pages to prevent back-button access after logout.

### Known Limitations

- Mail uses the `log` driver; notifications are in-app only.
- Spreadsheet export is CSV.
- The Fly.io free trial may stop idle machines; the local XAMPP setup remains the fallback for demos.
