# 7. Defense Presentation Pack

**Project:** Student Internship Matching and Placement Management System
**Format:** 15-minute presentation + 7-minute live demo + 8-minute questions
**Author:** Abinet Endale

This pack contains a slide-by-slide outline with speaker notes, a timed demo script, and prepared answers to the questions most likely to be asked. It is designed to be read the night before the defense and used as a cue sheet on the day.

---

## 1. How to Use This Pack

- Each slide lists **what appears on screen** and **what to say**. Do not read the bullets aloud; use them as anchors.
- The demo script is written against the seeded database. Re-seed before the defense if the data has been changed:

  ```powershell
  cd C:\Users\hp\internship-system
  C:\xampp\php\php.exe artisan migrate:fresh --seed
  ```

- Keep a **local fallback** ready. Free hosting can stop machines when idle; the local XAMPP instance is the primary demo environment.
- Rehearse the demo twice end-to-end with a timer. The most common failure is running out of time, not a missing feature.

---

## 2. Timing Plan

| Time | Section | Slides |
|---|---|---|
| 0:00 – 0:01 | Opening and agenda | 1–2 |
| 0:01 – 0:04 | Problem, objectives, users | 3–5 |
| 0:04 – 0:08 | Architecture, data model, matching algorithm | 6–8 |
| 0:08 – 0:10 | Role workflows and business rules | 9–12 |
| 0:10 – 0:14 | Live demo | 13 |
| 0:14 – 0:17 | Testing, deployment, challenges | 14–16 |
| 0:17 – 0:20 | Future work, conclusion, questions | 17–18 |
| 0:20 – 0:28 | Q&A | — |

> If time is short, compress slides 9–12 into one workflow slide and protect the demo and testing sections.

---

## 3. Slide-by-Slide Outline

### Slide 1 — Title

**On screen**

- Student Internship Matching and Placement Management System
- Web-based platform for students, companies, supervisors, and administrators
- Abinet Endale · Internet Programming · 2026

**Say:** "Good morning. I built a web-based system that replaces the manual internship process with one platform: students find and apply for internships, companies rank applicants objectively, supervisors assess placements, and the department gets reliable reports."

**Visual:** Clean title slide using the project's teal palette. No stock photo.

---

### Slide 2 — Agenda

**On screen**

1. The problem
2. Objectives and users
3. Architecture and matching
4. Workflows and rules
5. Live demonstration
6. Quality and deployment
7. Lessons and next steps

**Say:** "I will spend four minutes on the problem and design, four minutes on the workflows, then demonstrate the system live, and close with how it was tested and deployed."

---

### Slide 3 — The Problem

**On screen**

- Opportunities scattered across notice boards, chats, and e-mail
- Applications arrive as unstructured attachments
- No objective way to compare a student with an internship
- Rules such as deadlines and slot limits are unenforced
- Placements tracked in spreadsheets; reporting is manual

**Say:** "The current process has no single source of truth. A student may apply twice, apply after a deadline, or hold two placements because nothing checks. Companies receive e-mails they cannot compare, and the department cannot answer 'how many students are placed?' without rebuilding a spreadsheet."

**Visual:** Four small icons connected by a broken line, or a before/after comparison.

---

### Slide 4 — Objectives

**On screen**

- One workflow from registration to evaluation
- Transparent, explainable match score
- Server-side enforcement of every placement rule
- Supervision through logbooks and structured evaluations
- Dashboards, reports, and PDF/CSV exports
- Zero-cost, reproducible stack

**Say:** "The goal was not only to store data but to enforce the process. The score had to be explainable, the rules had to hold even if someone bypasses the interface, and the whole thing had to run on free software."

---

### Slide 5 — Users and Responsibilities

**On screen**

| Role | Main responsibility |
|---|---|
| Student | Profile, CV, search, apply, logbook |
| Company | Internships, ranked applicants, decisions |
| Supervisor | Logbook review, comments, evaluations |
| Administrator | Approvals, users, skills, placements, reports |

**Say:** "Each role sees only its own area. The separation is enforced by middleware on the server, not by hiding menu items."

**Visual:** Four-column role cards with one icon each.

---

### Slide 6 — Architecture

**On screen**

```text
Browser (Blade + Bootstrap + Chart.js)
        │ HTTPS, session, CSRF
        ▼
Routes → Middleware (auth, role, no-cache)
        ▼
Controllers → Services (MatchingService) → Eloquent models
        ▼
MySQL / MariaDB        Private disk (CV files)
```

- Monolithic Laravel 12 MVC, server-rendered
- No Node.js, no SPA, no external services
- Same code runs on XAMPP and in a Linux container

