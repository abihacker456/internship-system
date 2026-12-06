# 3. Deployment Guide (Fly.io — Free Tier)

This guide deploys the system to a **free Fly.io** production environment: a Linux VM running the containerised Laravel app, plus a separate MySQL 8 Machine with a 3 GB persistent volume. HTTPS and a `*.fly.dev` hostname are provided automatically.

**Live demo:** `https://internship-system.fly.dev`

---

## 1. Architecture

```text
                 ┌────────────────────────────┐
   HTTPS  ──────▶│  internship-system (app)    │  PHP 8.2 + Nginx :8080
  fly.dev        │  Dockerfile, fly.toml       │
                 └─────────────┬──────────────┘
                               │ private 6PN network
                 ┌─────────────▼──────────────┐
                 │  internship-system-db       │  MySQL 8 :3306
                 │  volume: mysql_data (3 GB)  │
                 └────────────────────────────┘
```

- **App Machine:** `shared-cpu-1x`, 1 GB RAM, region `ord`.
- **DB Machine:** `shared-cpu-1x`, 512 MB RAM, region `ord`.
- **Volume:** `mysql_data`, 3 GB, encrypted, snapshot retention 5.

---

## 2. Prerequisites
- A Fly.io account (free) and the Fly CLI on `PATH`.
- The repository cloned locally.

```powershell
iwr https://fly.io/install.ps1 -useb | iex
# restart PowerShell, then:
fly auth login
```

---

## 3. Create the Database (one-time)

```powershell
# Create a dedicated app for MySQL
fly apps create internship-system-db

# Create a 3 GB persistent volume
fly volumes create mysql_data --size 3 --region ord --app internship-system-db

# Launch MySQL 8 on the volume
fly machine run --app internship-system-db --region ord --vm-memory 512mb `
  --vm-cpu-kind shared --vm-cpus 1 `
  --volume mysql_data:/var/lib/mysql `
  --port 3306:3306 `
  -e MYSQL_ROOT_PASSWORD=RootPass123! `
  -e MYSQL_DATABASE=internship_system `
  -e MYSQL_USER=laravel `
  -e MYSQL_PASSWORD=LaravelPass123! `
  docker.io/library/mysql:8.0
```

> **Credentials used above** (change for real deployments):
> - user `laravel`, password `LaravelPass123!`
> - database `internship_system`

---

## 4. Configure & Deploy the App

```powershell
cd internship-system

# App-level secrets (APP_KEY is generated during the image build)
fly secrets set `
  DB_CONNECTION=mysql `
  DB_HOST=internship-system-db.internal `
  DB_PORT=3306 `
  DB_DATABASE=internship_system `
  DB_USERNAME=laravel `
  DB_PASSWORD=LaravelPass123! `
  APP_URL=https://internship-system.fly.dev `
  --app internship-system

# Build the image and deploy
fly deploy --app internship-system
```

On first boot the container entrypoint (`docker/start.sh`):

1. Waits for MySQL to accept connections.
2. Runs `php artisan migrate --force`.
3. Seeds demo data when `SEED_ON_DEPLOY=true`.
4. Starts PHP-FPM, then Nginx.

To seed on a fresh deploy:

```powershell
fly secrets set SEED_ON_DEPLOY=true --app internship-system
fly deploy --app internship-system
```

---

## 5. Verify

```powershell
fly status --app internship-system
fly logs --app internship-system --no-tail
```

Health endpoint:

```text
https://internship-system.fly.dev/health   →   {"status":"ok", ...}
```

---

## 6. Demo Accounts (seeded)

All passwords are `password`.

| Role | Email |
|---|---|
| Admin | `admin@test.com` |
| Students | `student1@test.com` … `student20@test.com` |
| Companies | `company1@test.com` … `company10@test.com` |
| Supervisors | `supervisor1@test.com` … `supervisor4@test.com` |
| Pending company | `pending.company@test.com` (approve it from the admin area) |

---

## 7. Environment Variables (reference)

| Variable | Purpose |
|---|---|
| `APP_ENV`, `APP_DEBUG`, `APP_URL` | Laravel runtime |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | MySQL connection |
| `LOG_CHANNEL=stderr` | Logs to container stdout |
| `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync` | No external services |
| `SEED_ON_DEPLOY` | Run seeders on boot (set to `true` once) |

---

## 8. Free-Tier Limits & Notes

| Resource | Free allowance |
|---|---|
| Shared VMs | 3 × shared-cpu-1x |
| Persistent volume | 3 GB |
| Outbound bandwidth | 160 GB / month |

- Machines **auto-stop** when idle and **auto-start** on the next request (cold start ≈ a few seconds).
- The **trial** plan may stop machines after ~5 minutes until a payment method is added; the configuration is otherwise production-ready.
- `auto_stop_machines = 'stop'` and `min_machines_running = 0` keep costs at zero.

---

## 9. Operations Cheatsheet

```powershell
# Start / stop the app machine
fly machine start <APP_MACHINE_ID> --app internship-system
fly machine stop  <APP_MACHINE_ID> --app internship-system

# Scale / inspect
fly status --app internship-system
fly machine list --app internship-system

# Open a shell (needs the SSH agent running)
fly ssh console --app internship-system -C "php artisan migrate:status"

# Tail logs
fly logs --app internship-system
```

---

## 10. Troubleshooting

| Symptom | Fix |
|---|---|
| `lookup api.machines.dev: no such host` | Local DNS/network issue — flush DNS (`Clear-DnsClientCache`) or switch networks, then retry |
| Health check failing at boot | The check has a 60 s grace period; PHP-FPM must be ready — watch `fly logs` |
| `php-fpm8.2: not found` | Fixed — the image uses `php-fpm` (Alpine binary name) |
| App 502 / machine stopped | `fly machine start <id> --app internship-system` |
| DB connection refused | Ensure the DB Machine is started and `DB_HOST=internship-system-db.internal` |
| Re-seed data | `fly secrets set SEED_ON_DEPLOY=true` then redeploy |

---

## 11. Alternative: Cloudflare Tunnel (local, zero-cost)

To expose a **local** XAMPP/`artisan serve` instance with a stable HTTPS URL instead of Fly:

```powershell
winget install Cloudflare.cloudflared
cloudflared tunnel login
cloudflared tunnel create internship-tunnel
cloudflared tunnel route dns internship-tunnel yourname.pages.dev
cloudflared tunnel run --url http://127.0.0.1:8000 internship-tunnel
```