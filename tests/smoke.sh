#!/usr/bin/env bash
# End-to-end test suite for SSDS. Usage: BASE=http://127.0.0.1:8000 bash tests/smoke.sh
# Requires: curl, a running app, freshly seeded DB (schema.sql + seed.sql), and mysql CLI for DB assertions.
BASE=${BASE:-http://127.0.0.1:8000}
DBQ=${DBQ:-"mysql -uroot sports_day -N -e"}
J=$(mktemp -d); PASS=0; FAIL=0
ok()   { echo "  PASS  $1"; PASS=$((PASS+1)); }
bad()  { echo "  FAIL  $1  ($2)"; FAIL=$((FAIL+1)); }
check(){ if [ "$2" = "$3" ]; then ok "$1"; else bad "$1" "expected [$3] got [$2]"; fi; }
has()  { if grep -q -- "$3" <<<"$2"; then ok "$1"; else bad "$1" "missing: $3 ; got: $(echo "$2" | tr -s " \n" " " | head -c 220)"; fi; }
hasnt(){ if grep -q -- "$3" <<<"$2"; then bad "$1" "unexpected: $3"; else ok "$1"; fi; }
code() { curl -s -o /dev/null -w "%{http_code}" "$@"; }
tok()  { curl -s -b "$1" -c "$1" "$BASE/${2:-}" | grep -o 'name="csrf-token" content="[^"]*"' | head -1 | sed 's/.*content="//;s/"//'; }
login(){ local jar=$1; local t; t=$(tok $jar login.php); curl -s -o /dev/null -b $jar -c $jar -d "_csrf=$t&login=$2&password=$3" $BASE/process-login.php; }
# follow redirect once and return body (flash messages are shown on the next page)
post() { local jar=$1 path=$2; shift 2; curl -s -L -b $jar -c $jar "$@" $BASE/$path; }

echo "== Seeded-state sanity"
BODY=$(curl -s $BASE/)
has "T01 Home loads with seeded counters"          "$BODY" 'data-stat="registrations">8<'

echo "== Authentication"
check "T02 Guest is redirected from /events.php"   "$(code $BASE/events.php)" 303
A=$J/admin; S=$J/student; O=$J/org
T=$(tok $A login.php)
R=$(post $A process-login.php -d "_csrf=$T&login=admin&password=WrongPass1")
has  "T03 Wrong password is rejected"              "$R" 'Invalid username/email or password'
login $A admin 'Admin@123'
check "T04 Admin login works (reaches /users.php)" "$(code -b $A $BASE/users.php)" 200
T=$(tok $S signup.php)
R=$(post $S process-signup.php -d "_csrf=$T&username=ab&email=bad&role=student&password=short&password_confirm=short")
has  "T05 Sign-up with invalid data is rejected"   "$R" 'Password must be at least 8'
T=$(tok $S signup.php)
R=$(post $S process-signup.php -d "_csrf=$T&username=newstudent&email=ns@test.rw&role=student&password=Passw0rdX&password_confirm=Passw0rdX")
has  "T06 Valid sign-up creates account + logs in" "$R" 'Account created'
check "T06b Password stored hashed (bcrypt/argon)" "$($DBQ "SELECT password_hash LIKE '\$2y\$%' OR password_hash LIKE '\$argon2%' FROM users WHERE username='newstudent'")" 1
T=$(tok $J/x signup.php)
R=$(post $J/x process-signup.php -d "_csrf=$T&username=newstudent&email=other@test.rw&role=student&password=Passw0rdX&password_confirm=Passw0rdX")
has  "T07 Duplicate username is rejected"          "$R" 'already taken'

T=$(tok $J/y signup.php)
R=$(post $J/y process-signup.php -d "_csrf=$T&username=hacker&email=h@x.rw&role=admin&password=Passw0rdX&password_confirm=Passw0rdX")
has  "T07b Sign-up cannot self-assign the admin role" "$R" 'Choose Student or Organizer'
check "T07c No privileged account was created"     "$($DBQ "SELECT COUNT(*) FROM users WHERE username='hacker'")" 0

echo "== Authorization"
check "T08 Student gets 403 on /users.php"         "$(code -b $S $BASE/users.php)" 403
check "T09 Student gets 403 on /school-form.php"   "$(code -b $S $BASE/school-form.php)" 403

echo "== Registrations (CRUD + rules)"
T=$(tok $S registration-form.php)
R=$(post $S registration-save.php -d "_csrf=$T&event_id=1&student_name=Test+Runner&class_name=S2A&race_category=100m&status=Confirmed")
has  "T10 Student registers (happy path)"          "$R" 'Registration submitted'
check "T11 Student cannot self-confirm (forced Pending)" "$($DBQ "SELECT status FROM registrations WHERE student_name='Test Runner'")" Pending
T=$(tok $S registration-form.php)
R=$(post $S registration-save.php -d "_csrf=$T&event_id=1&student_name=Test+Runner&class_name=S2A&race_category=100m")
has  "T12 Duplicate registration is rejected"      "$R" 'already registered'
R=$(post $S registration-save.php -d "_csrf=$T&event_id=1&student_name=Xy&class_name=&race_category=Swimming")
has  "T13 Invalid registration fields rejected"    "$R" 'valid race category'
check "T14 Student cannot delete (403)"            "$(code -b $S -d "_csrf=$T&id=1" $BASE/registration-delete.php)" 403
RID=$($DBQ "SELECT reg_id FROM registrations WHERE student_name='Test Runner'")
T=$(tok $A registrations.php)
R=$(post $A registration-save.php -d "_csrf=$T&id=$RID&event_id=1&student_name=Test+Runner&class_name=S2A&race_category=100m&status=Confirmed")
has  "T15 Organizer/admin edits + confirms (UPDATE)" "$R" 'Registration updated'
check "T15b Status now Confirmed in DB"            "$($DBQ "SELECT status FROM registrations WHERE reg_id=$RID")" Confirmed
R=$(post $A registration-delete.php -d "_csrf=$T&id=$RID")
has  "T16 Admin deletes registration (DELETE)"     "$R" 'Registration deleted'

echo "== Schools & events"
T=$(tok $A school-form.php)
R=$(post $A school-save.php -d "_csrf=$T&name=Test+School&location=Musanze&contact_email=not-an-email")
has  "T17 School with invalid email rejected"      "$R" 'valid contact email'
R=$(post $A school-save.php -d "_csrf=$T&name=Test+School&location=Musanze&contact_email=t@school.rw")
has  "T18 School created (CREATE)"                 "$R" 'School created'
SID=$($DBQ "SELECT school_id FROM schools WHERE name='Test School'")
R=$(post $A event-save.php -d "_csrf=$T&school_id=$SID&title=Test+Meet&event_date=2026-02-30&venue=Track")
has  "T19 Event with impossible date rejected"     "$R" 'valid date'
R=$(post $A event-save.php -d "_csrf=$T&school_id=$SID&title=Test+Meet&event_date=2027-03-01&venue=Main+Track")
has  "T20 Event created (CREATE)"                  "$R" 'Event created'
EID=$($DBQ "SELECT event_id FROM events WHERE title='Test Meet'")
R=$(post $A school-delete.php -d "_csrf=$T&id=$SID")
has  "T21 School with events cannot be deleted (FK RESTRICT)" "$R" 'still has events'
post $A registration-save.php -d "_csrf=$T&event_id=$EID&student_name=Cascade+Kid&class_name=P6&race_category=Relay&status=Pending" >/dev/null
R=$(post $A event-delete.php -d "_csrf=$T&id=$EID")
has  "T22 Event deleted (DELETE)"                  "$R" 'Event deleted'
check "T22b Its registrations cascaded away"       "$($DBQ "SELECT COUNT(*) FROM registrations WHERE student_name='Cascade Kid'")" 0
R=$(post $A school-delete.php -d "_csrf=$T&id=$SID")
has  "T23 Empty school deleted"                    "$R" 'School deleted'

echo "== Security"
check "T24 POST without CSRF token => 419"         "$(code -b $A -d 'id=1' $BASE/registration-delete.php)" 419
check "T25 GET on delete route => 303, no delete"  "$(code -b $A "$BASE/event-delete.php?id=1")" 303
check "T25b Event 1 still exists"                  "$($DBQ "SELECT COUNT(*) FROM events WHERE event_id=1")" 1
T=$(tok $A registration-form.php)
post $A registration-save.php -d "_csrf=$T&event_id=1&student_name=%3Cscript%3Ealert(1)%3C%2Fscript%3E&class_name=S1&race_category=200m" >/dev/null
BODY=$(curl -s -b $A "$BASE/registrations.php?q=script")
has  "T26 XSS payload is escaped in HTML"          "$BODY" '&lt;script&gt;alert(1)&lt;/script&gt;'
hasnt "T26b No raw <script>alert in page"          "$BODY" '<script>alert(1)'
BODY=$(curl -s -b $A -G --data-urlencode "q=' OR 1=1 -- " $BASE/registrations.php)
has  "T27 SQL-injection in search returns 0 rows"  "$BODY" 'Showing <strong id="reg-count">0</strong>'
check "T28 Admin cannot delete own account"        "$(post $A user-delete.php -d "_csrf=$(tok $A users.php)&id=1" | grep -c 'cannot delete your own')" 1

echo "== JSON API"
check "T29 API requires login (401)"               "$(code $BASE/api/registrations)" 401
BODY=$(curl -s -b $A "$BASE/api/registrations?status=Confirmed")
has  "T30 Live-search API returns JSON envelope"   "$BODY" '"ok":true'
check "T31 API create without CSRF header => 419"  "$(code -b $A -X POST -H 'Content-Type: application/json' -d '{}' $BASE/api/registrations/create)" 419
T=$(tok $A registrations.php)
BODY=$(curl -s -b $A -X POST -H "X-CSRF-Token: $T" -H 'Content-Type: application/json' -d '{}' $BASE/api/registrations/create)
has  "T32 API create with empty body => 422 errors" "$BODY" '"errors"'
BODY=$(curl -s -b $A -X POST -H "X-CSRF-Token: $T" -H 'Content-Type: application/json' -d '{"event_id":2,"student_name":"Api Kid","class_name":"S1","race_category":"800m"}' $BASE/api/registrations/create)
has  "T33 API create valid => ok + id"             "$BODY" '"id"'
AID=$($DBQ "SELECT reg_id FROM registrations WHERE student_name='Api Kid'")
BODY=$(curl -s -b $A -X POST -H "X-CSRF-Token: $T" -H 'Content-Type: application/json' -d "{\"id\":$AID,\"status\":\"Confirmed\"}" $BASE/api/registrations/status)
has  "T34 API status change"                       "$BODY" '"Confirmed"'
BODY=$(curl -s -b $A -X POST -H "X-CSRF-Token: $T" -H 'Content-Type: application/json' -d "{\"id\":$AID}" $BASE/api/registrations/delete)
has  "T35 API delete"                              "$BODY" '"ok":true'
check "T36 Student API delete is forbidden (403)"  "$(code -b $S -X POST -H "X-CSRF-Token: $(tok $S registrations.php)" -H 'Content-Type: application/json' -d '{"id":1}' $BASE/api/registrations/delete)" 403
check "T37 Unknown route => 404"                   "$(code $BASE/does-not-exist)" 404

echo; echo "RESULT: $PASS passed, $FAIL failed"; rm -rf $J; [ $FAIL -eq 0 ]