**Say:** "This is a classic layered MVC application. Business rules live in controllers and the matching service, never in the browser. That is why the rules cannot be bypassed by editing the page."

---

### Slide 7 — Data Model

**On screen**

```text
User 1─1 Student ─< StudentSkill >─ Skill
User 1─1 Company 1─< Internship >─< InternshipSkill >─ Skill
Internship 1─< Application >─1 Student
Student 1─< Placement >─1 Internship
Placement 1─< LogbookEntry
Placement 1─< Evaluation
User 1─< Notification
```

- 15 migrations, foreign keys, unique constraints
- One student, one company, one profile per user

**Say:** "The central relationship is the application: it links a student to an internship and stores the computed match score. A placement is created only when an application is accepted, which gives us a clean audit trail."

---

### Slide 8 — Matching Algorithm

**On screen**

```text
Score = 0.50 × SkillMatch
      + 0.20 × DepartmentMatch
      + 0.15 × GPAScore
      + 0.10 × LocationMatch
      + 0.05 × Availability
```

Worked example:

- 2 of 3 required skills, same department, GPA 3.5, same location, available in time
- `0.50(0.667) + 0.20(1) + 0.15(0.875) + 0.10(1) + 0.05(1)`
- **= 81.5 / 100**

**Say:** "Skills carry half the weight because they are the strongest predictor of fit. The other factors break ties. Every component is visible, so a student can see why an internship ranks where it does, and a company sees the same number."

**Likely question:** "Why these weights?" — "They reflect the department's priorities: skills first, then academic department and GPA, with location and availability as smaller adjustments. They are defined in one service class, so they can be changed and re-tested in one place."

---

### Slide 9 — Student Journey

**On screen**

1. Register or sign in
2. Complete profile: department, GPA, location, availability, skills
3. Upload CV (PDF, ≤ 2 MB, private storage)
4. Browse internships with personal match score
5. Apply, track status, withdraw while pending
6. Write weekly logbook entries
7. Read supervisor comments and evaluations

**Say:** "The student never has to guess. The list is ranked for that student, the detail page shows the component scores, and the application status is visible at every stage."

---

### Slide 10 — Company Journey

**On screen**

1. Register → account stays pending
2. Administrator approves the company
3. Create internships with required skills and slots
4. Review applicants ranked by match score
5. Shortlist, accept, or reject
6. Accept creates the placement and notifies the student
7. Submit a final evaluation

**Say:** "Approval is deliberate: an unapproved company cannot post. When a company accepts, the system re-checks the slot count and the student's placement status before writing anything."

---

### Slide 11 — Supervision and Administration

**On screen**

**Supervisor**
- Assigned students and placements
- Logbook entries with comments
- Placement evaluation (0–100 + comments)

**Administrator**
- Approve/reject companies; activate or suspend users
- Manage the skill catalogue
- Manual and automatic placement (≥ 50% match)
- Announcements, dashboards, reports, PDF/CSV export

**Say:** "Supervision closes the loop. The administrator can also place a student manually or run auto-placement, which uses the same score and stops at the slot limit."

---

### Slide 12 — Rules and Security

**On screen**

| Rule | Where enforced |
|---|---|
| Active users only | Auth flow + middleware |
| Approved companies only | Company status gate |
| One application per internship | Validation + unique constraint |
| Deadline and closed internships | Apply guard |
| One active placement per student | Placement guard |
| Accepted ≤ slots | Count check before placement |
| Role isolation | `role:` middleware |
| Own-data access | Ownership checks per record |
| Safe CV handling | PDF-only, 2 MB, random name, private disk |

**Say:** "These are not UI conventions. Each row is a server-side check covered by a test. Even a crafted request cannot create a second placement or apply after the deadline."

**Visual:** A shield or checklist; keep the table readable at the back of the room.

---

### Slide 13 — Live Demonstration

**On screen**

- "Demo: from application to evaluation"
- Demo accounts: `admin@test.com`, `student14@test.com`, `company6@test.com`, `supervisor1@test.com`
- Password: `password`
- Demo internship: **QA Engineer Intern 2** at **CodeCraft Studios** (2 slots, 0 accepted)

**Say:** "I will now walk through one complete cycle: the student applies, the company accepts, the supervisor reviews, and the administrator reports." Then follow the script in Section 4.

---

### Slide 14 — Testing and Quality

**On screen**

- **51 tests, 116 assertions**, all passing
- Authentication, role isolation, and account status
- Applications: duplicates, deadlines, closed posts, withdrawals, ownership
- Matching: perfect score, each weight, edge cases
- Placements: slots, one active placement, cross-company denial
- Evaluations, announcements, notifications

