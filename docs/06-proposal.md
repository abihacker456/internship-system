# 6. Project Proposal

**Project title:** Student Internship Matching and Placement Management System
**Course:** Internet Programming (Year 3) — companion deliverable for Systems Analysis and Design
**Author:** Abinet Endale
**Version:** 1.0

---

## 1. Executive Summary

Finding an internship is still largely a manual process for students, companies, and faculty supervisors. Students search scattered notice boards and social-media posts, companies receive unstructured e-mail applications, and departments track placements in spreadsheets. The result is duplicated effort, missed deadlines, poorly matched placements, and no reliable record of what happened.

This project proposes a **web-based internship matching and placement management system** that brings the whole lifecycle into one application. Students build a profile, upload a CV, and apply to open internships. Companies publish opportunities and review applicants ranked by a transparent **weighted match score**. Supervisors review weekly logbooks and submit evaluations, while administrators approve companies, manage the skill catalogue, run auto-placement, and export reports.

The system is implemented with **Laravel 12**, **Blade**, **Bootstrap 5**, **Chart.js**, and **MySQL/MariaDB**. It uses only free and open-source software, runs on a standard Windows + XAMPP installation, and can be deployed to a free Fly.io environment for a public demonstration.

---

## 2. Background and Problem Statement

### 2.1 Background

Third-year students are required to complete an industrial internship before graduation. The department, the career office, and partner companies each hold part of the information, but no shared system connects them. Internship announcements are posted on notice boards, messaging groups, and e-mail; applications are submitted as attachments; placement records are kept in spreadsheets.

### 2.2 Problem Statement

The current process suffers from five recurring problems:

1. **Fragmented information.** Opportunities, applications, and placement records live in different places, so no single source of truth exists.
2. **Weak matching.** Students self-select without an objective comparison of skills, department, GPA, location, and availability, which leads to unsuitable placements.
3. **No enforcement of rules.** Nothing prevents a student from applying twice, applying after a deadline, or holding two active placements at once.
4. **Manual supervision.** Logbooks and evaluations are collected on paper or in ad-hoc documents, making follow-up slow and inconsistent.
5. **No reporting.** The department cannot easily answer basic questions such as "how many students are placed?" or "which companies hire from which department?"

### 2.3 Motivation

A single, rule-driven platform removes duplicated work, makes matching explainable, and produces reliable data for decision-making. It also gives students a realistic experience of the recruitment workflow they will meet after graduation.

---

## 3. Objectives

### 3.1 General Objective

To design, implement, and evaluate a web-based system that automates internship matching, application handling, placement management, supervision, and reporting for students, companies, supervisors, and administrators.

### 3.2 Specific Objectives

1. Provide secure, role-based access for four actor types with server-side authorisation.
2. Implement a transparent weighted matching algorithm that ranks internships for each student and applicants for each company.
3. Enforce all placement business rules in the backend: active accounts only, approved companies, one application per internship, deadlines, one active placement per student, and slot limits.
4. Manage the complete application lifecycle: apply, shortlist, accept, reject, withdraw, and place.
5. Support supervision through weekly logbook entries, supervisor comments, and structured evaluations.
6. Deliver notifications and announcements so that every actor is informed of relevant events.
7. Produce dashboards, charts, and exportable reports (PDF and CSV) for administrators.
8. Protect user data through password hashing, CSRF protection, output escaping, validated uploads, private CV storage, and ownership checks.
9. Ship an automated test suite that verifies the critical rules and a reproducible deployment path.

---

## 4. Scope

### 4.1 In Scope

| Area | Included |
|---|---|
| Authentication | Registration for students and companies, login, logout, role redirects, account status checks |
| Student | Profile, skills, CV upload/download, internship search and filtering, match score, apply/withdraw, logbook, evaluations |
| Company | Profile, internship CRUD, ranked applicants, CV download, shortlist/accept/reject, evaluations |
| Supervisor | Assigned students, logbook review and comments, placement evaluations |
| Administrator | Dashboard, company approval, user management, skill catalogue, manual and automatic placement, announcements, reports, PDF/CSV export |
| Cross-cutting | Notifications, announcement board, audit-friendly timestamps, responsive UI |

