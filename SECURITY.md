# Security Policy

## Supported Versions

| Version | Supported |
|---|---|
| 1.x (current) | Yes |
| < 1.0 | No |

## Reporting a Vulnerability

Please **do not open a public issue** for security problems.

Report vulnerabilities privately through GitHub:

1. Open the repository's **Security** tab.
2. Choose **Advisories → Report a vulnerability**.
3. Include the affected route or component, reproduction steps, impact, and any suggested fix.

You can expect an acknowledgement within 72 hours. Please allow time for a fix and a coordinated disclosure before publishing details.

## Scope

In scope:

- Authentication and session handling
- Role isolation and broken access control
- Ownership checks on applications, CVs, placements, and notifications
- File upload validation and private CV storage
- SQL injection, XSS, CSRF, and mass-assignment issues
- Sensitive data exposure (credentials, `.env`, logs)

Out of scope:

- Denial of service against the free-tier demo host
- Reports produced solely by automated scanners without a demonstrated impact
- Vulnerabilities in third-party services (report those upstream)

## Security Practices Used

- Passwords hashed with Laravel's `hashed` cast.
- CSRF tokens on all state-changing forms.
- Blade output escaping; no raw user input rendered with `{!! !!}`.
- Eloquent and parameter binding only.
- Server-side validation for every request.
- CV uploads restricted to PDF, 2 MB, random filenames, private disk.
- Role middleware plus per-record ownership checks.
- `Cache-Control: no-store` on authenticated responses.

## Credentials

The demo accounts and database passwords in the README and deployment guide are **for the public demo only**. Change every secret before using the application with real data, and never commit a populated `.env` file.