**Say:** "The tests target the rules that are easy to break: duplicate applications, late applications, slot overflow, and cross-role access. The suite runs against an in-memory database, so it never touches demo data."

**Visual:** Test output screenshot:

```text
Tests:    51 passed (116 assertions)
Duration: 15.03s
```

---

### Slide 15 — Deployment

**On screen**

- Docker image: PHP 8.2-FPM + Nginx
- MySQL 8 on a persistent Fly.io volume
- Migrations and optional seeding on boot
- Static `/health` endpoint for health checks
- Live URL: `https://internship-system.fly.dev`
- Same codebase locally with XAMPP

**Say:** "The application is not a local-only prototype. It builds into a container, runs migrations on boot, and serves over HTTPS. The free tier may stop idle machines, so the local XAMPP setup remains the reliable backup for the demo."

---

### Slide 16 — Challenges and Lessons

**On screen**

**Challenges**
- Interacting rules: slots, deadlines, and one active placement
- Keeping the UI distinctive without a frontend build step
- Free-tier hosting limits and intermittent network access

**Lessons**
- Put each rule in one place and test it negatively
- Design the data model before the screens
- Documentation is part of the deliverable, not an afterthought

**Say:** "The hardest part was not a single feature but the interaction between rules. Writing the failure cases first made the implementation simpler. The second lesson was that a consistent design system costs less than patching individual pages."

---

### Slide 17 — Future Work

**On screen**

- CV parsing to suggest skills automatically
- E-mail notifications and calendar integration
- Configurable matching weights per department
- Interview scheduling and company feedback analytics
- Multi-department and multi-campus support

**Say:** "The current scope is deliberately focused. The next step would be CV parsing and real e-mail delivery, followed by configurable weights so each department can tune matching to its own priorities."

---

### Slide 18 — Conclusion and Thanks

**On screen**

- One workflow from registration to evaluation
- Explainable matching, enforced rules, auditable placements
- Tested, documented, and deployable
- Thank you — questions?

**Say:** "The system turns a fragmented manual process into one auditable workflow. The matching is transparent, the rules are enforced on the server, and the whole project is tested and documented. Thank you — I am happy to take questions."

---

## 4. Live Demo Script (7 Minutes)

### Before the defense

```powershell
# 1. Start MariaDB (if not already running)
C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\xampp\mysql\bin\my.ini --standalone --console

# 2. In a second terminal, start the app
cd C:\Users\hp\internship-system
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
```

Open `http://127.0.0.1:8000` in a browser. Log out of any existing session. Keep a second browser profile or private window ready for switching roles quickly.

### Step 1 — Administrator (60 seconds)

1. Log in as `admin@test.com` / `password`.
2. Show the dashboard: student/company/internship counts and charts.
3. Open **Companies**, approve the seeded pending company (**Blue Nile Software**).
4. Mention that approval is required before posting.

**Say:** "The dashboard is the operational view: how many students, companies, internships, and placements, plus trends."

### Step 2 — Student (90 seconds)

1. Log in as `student14@test.com` / `password` in a private window.
2. Show the dashboard and profile: skills, GPA, CV present.
3. Open **Internships**. Point out the **match score** column.
4. Open **QA Engineer Intern 2** at **CodeCraft Studios** and show the component breakdown.
5. Apply. Show the success message.
6. Open **Applications** and show the pending status.

**Say:** "The ranking is specific to this student. The detail page explains the score instead of hiding it."

### Step 3 — Company (90 seconds)

1. Log in as `company6@test.com` / `password`.
2. Open **Internships**, then the applicants for **QA Engineer Intern 2**.
3. Show applicants ordered by match score.
4. Download an applicant CV (demonstrates private, authorised access).
5. Accept the student. Show the confirmation and note that the placement is created.

**Say:** "The company sees the same score the student saw. Accepting re-checks the slot count and the student's placement status before creating anything."

### Step 4 — Supervisor (60 seconds)

1. Log in as `supervisor1@test.com` / `password`.
2. Open **Students** and select one of the supervisor's existing placed students.
3. Open the logbook, add a comment to an entry.
4. Submit an evaluation (score + comments).

**Say:** "Supervision is not a separate spreadsheet. Comments and evaluations are attached to the placement and visible to the student."

### Step 5 — Notifications and reporting (60 seconds)

1. Return to the student: show the notification bell and the evaluation.
2. Return to the administrator: open **Reports**, then export **PDF** and **CSV**.

**Say:** "Every important event produces a notification, and the administrator can export the current placement list for meetings or accreditation."

### Demo recovery plan

