# Online School Sports Day System (SSDS)

| | |
|---|---|
| **Student** | NIYITANGA ERIC |
| **Reg. No.** | 224012601 |
| **Assignment No.** | 78 (Group 1) |
| **Repo name** | `BIT-Y3-G1-224012601-SportsDay` |
| **Stack** | Vanilla HTML5/CSS3/JS · PHP 8.0+ (MVC, PDO) · MySQL/MariaDB — no frameworks |

Schools organise sports-day **events**; **students** register for races; **organisers** confirm, edit or cancel entries; **admins** manage everything including users.
Built with the architecture taught in Day 1–10 of the SPMS tutorial (front controller → controller → service → model → view, PRG, CSRF, JSON API).

## The 4 entities

| Entity | Key attributes |
|---|---|
| `users` | user_id (PK), username, email, password_hash, role, created_at |
| `schools` | school_id (PK), name, location, contact_email |
| `events` | event_id (PK), **school_id (FK)**, title, event_date, venue |
| `registrations` | reg_id (PK), **event_id (FK)**, student_name, class_name, race_category, status |

`schools 1 ──< events 1 ──< registrations` (see `docs/DATABASE.md`).

## Features

* Registration + login with `password_hash()` / `password_verify()`, session fixation protection, three roles (**admin / organizer / student**).
* **Full CRUD on all 4 entities** (users: admin-only; schools & events: admin/organizer; registrations: students create, staff edit/delete).
* **JSON API + Fetch**: live search for events and registrations, async status change, async delete, live dashboard counters. Every feature has a plain-HTML fallback.
* Security: `htmlspecialchars()` on all output, CSRF token on every mutation (forms + API header), server-side validation, prepared statements (`EMULATE_PREPARES=false`), POST-only mutations, strict CSP (no inline JS/CSS), generic error pages + logging.
* Responsive layout (CSS grid/flex, scrollable tables on phones).

## Requirements

* PHP **8.0+** with extensions `pdo_mysql` and `mbstring` (both enabled by default in XAMPP/WAMP/Laragon)
* MySQL 5.7+/8.x or MariaDB 10.4+

## Setup (5 steps)

```bash
# 1. Get the code
git clone https://github.com/<your-username>/BIT-Y3-G1-224012601-SportsDay.git
cd BIT-Y3-G1-224012601-SportsDay

# 2. Create the database + tables + sample data
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql

# 3. (Recommended) create a dedicated DB user instead of using root
mysql -u root -p -e "CREATE USER 'ssds'@'localhost' IDENTIFIED BY 'ssds_pass';
                     GRANT ALL ON sports_day.* TO 'ssds'@'localhost'; FLUSH PRIVILEGES;"

# 4. Tell the app how to connect (env vars; defaults: 127.0.0.1 / sports_day / root / empty)
export DB_HOST=127.0.0.1 DB_PORT=3306 DB_NAME=sports_day DB_USER=ssds DB_PASS=ssds_pass
#   Windows PowerShell:  $env:DB_USER="ssds"; $env:DB_PASS="ssds_pass"
#   XAMPP default (root, no password) needs no variables at all.
#   Or copy .env.example to .env and edit it (works with XAMPP too, no environment needed).

# 5. Run
php -S 0.0.0.0:8000 -t public public/index.php
```

Open **http://localhost:8000/**. Always use the URL — opening `.php` files from disk shows source.

### Alternative: XAMPP (just copy the folder into `htdocs`)

1. Copy the whole project folder into `C:\xampp\htdocs\` (e.g. `htdocs\BIT-Y3-G1-224012601-SportsDay`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. In phpMyAdmin → **Import**, run `database/schema.sql`, then `database/seed.sql`.
4. Browse to **http://localhost/BIT-Y3-G1-224012601-SportsDay/** — no virtual host or config changes needed.

The root `.htaccess` sends every request into `public/` (so `src/`, `database/`, `logs/` stay private), and
`src/Support/Url.php` adds the sub-folder prefix to every link, redirect and API call. This needs XAMPP's
defaults: `mod_rewrite` enabled and `AllowOverride All` for `htdocs`.

### Database credentials (demo data)

| Item | Value |
|---|---|
| Database | `sports_day` |
| DB user (recommended) | `ssds` / `ssds_pass` (or `root` with empty password on XAMPP) |

### Demo logins (from `seed.sql`)

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `Admin@123` |
| Organizer | `organizer` | `Organizer@123` |
| Student | `student` | `Student@123` |

## Routes

| Route | Method | Who | Purpose |
|---|---|---|---|
| `/` | GET | everyone | Dashboard (counters from SQL + upcoming events) |
| `/signup.php` · `/process-signup.php` | GET · POST | guests | Create account (student/organizer) |
| `/login.php` · `/process-login.php` · `/logout.php` | GET · POST · POST | all | Authentication |
| `/schools.php` · `/school-show.php?id=` | GET | logged in | List + search · detail |
| `/school-form.php[?id=]` · `/school-save.php` · `/school-delete.php` | GET · POST · POST | admin, organizer | Create / update / delete |
| `/events.php` · `/event-show.php?id=` | GET | logged in | List + live search · detail with entries |
| `/event-form.php[?id=]` · `/event-save.php` · `/event-delete.php` | GET · POST · POST | admin, organizer | Create / update / delete |
| `/registrations.php` | GET | logged in | List + live search + filters |
| `/registration-form.php[?id=]` · `/registration-save.php` | GET · POST | logged in (edit: staff) | Student registers; staff edit |
| `/registration-delete.php` | POST | admin, organizer | Delete |
| `/users.php` · `/user-form.php[?id=]` · `/user-save.php` · `/user-delete.php` | GET · POST | admin | User CRUD |
| `/api/events?q=&school_id=` | GET | logged in | JSON live search |
| `/api/registrations?q=&status=&event_id=` | GET | logged in | JSON live search |
| `/api/registrations/create` · `/status` · `/delete` | POST | logged in · staff · staff | JSON mutations (CSRF header) |
| `/api/dashboard` | GET | everyone | JSON counters |

Full API contract: `docs/API.md`.

## Project structure

```
public/            document root (index.php front controller, assets/css, assets/js)
src/Config         Database (PDO)
src/Controllers    page controllers + Api/ JSON controllers
src/Models         User, School, Event, Registration  (all SQL lives here)
src/Services       Validator, AuthService
src/Support        Auth, Csrf, Flash, View, Response, Logger, ErrorHandler, Security
src/Views          layouts + one folder per entity
database/          schema.sql, seed.sql
docs/              ARCHITECTURE, DATABASE, API, SECURITY, DEPLOYMENT, TESTING, DEMO
tests/smoke.sh     44 automated end-to-end checks
logs/              app.log (gitignored)
```

## Testing & evidence

Automated suite (curl-based, needs a freshly seeded DB and running app):

```bash
bash tests/smoke.sh        # BASE=http://127.0.0.1:8000 by default
```

Result of the last run — **44 passed, 0 failed**. Full test plan (≥10 cases, happy + failure paths) is in `docs/TESTING.md`; raw output is reproduced there.

## Submission checklist

- [x] Source code, `schema.sql`, `seed.sql`, README, test plan
- [ ] Record the 2–3 minute demo (script in `docs/DEMO.md`)
- [ ] Push to GitHub repo `BIT-Y3-G1-224012601-SportsDay`, add **bemmy2005** as collaborator
- [ ] Submit repo URL + summary on the LMS
