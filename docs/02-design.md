# 2. System Design Document (SDD)

**Project:** Student Internship Matching and Placement Management System
**Version:** 1.0

---

## 1. Architecture Overview

The system is a **monolithic Laravel 12 MVC application** using server-rendered Blade views. It follows a layered structure:

```text
Browser (Bootstrap 5 + Chart.js)
        │  HTTP (session + CSRF)
        ▼
Routes (routes/web.php, role-prefixed groups)
        │  role: / auth / nocache middleware
        ▼
Controllers (Admin, Auth, Company, Student, Supervisor, Evaluation, Notification, Announcement)
        │  Eloquent models + services
        ▼
Models (User, Student, Company, Internship, Application, Placement, ...)
        │
        ▼
MySQL / MariaDB  +  Private disk (CVs)
```

### 1.1 Middleware
| Alias | Class | Purpose |
|---|---|---|
| `auth` | Laravel | Require an authenticated session |
| `role:x` | `RoleMiddleware` | Restrict a route group to one role |
| `nocache` | `NoCacheHeaders` | Send `Cache-Control: no-store` on authenticated pages |
| `guest` | Laravel | Redirect authenticated users away from login/register |

---

## 2. Domain Model (ER Overview)

```text
User 1───1 Student ───< StudentSkill >─── Skill
User 1───1 Company 1───< Internship >───< InternshipSkill >─── Skill
Internship 1───< Application >───1 Student
Student 1───< Placement >───1 Internship
Placement 1───< LogbookEntry
Placement 1───< Evaluation
User 1───< Notification
User 1───< Announcement
```

### 2.1 Key Entities
| Entity | Key fields |
|---|---|
| **User** | name, email, password, role, status |
| **Student** | user_id, student_no, department, gpa, preferred_location, available_from, cv_path |
| **Company** | user_id, company_name, location, description |
| **Internship** | company_id, title, department, location, slots, start_date, deadline, status |
| **Application** | student_id, internship_id, match_score, status |
| **Placement** | student_id, internship_id, supervisor_id, start_date, end_date, status |
| **LogbookEntry** | placement_id, week_no, activities, supervisor_comment |
| **Evaluation** | placement_id, evaluator_id, evaluator_role, score, comments |
| **Notification** | user_id, message, is_read |
| **Announcement** | admin_id, title, body |

---

## 3. Matching Service

`App\Services\MatchingService` computes a weighted score:

```text
Score = 0.50 × SkillMatch
      + 0.20 × DepartmentMatch
      + 0.15 × GPAScore
      + 0.10 × LocationMatch
      + 0.05 × Availability
```

| Component | Formula |
|---|---|
| SkillMatch | matched skills ÷ required skills (1 if none required) |
| DepartmentMatch | 1 if equal (case-insensitive) else 0 |
| GPAScore | GPA ÷ 4.0 (capped at 1; 0 if missing) |
| LocationMatch | 1 if equal (case-insensitive) else 0 |
| Availability | 1 if available on/before start date else 0 |

The score (0–100) is stored on each application for ranking and reused by auto-placement (minimum 50%).

---

## 4. Use Cases (Summary)

| ID | Actor | Use case |
|---|---|---|
| UC-1 | Student | Complete profile & upload CV |
| UC-2 | Student | Browse, score, and apply to internships |
| UC-3 | Student | Submit logbook; view evaluations |
| UC-4 | Company | Post internship; review applicants |
| UC-5 | Company | Accept applicant → placement created |
| UC-6 | Company | Evaluate placed intern |
| UC-7 | Supervisor | Review logbook; evaluate placement |
| UC-8 | Admin | Approve company; manage users/skills |
| UC-9 | Admin | Run auto-placement |
| UC-10 | Admin | Report & export (PDF/CSV) |
| UC-11 | All | Read announcements & notifications |

### 4.1 Sequence — Company Accepts an Applicant
```text
Company → POST /company/applications/{id}/status (accepted)
  → validate ownership + slots + no active placement
  → Placement::create(active)
  → reject other pending applications
  → Notification → student
  → redirect back with success
```

---

## 5. Design Principles
- **Server-side enforcement** of every business rule (never trust the UI).
- **Ownership checks** on every cross-user resource (applications, CVs, placements, notifications).
- **Eloquent only**, parameter binding, no raw SQL concatenation.
- **Private CV storage** with random filenames on a dedicated disk.
- **Stateless-friendly**: sessions/files for local; containerised for production.

---

## 6. Deployment Design
See [`03-deployment.md`](03-deployment.md). The production image runs **PHP-FPM + Nginx** on port 8080, connects to a **MySQL Fly Machine** over the private network, runs migrations/seeders on boot, and exposes `/health` for orchestration.