# Documentation Index

Complete documentation for the **Student Internship Matching and Placement Management System**.

| # | Document | Audience | Contents |
|---|---|---|---|
| 1 | [Requirements (SRS)](01-requirements.md) | Analysts, instructors | Scope, actors, functional & non-functional requirements, acceptance criteria |
| 2 | [Design (SDD)](02-design.md) | Developers | Architecture, ER model, matching service, use cases, sequence flows |
| 3 | [Deployment](03-deployment.md) | DevOps, presenters | Fly.io free-tier deployment, env vars, operations, troubleshooting |
| 4 | [Routes](04-routes.md) | Developers | Full endpoint reference for all four roles + middleware |
| 5 | [Testing](05-testing.md) | Developers, QA | Test strategy, coverage matrix, how to run and extend tests |
| 6 | [Proposal](06-proposal.md) | Instructor, panel | Problem statement, objectives, scope, methodology, timeline, budget, risks, success criteria |
| 7 | [Defense Pack](07-defense-presentation.md) | Presenter | Slide-by-slide outline, speaker notes, live demo script, timing plan, anticipated Q&A |

---

## PDF Builds

Every document can be rendered to a styled, paginated PDF with page numbers:

```powershell
# All documents + one combined report (docs/pdf/)
C:\xampp\php\php.exe artisan docs:pdf

# A single document (by number or file name)
C:\xampp\php\php.exe artisan docs:pdf --only=06

# Only the combined report
C:\xampp\php\php.exe artisan docs:pdf --combined
```

Output is written to [`pdf/`](pdf/) and is regenerated from the Markdown sources, so the PDFs never drift from the documentation.

For setup, features, and demo credentials, see the [main README](../README.md). For contribution guidelines, see [CONTRIBUTING.md](../CONTRIBUTING.md).