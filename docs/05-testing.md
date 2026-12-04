# 5. Testing Strategy & Coverage

The project ships **51 automated tests** (50 feature + 1 unit) using Laravel's built-in PHPUnit integration with an **in-memory SQLite** database (`phpunit.xml`), so running tests never touches your MySQL demo data.

---

## 1. Running the Suite

```powershell
# Standard (uses vendor/bin/phpunit via Laravel)
C:\xampp\php\php.exe artisan test

# Filter a single test class
C:\xampp\php\php.exe artisan test --filter=ApplicationTest
```

If `vendor/phpunit` cannot be installed due to network restrictions, a standalone PHAR works:

```powershell
C:\xampp\php\php.exe phpunit.phar --configuration phpunit.xml
```

Expected result:

```text
Tests:    51 passed (116 assertions)
```

---

## 2. Test Files

| File | Focus | Key cases |
|---|---|---|
| `tests/Feature/AuthenticationTest.php` | Login / roles | role redirects, suspended & pending blocking, role isolation, logout, company registration → pending |
| `tests/Feature/ApplicationTest.php` | Student applications | apply, duplicate, deadline, closed, active-placement block, withdraw rules, ownership, profile creation, skills sync |
| `tests/Feature/MatchingServiceTest.php` | Scoring algorithm | perfect match = 100, documented weights, no-skill internships, case-insensitivity, missing GPA, availability, recommendation order |
| `tests/Feature/PlacementTest.php` | Placements | accept→placement, shortlist/reject, slot limits, one active placement, cross-company denial, admin-only creation |
| `tests/Feature/EvaluationTest.php` | Evaluations | supervisor/company submit, authorization, 0–100 validation, update-existing, student notification |
| `tests/Feature/AnnouncementTest.php` | Announcements | guest blocked, authenticated read, admin-only posting, active-user notifications |
| `tests/Feature/NotificationTest.php` | Notifications | ownership, mark-one-read, mark-all-read, cross-user denial |
| `tests/Unit/ExampleTest.php` | Baseline | framework sanity check |

---

## 3. Coverage Matrix (Requirement → Test)

| Requirement | Covered by |
|---|---|
| Role-based login/redirect (FR-1, FR-2) | AuthenticationTest |
| Active-only access (FR-3) | AuthenticationTest |
| Company approval (FR-4) | AuthenticationTest |
| One application per internship (FR-27) | ApplicationTest |
| Deadline / closed enforcement (FR-29) | ApplicationTest |
| Active-placement blocks apply (FR-5, FR-28) | ApplicationTest, PlacementTest |
| Withdrawal ownership/status (FR-8) | ApplicationTest |
| Weighted matching (Matching) | MatchingServiceTest |
| Slot limits (FR-30) | PlacementTest |
| Accept → placement + notify (FR-13) | PlacementTest |
| Cross-company isolation (FR-11) | PlacementTest |
| Evaluation authorization/validation (FR-14, FR-17) | EvaluationTest |
| Announcement visibility/roles (FR-23) | AnnouncementTest |
| Notification ownership (FR-31) | NotificationTest |

---

## 4. Writing New Tests

- Extend `Tests\TestCase` and use the `RefreshDatabase` trait.
- Build fixtures with `User::create([...])`, `Student::create([...])`, etc.
- Use `firstOrCreate` for shared company/user fixtures to avoid unique collisions.
- Assert with `assertRedirect`, `assertSessionHas`, `assertDatabaseHas`, `assertForbidden`.
- Keep each test focused on a single behaviour with a descriptive `test_...` name.

Example:

```php
public function test_student_cannot_apply_after_the_deadline(): void
{
    $student = $this->makeStudent();
    $internship = $this->makeInternship(['deadline' => now()->subDay()->toDateString()]);

    $this->actingAs($student->user)
        ->post(route('student.internship.apply', $internship))
        ->assertSessionHas('error');

    $this->assertDatabaseCount('applications', 0);
}
```

---

## 5. Continuous Integration (optional)

A ready-to-use GitHub Actions workflow is described in the README. It spins up a MySQL service, installs dependencies, migrates, and runs `php artisan test` on every push and pull request.