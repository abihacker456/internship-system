# 1. Software Requirements Specification (SRS)

**Project:** Student Internship Matching and Placement Management System
**Course:** Internet Programming (Year 3) — also used for Systems Analysis and Design
**Version:** 1.0

---

## 1. Introduction

### 1.1 Purpose
This document specifies the requirements for a web-based system that matches students to internship opportunities and manages the full placement lifecycle. It is intended for developers, instructors, and stakeholders evaluating the system.

### 1.2 Scope
The system connects four actors — **Student**, **Company**, **Supervisor**, and **Administrator** — in a single workflow covering registration, internship posting, weighted matching, applications, placements, logbooks, evaluations, notifications, announcements, and reporting.

### 1.3 Definitions
| Term | Meaning |
|---|---|
| Match Score | Weighted percentage (0–100) describing how well a student fits an internship |
| Placement | An active assignment of a student to an internship |
| Logbook | Weekly progress entries submitted by a student during a placement |
| Evaluation | A score (0–100) + comments submitted by a supervisor or company |

---

## 2. Actors

| Actor | Description |
|---|---|
| **Student** | 3rd-year student seeking an internship |
| **Company** | Organisation offering internships (requires admin approval) |
| **Supervisor** | Faculty/mentor assigned to placed students |
| **Administrator** | System manager who approves companies, manages users/skills, runs auto-placement, and reports |

---

## 3. Functional Requirements

### 3.1 Authentication & Roles
- **FR-1** Users register as Student or Company; admins/supervisors are seeded.
- **FR-2** Login redirects each role to its own dashboard.
- **FR-3** Only **active** users may access role areas; pending/suspended users are blocked.
- **FR-4** Company accounts stay **pending** until an administrator approves them.

### 3.2 Student
- **FR-5** Create/edit a profile (student no, department, GPA, preferred location, availability, skills, CV).
- **FR-6** Upload a CV (**PDF only, ≤ 2 MB**) stored privately with a random filename; download own CV.
- **FR-7** Browse/search/filter open internships with a personalised match score.
- **FR-8** Apply to an internship; withdraw pending/shortlisted applications.
- **FR-9** Submit weekly logbook entries and view supervisor comments + evaluations.

### 3.3 Company
- **FR-10** Maintain a company profile.
- **FR-11** Create/edit/delete internship postings with required skills and slots.
- **FR-12** View applicants ranked by match score; download applicant CVs.
- **FR-13** Shortlist / accept / reject applicants. Acceptance creates a placement, enforces slots, rejects the student's other pending applications, and notifies the student.
- **FR-14** Submit company evaluations for placed interns.

### 3.4 Supervisor
- **FR-15** View assigned students and placements.
- **FR-16** Review logbook entries and add comments.
- **FR-17** Submit supervisor evaluations for assigned placements.

### 3.5 Administrator
- **FR-18** Dashboard with statistics and charts.
- **FR-19** Approve/reject companies; activate/suspend/delete users.
- **FR-20** Manage the skill catalogue (CRUD).
- **FR-21** Create/update/delete placements; run **auto-placement** (minimum 50% match).
- **FR-22** View all evaluations with averages.
- **FR-23** Post announcements that notify all active users.
- **FR-24** View reports (placement rate, internships by department, application status, placed/unplaced).
- **FR-25** Export active placements to **PDF** and **CSV**.

### 3.6 Cross-cutting
- **FR-26** Role isolation enforced server-side.
- **FR-27** One application per student per internship.
- **FR-28** One active placement per student.
- **FR-29** Deadlines and closed status enforced.
- **FR-30** Accepted applications cannot exceed slots.
- **FR-31** Notifications for approvals, applications, placements, logbook reviews, evaluations, announcements.
- **FR-32** No-cache headers prevent back-button access after logout.

---

## 4. Non-Functional Requirements

| ID | Category | Requirement |
|---|---|---|
| NFR-1 | Usability | Responsive Bootstrap 5 UI with role-based sidebar |
| NFR-2 | Performance | Dashboard and lists respond within 2 s on local hardware |
| NFR-3 | Security | Password hashing, CSRF, escaped output, Eloquent only |
| NFR-4 | Portability | Runs on Windows + XAMPP and in a Linux container (Fly.io) |
| NFR-5 | Maintainability | PSR-12 / Laravel conventions; 51 automated tests |
| NFR-6 | Cost | Zero budget — only free/open-source software and free hosting |
| NFR-7 | Reliability | Graceful error pages; health endpoint for orchestrators |
| NFR-8 | Privacy | CVs stored on a private disk, served only via authorised routes |

---

## 5. Constraints
- PHP 8.2, Laravel 12, MySQL/MariaDB.
- No Node.js, React, Breeze, or Jetstream.
- Mail uses the `log` driver (no external mail service).
- Spreadsheet export is CSV (no paid/unstable package).

---

## 6. Acceptance Criteria (Summary)
- All 51 tests pass.
- Each role can complete its core workflow end-to-end.
- Business rules (one application, one active placement, slot limits, deadlines) are enforced server-side.
- The app builds and runs both locally (XAMPP) and in a container (Fly.io).