# Security checklist

| Threat | Defence | Where |
|---|---|---|
| XSS | Every dynamic value printed through `View::e()` (`htmlspecialchars`, ENT_QUOTES, UTF-8); JS uses `escapeHtml()` before `innerHTML`; CSP `script-src 'self'; style-src 'self'` (no inline JS/CSS, so confirm dialogs use `data-confirm`) | Views, `api.js`, `Security.php` |
| SQL injection | PDO prepared statements only, `EMULATE_PREPARES=false`; every LIKE term is a bound parameter (one unique name per use) | `Models/*` |
| CSRF | Per-session random token (`random_bytes`), compared with `hash_equals`; hidden field on every form, `X-CSRF-Token` header on every `fetch` mutation; missing/bad token → **419** | `Csrf.php` |
| Weak/leaked passwords | `password_hash(PASSWORD_DEFAULT)` / `password_verify`; min 8 chars + letter + digit; hash never sent to views | `AuthService`, `Validator` |
| Session fixation / theft | `session_regenerate_id(true)` on login and logout; cookie `HttpOnly`, `SameSite=Lax`, `Secure` when HTTPS | `Auth`, `Security` |
| User enumeration | Same message for unknown user vs wrong password; a hash check always runs | `AuthService::attempt` |
| Privilege escalation | Roles checked server-side on every route (`Auth::require`) and API call; sign-up cannot choose `admin`; student entries forced to *Pending*; last admin cannot be demoted/deleted; admin cannot delete self | Controllers |
| Unsafe verbs | Create/update/delete only via POST; GET on a mutation route redirects (303) | Controllers |
| Information leak | `display_errors=0`; generic 500 page / JSON; real error logged to `logs/app.log`; failed logins logged | `ErrorHandler`, `Logger` |
| Clickjacking / sniffing | `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, CSP `frame-ancestors` | `Security::headers` |
| Input abuse | Server-side validation for every field (lengths, enums, real calendar date, email); client-side validation is only a convenience | `Validator` |

**Known limits (out of scope for Day 1–10):** no login rate-limiting/lockout, no password-reset email, no audit trail per registration owner (the brief's `registrations` table has no `user_id`).