### 4.2 Out of Scope

- Payroll, stipend, or contract generation.
- Integration with external job boards or university ERP systems.
- Native mobile applications.
- Real-time chat, video interviews, or calendar synchronisation.
- Payment processing or paid hosting.
- Automated CV parsing; skills are selected explicitly by the student.

---

## 5. Stakeholders and Users

| Stakeholder | Interest | Interaction with the system |
|---|---|---|
| Student | Find a suitable internship and track progress | Registers, maintains profile, applies, writes logbook |
| Company | Recruit suitable interns efficiently | Registers (pending approval), posts internships, reviews ranked applicants |
| Supervisor | Monitor and assess placed students | Reviews logbooks, comments, evaluates |
| Administrator | Operate and govern the platform | Approves companies, manages users/skills, places students, reports |
| Department / Career Office | Understand placement outcomes | Uses reports and exports for planning and accreditation |
| Course instructor | Evaluate the software engineering process | Reviews documentation, tests, and demonstration |

---

## 6. Proposed Solution

The system is a server-rendered Laravel application organised around four role areas, a shared notification and announcement layer, and a matching service.

### 6.1 Core Workflow

```text
Company registers ──▶ Admin approves ──▶ Company posts internship
                                                │
Student completes profile + CV ──▶ Browses ranked internships ──▶ Applies
                                                │
Company reviews applicants by match score ──▶ Shortlist / Accept / Reject
                                                │
Accept ──▶ Placement created ──▶ Supervisor assigned
                                                │
Student writes weekly logbook ──▶ Supervisor comments ──▶ Evaluations
                                                │
Admin dashboards, reports, PDF/CSV exports, announcements
```

### 6.2 Matching Algorithm

Every internship is scored for a student on a 0–100 scale:

```text
Score = 0.50 × SkillMatch
      + 0.20 × DepartmentMatch
      + 0.15 × GPAScore
      + 0.10 × LocationMatch
      + 0.05 × Availability
```

| Component | Weight | Definition |
|---|---:|---|
| Skill match | 50% | Required skills the student has ÷ total required skills (1.0 when none are required) |
| Department match | 20% | 1.0 when the student's department equals the internship department, otherwise 0 |
| GPA score | 15% | GPA ÷ 4.0, capped at 1.0 |
| Location match | 10% | 1.0 when the preferred and internship locations match, otherwise 0 |
| Availability | 5% | 1.0 when the student is available on or before the start date, otherwise 0 |

The score is stored with each application so companies can rank applicants consistently, and auto-placement reuses the same formula with a 50% minimum threshold.

### 6.3 Business Rules Enforced in the Backend

| Rule | Enforcement |
|---|---|
| Only active users may use role areas | Status check after authentication + middleware |
| Companies must be approved | Company status gate before posting and applicant handling |
| One application per student per internship | Unique check before insert |
| Deadline and closed internships | Date and status validation before applying |
| One active placement per student | Placement guard on apply and accept |
| Accepted applicants cannot exceed slots | Slot count check on acceptance and manual placement |
| Role isolation | `role:` middleware on every role group |
| Ownership of records | Explicit ownership checks on CVs, applications, placements, notifications |

---

## 7. Methodology

The project follows an **iterative, test-driven waterfall with short sprints** — requirements and design are documented first, then features are implemented in vertical slices, each closed with automated tests and a Git commit.

| Phase | Activities | Output |
|---|---|---|
| 1. Requirements | Interviews with peers, review of current practice, scope definition | SRS (`docs/01-requirements.md`) |
| 2. Analysis & design | Use cases, ER model, architecture, matching formula, UI system | SDD (`docs/02-design.md`) |
| 3. Setup | Laravel installation, database, authentication, role middleware | Working skeleton |
| 4. Core build | Profiles, internships, applications, matching, placements | End-to-end student/company flow |
| 5. Supervision | Logbooks, comments, evaluations, notifications, announcements | Supervisor and admin flows |
| 6. Reporting & polish | Dashboards, charts, PDF/CSV exports, design system | Complete UI |
| 7. Verification | Feature tests, smoke tests, security review | 51 passing tests |
| 8. Deployment & documentation | Docker image, Fly.io environment, README, docs, proposal, defense pack | Public demo + submission pack |

