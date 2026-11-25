# Architecture

```
Browser ──► public/index.php (front controller + router)
              │  ErrorHandler · Security headers · session (HttpOnly, SameSite)
              ▼
          Controller  (Auth guard → CSRF check → read input)
              │
              ▼
          Service     (Validator rules · AuthService register/login)
              │
              ▼
          Model       (PDO prepared statements only)
              │
              ▼
          MySQL ◄──── rows ───► View (HTML, every value through View::e()) ──► Browser
```

**Why this layout.** It is the Day 8 structure from the SPMS series: views contain no SQL, models contain no HTML, validators are independently callable, controllers only coordinate. The JSON API (Day 9) reuses the *same* models and validator as the HTML pages, so rules cannot drift between the two paths.

**Request lifecycle (example: student registers).**
`POST /registration-save.php` → `Auth::require()` (must be logged in) → `Csrf::require()` → `Validator::registration()` → duplicate check → `Registration::create()` → flash message → `303` redirect to `/registrations.php` (Post-Redirect-Get, so refresh never double-submits).

**Progressive enhancement.** Every list page works as a normal server-rendered GET form. JavaScript (`registrations-live.js`, `events-live.js`) then upgrades it to live search via `fetch()`; delete and status change become async. If JS or the API fails, the error shows in `#async-status` and the plain forms still work.
