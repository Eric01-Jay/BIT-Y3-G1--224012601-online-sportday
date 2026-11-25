# Deployment

1. **Document root = `public/`** (Apache: `DocumentRoot …/public`, `AllowOverride All` so `.htaccess` rewrites to `index.php`; Nginx: `try_files $uri /index.php?$query_string;`).
2. Create DB + user, run `database/schema.sql` then `database/seed.sql` (remove demo users / change passwords in production).
3. Set environment variables `DB_HOST DB_PORT DB_NAME DB_USER DB_PASS` (see `.env.example`).
4. `chmod 775 logs/` so the web user can write `app.log`; `logs/` is outside `public/`.
5. Production `php.ini`: `display_errors=Off`, `log_errors=On`, `session.cookie_secure=1` behind HTTPS.
6. Smoke test: `BASE=https://your-host bash tests/smoke.sh` (**only on a throw-away database** — it creates and deletes rows and expects the seed data).

**XAMPP / sub-folder:** copy the project into `htdocs/` and open `http://localhost/<folder>/`. The root `.htaccess` forwards everything to `public/`, and `Url::base()` prefixes links/redirects/API calls with `/<folder>`. Test it with `BASE=http://localhost/<folder> bash tests/smoke.sh`.

**Local dev:** `php -S 0.0.0.0:8000 -t public public/index.php`