**Why iterative?** The domain has many interacting rules (slots, deadlines, one active placement). Building one vertical slice at a time made each rule testable before the next layer was added, and kept the Git history reviewable.

---

## 8. Technology Stack and Justification

| Layer | Technology | Reason |
|---|---|---|
| Language | PHP 8.2 | Required by the course; widely available in XAMPP |
| Framework | Laravel 12 | Mature MVC, Eloquent ORM, validation, middleware, testing tools |
| Views | Blade + Bootstrap 5 | Server-rendered pages with no Node build step; responsive components |
| Styling | Custom CSS design system (teal palette) | Avoids a generic template look and keeps the bundle tiny |
| Charts | Chart.js (CDN) | Free, simple dashboards without a build pipeline |
| Database | MySQL 8 / MariaDB (XAMPP) | Familiar relational store; DB-agnostic migrations |
| PDF | barryvdh/laravel-dompdf | Pure-PHP PDF generation, no headless browser |
| Export | Streamed CSV | Reliable and dependency-free; opens in Excel |
| Testing | PHPUnit via `artisan test` | Built into Laravel; in-memory SQLite for speed |
| Version control | Git + GitHub | Incremental history and collaboration |
| Deployment | Docker + Fly.io free tier | Reproducible Linux environment with HTTPS |

**Cost:** every component above is free or open source. No paid API, SaaS, or hosting plan is required for the coursework.

---

## 9. Data Model (Summary)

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

Fifteen migrations create the schema, with foreign keys, unique constraints, and indexes on the columns used for filtering and ranking. The full entity description is in [`02-design.md`](02-design.md).

---

## 10. Deliverables

| # | Deliverable | Location |
|---|---|---|
| 1 | Working Laravel application | repository root |
| 2 | Requirements specification (SRS) | `docs/01-requirements.md` |
| 3 | System design document (SDD) | `docs/02-design.md` |
| 4 | Deployment guide | `docs/03-deployment.md` |
| 5 | Route reference | `docs/04-routes.md` |
| 6 | Testing strategy and coverage | `docs/05-testing.md` |
| 7 | Project proposal | `docs/06-proposal.md` |
| 8 | Defense presentation pack | `docs/07-defense-presentation.md` |
| 9 | PDF documentation set | `docs/pdf/` (generated with `php artisan docs:pdf`) |
| 10 | Automated test suite | `tests/` (51 tests) |
| 11 | Demo dataset and credentials | `database/seeders/DemoSeeder.php`, README |
| 12 | Deployment configuration | `Dockerfile`, `fly.toml`, `docker/` |

---

## 11. Work Plan and Timeline

The project was planned for ten working weeks. The table records the planned phase and its completion state.

| Week | Phase | Key activities | Status |
|---:|---|---|---|
| 1 | Requirements | Problem study, stakeholder needs, scope, SRS draft | Complete |
| 2 | Analysis | Use cases, ER model, matching formula, UI wireframe decisions | Complete |
| 3 | Setup | Laravel, database, authentication, role middleware, design tokens | Complete |
| 4 | Student & company core | Profiles, internships, search, applications | Complete |
| 5 | Matching & placements | Matching service, ranking, accept/reject, slot and placement rules | Complete |
| 6 | Supervision | Logbooks, comments, evaluations | Complete |
| 7 | Administration | Approvals, users, skills, auto-placement, announcements, reports | Complete |
| 8 | Quality | Feature tests, security review, smoke tests, UI polish | Complete |
| 9 | Deployment | Docker image, Fly.io app and database, health checks | Complete |
| 10 | Documentation | README, SRS/SDD, proposal, defense pack, PDF export, final review | Complete |

---

## 12. Budget

| Item | Choice | Cost |
|---|---|---:|
| Operating system | Windows 10 (existing) | $0 |
| Web server stack | XAMPP (Apache, PHP, MariaDB) | $0 |
| Framework and libraries | Laravel, Bootstrap, Chart.js, DomPDF (open source) | $0 |
| Code editor | VS Code / any text editor | $0 |
| Version control | Git + GitHub free plan | $0 |
| Hosting (demo) | Fly.io free allowance | $0 |
| Domain | `*.fly.dev` subdomain | $0 |
| Mail | Laravel `log` driver (no external service) | $0 |
| **Total** | | **$0** |

