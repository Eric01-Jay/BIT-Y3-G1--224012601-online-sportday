# Database design

```
users                       (independent: authentication / roles)

schools 1 ───────< events 1 ───────< registrations
 school_id PK       event_id PK        reg_id PK
 name (UNIQUE)      school_id FK       event_id FK
 location           title              student_name
 contact_email      event_date         class_name
                    venue              race_category
                                       status ENUM('Pending','Confirmed','Cancelled')
```

| Table | PK | FKs | Constraints |
|---|---|---|---|
| users | user_id | — | `username` UNIQUE, `email` UNIQUE, `role` ENUM(admin, organizer, student) |
| schools | school_id | — | `name` UNIQUE |
| events | event_id | `school_id → schools` **ON DELETE RESTRICT** | index on `event_date` |
| registrations | reg_id | `event_id → events` **ON DELETE CASCADE** | UNIQUE(`event_id`, `student_name`, `race_category`) |

## Referential actions (deliberate)

* A **school with events cannot be deleted** (RESTRICT) — the app catches SQLSTATE 23000 and shows a friendly message.
* Deleting an **event deletes its registrations** (CASCADE) — entries are meaningless without their event; the confirm dialog says so.
* The composite UNIQUE key stops the same student registering twice for the same race at the same event (also checked in PHP for a clean message).

## Normalisation (3NF)

* **1NF** — every column is atomic; no repeating groups.
* **2NF** — all tables have single-column surrogate keys, so no partial dependencies.
* **3NF** — no non-key attribute depends on another non-key attribute: school details are stored once in `schools` (never copied into `events`), and event details once in `events` (never copied into `registrations`). The only exception is noted below.

**Honest note on `registrations`.** The assignment fixes four entities, so student identity (`student_name`, `class_name`) is stored directly on the registration. If a separate `students` table were allowed, `class_name` would move there to remove the student→class dependency. This is the one intentional trade-off, dictated by the brief.

## Seed data

3 users (one per role), 3 schools, 4 events, 8 registrations (mix of statuses) — enough to demo search, filters and every role.
