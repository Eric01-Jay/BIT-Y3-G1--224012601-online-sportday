# JSON API

All responses use the envelope `{"ok": true, "data": …}` or `{"ok": false, "error": "…"}` / `{"ok": false, "errors": {field: msg}}`.
Authentication is the PHP session cookie. Mutations require the header `X-CSRF-Token` (value from `<meta name="csrf-token">`).

| Method | Path | Auth | Body | Success | Errors |
|---|---|---|---|---|---|
| GET | `/api/events?q=&school_id=` | login | — | 200 `{data:{events:[…]}}` | 401, 500 |
| GET | `/api/registrations?q=&status=&event_id=` | login | — | 200 `{data:{registrations:[…], can_manage}}` | 401, 500 |
| POST | `/api/registrations/create` | login | JSON `event_id, student_name, class_name, race_category[, status]` | 201 `{data:{id}}` (students are forced to *Pending*) | 401, 405, 419, 422 |
| POST | `/api/registrations/status` | admin/organizer | `{id, status}` | 200 `{data:{id,status}}` | 401, 403, 404, 419, 422 |
| POST | `/api/registrations/delete` | admin/organizer | `{id}` | 200 `{data:{id}}` | 401, 403, 419, 422 |
| GET | `/api/dashboard` | public | — | 200 `{data:{schools,events,registrations,confirmed,pending,cancelled}}` | 500 |

Examples
```bash
# live search (after logging in, cookie jar in cj.txt)
curl -b cj.txt "http://localhost:8000/api/registrations?q=alice&status=Confirmed"

# validation failure -> 422
curl -b cj.txt -X POST -H "X-CSRF-Token: $TOKEN" -H "Content-Type: application/json" \
     -d '{}' http://localhost:8000/api/registrations/create
```
