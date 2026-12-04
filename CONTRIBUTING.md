# Contributing

Thank you for your interest in improving the **Student Internship Matching and Placement Management System**. This guide covers the development workflow, coding standards, and conventions used in this repository.

---

## Getting Started

1. **Fork** the repository and clone your fork.
2. Follow the [installation guide](README.md#installation-on-windows-with-xampp) to run the app locally with XAMPP.
3. Create a feature branch:

   ```powershell
   git checkout -b feature/short-description
   ```

4. Make your changes, add tests, and ensure the suite passes:

   ```powershell
   C:\xampp\php\php.exe artisan test
   ```

5. Commit with a clear message (see conventions below) and open a **Pull Request**.

---

## Development Setup

| Tool | Version |
|---|---|
| PHP | 8.2+ |
| Laravel | 12.x |
| MySQL / MariaDB | via XAMPP |
| Composer | `C:\xampp\php\composer.phar` |

No Node.js, npm, or Vite is required — the design system is plain CSS served from `public/css/app.css`.

---

## Coding Standards

- Follow **Laravel** and **PSR-12** conventions.
- Use **Eloquent** for all database access; never concatenate user input into SQL.
- Put validation in **form requests** or inline `$request->validate(...)` blocks.
- Protect role areas with the `role:` middleware; add ownership checks for cross-user access.
- Keep Blade templates escaped (use `{{ }}`); never output raw user input with `{!! !!}`.
- After editing Blade views, run `php artisan view:clear`.
- Keep `resources/css/app.css` and `public/css/app.css` **in sync**.

---

## Testing

- Add or update **feature tests** in `tests/Feature/` for any new behaviour.
- The suite uses an in-memory SQLite database (`phpunit.xml`) and never touches your MySQL demo data.
- All tests must pass before a PR is merged:

  ```powershell
  C:\xampp\php\php.exe artisan test
  ```

---

## Commit Message Convention

Use short, imperative, present-tense subjects with an optional body:

```text
Add applicant CV preview to company dashboard

- Stream CVs from the private disk
- Add ownership check for the internship
- Cover with a feature test
```

Good prefixes: `Add`, `Fix`, `Update`, `Refactor`, `Document`, `Deploy`, `Test`.

---

## Pull Request Checklist

- [ ] Code follows the project's style and conventions.
- [ ] New/changed behaviour is covered by tests.
- [ ] `php artisan test` passes locally.
- [ ] Documentation (`README.md` / `docs/`) is updated when needed.
- [ ] No secrets, `.env`, or `vendor/` files are committed.

---

## Reporting Bugs

Open an issue describing:

1. What you did.
2. What you expected.
3. What actually happened.
4. Steps to reproduce, plus your PHP / MySQL versions.

---

Thank you for contributing!