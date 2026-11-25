# 2–3 minute demo script

| Time | Do | Say |
|---|---|---|
| 0:00 | Open `/` | "Online School Sports Day System — counters come from SQL." |
| 0:15 | Sign up as a new **student** | "Passwords are hashed; invalid form shows client *and* server errors." Submit empty → errors. |
| 0:40 | Events page → type in search box | "Live search — Network tab shows `/api/events?q=`." |
| 0:55 | Register for a race; try the same race again | "Duplicate is blocked; student entry is forced to Pending." |
| 1:15 | Try opening `/users.php` as student | "403 — roles are enforced on the server." |
| 1:25 | Log out → log in as **organizer** | Registrations page: change a status via dropdown (async), then delete one (async, confirm). |
| 1:55 | Create a school, then an event; try deleting the school | "FK RESTRICT protects data; deleting an event cascades its entries." |
| 2:20 | Log in as **admin** → Users | Edit a role; try to delete yourself → blocked. |
| 2:40 | Terminal: `bash tests/smoke.sh` | "44 automated checks pass: CSRF 419, XSS escaped, SQL injection harmless." |
