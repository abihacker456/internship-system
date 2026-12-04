# 4. Route & Endpoint Reference

All application routes are defined in `routes/web.php`. Authenticated routes are wrapped in the `auth` + `nocache` middleware group; role areas add `role:<name>`.

Legend: **Auth** = requires login · **Role** = restricted to one role.

---

## Public / Auth

| Method | URI | Name | Auth | Notes |
|---|---|---|---|---|
| GET | `/` | `home` | — | Welcome page or role dashboard redirect |
| GET | `/health` | `health` | — | JSON health probe (Fly checks) |
| GET | `/login` | `login` | guest | Login form |
| POST | `/login` | — | guest | Authenticate + role redirect |
| GET | `/register` | `register` | guest | Registration form |
| POST | `/register` | — | guest | Create Student/Company account |
| POST | `/logout` | `logout` | Auth | Invalidate session |

---

## Shared (any authenticated role)

| Method | URI | Name | Notes |
|---|---|---|---|
| GET | `/notifications` | `notifications` | Notification centre |
| POST | `/notifications/read-all` | `notifications.read-all` | Mark all read |
| POST | `/notifications/{notification}/read` | `notifications.read` | Mark one read (ownership-checked) |
| GET | `/announcements` | `announcements` | Read-only announcement board |

---

## Student (`role:student`, prefix `student.`)

| Method | URI | Name |
|---|---|---|
| GET | `/student/dashboard` | `student.dashboard` |
| GET | `/student/profile` | `student.profile` |
| PUT | `/student/profile` | `student.profile.update` |
| GET | `/student/cv` | `student.cv.download` |
| GET | `/student/internships` | `student.internships` |
| GET | `/student/internships/{internship}` | `student.internship.detail` |
| POST | `/student/internships/{internship}/apply` | `student.internship.apply` |
| DELETE | `/student/applications/{application}/withdraw` | `student.application.withdraw` |
| GET | `/student/applications` | `student.applications` |
| GET | `/student/logbook` | `student.logbook` |
| POST | `/student/logbook` | `student.logbook.store` |

---

## Company (`role:company`, prefix `company.`)

| Method | URI | Name |
|---|---|---|
| GET | `/company/dashboard` | `company.dashboard` |
| GET | `/company/profile` | `company.profile` |
| PUT | `/company/profile` | `company.profile.update` |
| GET | `/company/internships` | `company.internships.index` |
| GET | `/company/internships/create` | `company.internships.create` |
| POST | `/company/internships` | `company.internships.store` |
| GET | `/company/internships/{internship}/edit` | `company.internships.edit` |
| PUT | `/company/internships/{internship}` | `company.internships.update` |
| DELETE | `/company/internships/{internship}` | `company.internships.destroy` |
| GET | `/company/internships/{internship}/applicants` | `company.internships.applicants` |
| POST | `/company/applications/{application}/status` | `company.applications.status` |
| GET | `/company/applications/{application}/cv` | `company.applications.cv` |
| GET | `/company/placements/{placement}/evaluate` | `company.placements.evaluate` |
| POST | `/company/placements/{placement}/evaluate` | `company.placements.evaluate.store` |

---

## Supervisor (`role:supervisor`, prefix `supervisor.`)

| Method | URI | Name |
|---|---|---|
| GET | `/supervisor/dashboard` | `supervisor.dashboard` |
| GET | `/supervisor/students` | `supervisor.students` |
| GET | `/supervisor/logbook/{placement}` | `supervisor.logbook` |
| POST | `/supervisor/logbook/{entry}/comment` | `supervisor.logbook.comment` |
| GET | `/supervisor/placements/{placement}/evaluate` | `supervisor.placements.evaluate` |
| POST | `/supervisor/placements/{placement}/evaluate` | `supervisor.placements.evaluate.store` |

---

## Administrator (`role:admin`, prefix `admin.`)

| Method | URI | Name |
|---|---|---|
| GET | `/admin/dashboard` | `admin.dashboard` |
| GET | `/admin/companies` | `admin.companies` |
| POST | `/admin/companies/{company}/approve` | `admin.company.approve` |
| POST | `/admin/companies/{company}/reject` | `admin.company.reject` |
| GET | `/admin/users` | `admin.users` |
| POST | `/admin/users/{user}/status` | `admin.user.status` |
| DELETE | `/admin/users/{user}` | `admin.user.delete` |
| GET | `/admin/skills` | `admin.skills` |
| POST | `/admin/skills` | `admin.skills.store` |
| PUT | `/admin/skills/{skill}` | `admin.skills.update` |
| DELETE | `/admin/skills/{skill}` | `admin.skills.delete` |
| GET | `/admin/placements` | `admin.placements` |
| POST | `/admin/placements` | `admin.placements.store` |
| PUT | `/admin/placements/{placement}` | `admin.placements.update` |
| DELETE | `/admin/placements/{placement}` | `admin.placements.delete` |
| POST | `/admin/placements/auto` | `admin.placements.auto` |
| GET | `/admin/placements/export/pdf` | `admin.placements.export.pdf` |
| GET | `/admin/placements/export/excel` | `admin.placements.export.excel` (CSV) |
| GET | `/admin/evaluations` | `admin.evaluations` |
| GET | `/admin/announcements` | `admin.announcements` |
| POST | `/admin/announcements` | `admin.announcements.store` |
| DELETE | `/admin/announcements/{announcement}` | `admin.announcements.delete` |
| GET | `/admin/reports` | `admin.reports` |

---

## Middleware Summary

| Alias | Applies to | Effect |
|---|---|---|
| `auth` | all non-public routes | require session |
| `role:student\|company\|admin\|supervisor` | role groups | 403 on mismatch |
| `nocache` | authenticated group | `Cache-Control: no-store` |
| `guest` | login/register | redirect authenticated users |

> Tip: run `php artisan route:list` for the live, generated list.