The only assumed cost is the student's existing computer and internet connection.

---

## 13. Risk Assessment

| Risk | Likelihood | Impact | Mitigation |
|---|---|---|---|
| Scope grows beyond the course timeline | Medium | High | Fixed scope in Section 4; out-of-scope list; weekly review |
| Business rules conflict (slots vs. one placement) | Medium | High | Rules centralised in controllers and covered by feature tests |
| Broken uploads or path traversal | Low | High | PDF-only validation, 2 MB limit, random names, private disk, authorised download routes |
| Data loss during development | Medium | Medium | Seeders recreate demo data; migrations are versioned; Git history |
| Free hosting limits interrupt the demo | High | Medium | Local XAMPP fallback; documented machine start command; static health endpoint |
| Network restrictions block package installs | Medium | Medium | Composer cache; PHAR fallback for PHPUnit; minimal dependencies |
| UI looks like a generic template | Medium | Medium | Custom teal design system and hand-built layouts |
| Team member unavailable | Low | Medium | Small, documented codebase; tests describe expected behaviour |

---

## 14. Evaluation and Success Criteria

The project is considered successful when:

1. **Functional completeness** — every in-scope use case can be completed through the UI by the correct role.
2. **Rule correctness** — the automated suite passes (51 tests, 116 assertions), including negative cases for duplicates, deadlines, slots, and cross-role access.
3. **Usability** — a new user can log in with a demo account and complete the core task for their role without training.
4. **Performance** — dashboard and list pages render in under two seconds on local hardware with the seeded dataset.
5. **Security** — no route exposes another user's data; CVs are not publicly reachable; passwords are hashed; forms are CSRF-protected.
6. **Reproducibility** — a fresh clone can be installed from the README and seeded with one command.
7. **Deployability** — the same codebase runs in a Linux container with a public HTTPS URL.

### 14.1 Verification Methods

| Method | What it verifies |
|---|---|
| Automated feature tests | Rules, role isolation, matching, notifications |
| Manual role walkthrough | End-to-end usability for each actor |
| Seeded dataset review | Realistic volumes and relationships |
| Route and middleware inspection | No unauthenticated access to role areas |
| Deployment smoke test | Container, migrations, seeding, health endpoint |

---

## 15. Expected Outcomes and Benefits

**For students:** one place to find opportunities, understand why an internship is a good fit, apply without e-mail chains, and keep a supervised record of progress.

**For companies:** structured applications, ranked shortlists, and a documented evaluation trail.

**For supervisors:** timely visibility of logbooks and a consistent evaluation format.

**For the department:** accurate placement statistics, exportable reports, and evidence for accreditation.

**For the author:** practical experience in requirements engineering, relational design, secure web development, testing, deployment, and technical documentation.

---

## 16. Conclusion

The proposed system replaces a fragmented, manual internship process with a single rule-driven platform. Its value comes from three properties: a **transparent matching formula**, **server-side enforcement of placement rules**, and a **complete audit trail** from application to evaluation. The implementation is deliberately limited to free and open-source technology so that it remains reproducible on a student budget, while the documentation and test suite make the work reviewable and defensible.

---

## 17. References

1. Laravel. *Laravel 12.x Documentation.* https://laravel.com/docs
2. PHP Group. *PHP Manual.* https://www.php.net/manual
3. Oracle. *MySQL 8.0 Reference Manual.* https://dev.mysql.com/doc
4. OWASP Foundation. *OWASP Top 10.* https://owasp.org/www-project-top-ten
5. Bootstrap. *Bootstrap 5 Documentation.* https://getbootstrap.com/docs
6. Chart.js. *Chart.js Documentation.* https://www.chartjs.org/docs
7. Fly.io. *Fly.io Documentation.* https://fly.io/docs
8. Sommerville, I. *Software Engineering*, 10th edition. Pearson, 2015.
9. Pressman, R. S. and Maxim, B. R. *Software Engineering: A Practitioner's Approach*, 9th edition. McGraw-Hill, 2019.
