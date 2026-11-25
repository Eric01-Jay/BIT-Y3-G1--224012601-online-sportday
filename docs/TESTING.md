# Test plan & evidence

Two layers: a **manual test plan** (run during the demo) and an **automated suite** `tests/smoke.sh` (44 checks) that proves the same behaviours with `curl`.

## Manual test plan (happy path + failure path)

| # | Type | Steps | Expected result |
|---|---|---|---|
| 1 | Happy | Open `/` | Dashboard shows 3 schools, 4 events, 8 registrations (seed data) |
| 2 | Failure | Guest opens `/events.php` | Redirected (303) to `/login.php` with "Please log in" |
| 3 | Failure | Log in as `admin` with a wrong password | Stays on login, generic "Invalid username/email or password" |
| 4 | Happy | Log in as `admin` / `Admin@123` | Welcome message; **Users** link visible |
| 5 | Failure | Sign up with username `ab`, email `bad`, password `short` | Client-side errors under fields; if JS bypassed, server returns the same errors |
| 6 | Happy | Sign up as a valid student | Account created, logged in, password stored as bcrypt hash |
| 7 | Failure | Sign up reusing an existing username | "That username is already taken." |
| 8 | Failure | Tamper sign-up form to `role=admin` | Rejected: "Choose Student or Organizer"; no account created |
| 9 | Failure | Student opens `/users.php` or `/school-form.php` | **403** page |
| 10 | Happy | Student registers for an event (race 100m) | "Registration submitted"; row is **Pending** even if Confirmed was posted |
| 11 | Failure | Same student registers for the same race again | "already registered for that race" |
| 12 | Failure | Registration with 2-char name, empty class, race `Swimming` | Validation errors; old values preserved |
| 13 | Happy | Organizer edits a registration and sets Confirmed | "Registration updated"; badge turns green |
| 14 | Happy | Organizer deletes a registration | Confirm dialog → row removed, flash message |
| 15 | Happy | Create school (valid) / event (valid) | "School created" / "Event created" |
| 16 | Failure | Create school with invalid email; event with date `2026-02-30` | Field errors shown |
| 17 | Failure | Delete a school that still has events | Blocked: "still has events" (FK RESTRICT) |
| 18 | Happy | Delete an event that has registrations | Event and its registrations removed (CASCADE) |
| 19 | Failure | POST a mutation without CSRF token (e.g. curl) | **419** "CSRF token invalid" |
| 20 | Failure | Open `/event-delete.php?id=1` via GET | 303 to `/events.php`; event still exists |
| 21 | Security | Register a student named `<script>alert(1)</script>` | Shown as text, no alert (escaped) |
| 22 | Security | Search `' OR 1=1 --` | 0 results, no error (prepared statements) |
| 23 | Happy | Type in registrations search box | Network tab shows `/api/registrations?q=…`; table updates without reload |
| 24 | Failure | Admin tries to delete own account / last admin | Blocked with message |
| 25 | Failure | `GET /api/registrations` while logged out | **401** JSON |
| 26 | Failure | `curl -X POST /api/registrations/create -d '{}'` with valid CSRF | **422** with per-field errors |

## Automated results

Command: `mysql … < database/schema.sql && mysql … < database/seed.sql && bash tests/smoke.sh`

```
== Seeded-state sanity
  PASS  T01 Home loads with seeded counters
== Authentication
  PASS  T02 Guest is redirected from /events.php
  PASS  T03 Wrong password is rejected
  PASS  T04 Admin login works (reaches /users.php)
  PASS  T05 Sign-up with invalid data is rejected
  PASS  T06 Valid sign-up creates account + logs in
  PASS  T06b Password stored hashed (bcrypt/argon)
  PASS  T07 Duplicate username is rejected
  PASS  T07b Sign-up cannot self-assign the admin role
  PASS  T07c No privileged account was created
== Authorization
  PASS  T08 Student gets 403 on /users.php
  PASS  T09 Student gets 403 on /school-form.php
== Registrations (CRUD + rules)
  PASS  T10 Student registers (happy path)
  PASS  T11 Student cannot self-confirm (forced Pending)
  PASS  T12 Duplicate registration is rejected
  PASS  T13 Invalid registration fields rejected
  PASS  T14 Student cannot delete (403)
  PASS  T15 Organizer/admin edits + confirms (UPDATE)
  PASS  T15b Status now Confirmed in DB
  PASS  T16 Admin deletes registration (DELETE)
== Schools & events
  PASS  T17 School with invalid email rejected
  PASS  T18 School created (CREATE)
  PASS  T19 Event with impossible date rejected
  PASS  T20 Event created (CREATE)
  PASS  T21 School with events cannot be deleted (FK RESTRICT)
  PASS  T22 Event deleted (DELETE)
  PASS  T22b Its registrations cascaded away
  PASS  T23 Empty school deleted
== Security
  PASS  T24 POST without CSRF token => 419
  PASS  T25 GET on delete route => 303, no delete
  PASS  T25b Event 1 still exists
  PASS  T26 XSS payload is escaped in HTML
  PASS  T26b No raw <script>alert in page
  PASS  T27 SQL-injection in search returns 0 rows
  PASS  T28 Admin cannot delete own account
== JSON API
  PASS  T29 API requires login (401)
  PASS  T30 Live-search API returns JSON envelope
  PASS  T31 API create without CSRF header => 419
  PASS  T32 API create with empty body => 422 errors
  PASS  T33 API create valid => ok + id
  PASS  T34 API status change
  PASS  T35 API delete
  PASS  T36 Student API delete is forbidden (403)
  PASS  T37 Unknown route => 404

RESULT: 44 passed, 0 failed
```