| Problem | Recovery |
|---|---|
| A page is slow | Keep talking through the workflow; refresh once |
| Demo data was modified | Use a second student/internship, or re-seed before the session |
| Free hosted app is asleep | Switch to the local URL; do not wait on the hosted instance |
| A button is missing | Check the role — the sidebar only shows that role's area |
| Login fails | Confirm the password is `password` and the account is not suspended |

---

## 5. Anticipated Questions and Answers

**Q1. Why Laravel rather than plain PHP or a JavaScript framework?**
Laravel provides routing, middleware, validation, an ORM, migrations, and a test harness in one package. That let me spend the time on the domain rules instead of rebuilding infrastructure, and it matches the course's PHP focus. A JavaScript SPA would have added a build step and a second language for no functional gain.

**Q2. How do you know the match score is fair?**
The formula is public, weighted by the department's priorities, and computed from data the student supplies. Every component is visible, and the service has unit tests for each weight and boundary. It is a decision aid, not an automatic decision: companies still choose whom to accept.

**Q3. What stops a student from applying twice?**
Two layers: the controller checks for an existing application, and the database has a unique constraint on the student/internship pair. The test suite covers the duplicate case.

**Q4. What happens if two companies accept the same student?**
Acceptance checks whether the student already has an active placement. The first acceptance creates the placement and rejects the student's other pending applications; the second is refused with an error. This is covered by the placement tests.

**Q5. How are CVs protected?**
They are validated as PDF-only up to 2 MB, stored with a random filename on a private disk outside the public web root, and served only through an authorised route that checks the requester's role and ownership. They are never linked directly.

**Q6. How is role isolation enforced?**
Every role group is wrapped in a `role:` middleware, and every cross-user record has an explicit ownership check. Hiding a menu item is only cosmetic; the server rejects the request regardless of how it was made.

**Q7. Why export CSV instead of Excel?**
CSV is generated with the PHP standard library, has no version-compatibility risk, and opens directly in Excel. The spreadsheet package available at the time was incompatible with Laravel 12, so a reliable CSV export was the better engineering choice.

**Q8. What does the test suite actually cover?**
Fifty feature tests and one unit test across authentication, applications, matching, placements, evaluations, announcements, and notifications. They include negative cases: suspended users, late applications, duplicates, slot overflow, and cross-company access.

**Q9. How would this scale to the whole university?**
The app is stateless apart from the database and file storage, so it can run behind a load balancer. The next steps would be a shared object store for CVs, a queue for notifications, and indexes on the search columns. The current free-tier deployment is sized for a course demo, not a production rollout.

**Q10. What was the hardest part?**
The interaction between rules. Individually, "one application", "one active placement", and "accepted ≤ slots" are simple; together they create ordering problems. Centralising the checks and writing the failure tests first made the behaviour predictable.

**Q11. What would you do differently with more time?**
Add CV parsing to pre-fill skills, real e-mail notifications, configurable weights per department, and interview scheduling. I would also add browser tests for the critical flows, since the current suite is feature-level.

**Q12. Is the deployment actually live?**
Yes, the container is deployed on Fly.io with a separate MySQL machine. The free trial can stop idle machines, so I keep the local XAMPP instance as the demo fallback. The deployment guide documents the exact commands to restart it.

---

## 6. Delivery Tips

1. **Open with the problem, not the technology.** The audience cares about the workflow before the framework.
2. **Never read a slide.** The bullets are prompts; the explanation is yours.
3. **Narrate the demo.** Say what you are about to click and why before you click it.
4. **Keep one browser window per role.** Switching accounts costs more time than it looks.
5. **Have screenshots of every screen.** If the network or database fails, you can still finish the story.
6. **State the test result once, clearly.** "51 tests, 116 assertions, all passing" is stronger than a long explanation.
7. **Own the limitations.** Mentioning the free-tier stop behaviour and the CSV choice shows judgement, not weakness.
8. **Finish early.** A 19-minute defense that ends cleanly is better than a 22-minute one that is cut off.

---

## 7. Final Submission Checklist

- [ ] Application runs locally with `php artisan serve` and seeded data.
- [ ] All four demo roles can log in and complete their core task.
- [ ] `php artisan test` reports 51 passing tests.
- [ ] PDF set generated with `php artisan docs:pdf` (`docs/pdf/`).
- [ ] `README.md`, `docs/`, `LICENSE`, and `CONTRIBUTING.md` present.
- [ ] Git history committed; remote pushed if network allows.
- [ ] Slides exported to PDF as a backup.
- [ ] Demo accounts written on a card: `admin@test.com` … `supervisor4@test.com`, password `password`.
- [ ] Local server started and browser tabs pre-opened five minutes before the session.

