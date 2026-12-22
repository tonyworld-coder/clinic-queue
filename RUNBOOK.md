# Clinic Queue Runbook

## When to use
When display is not updating, staff cannot login, queue is stuck, or app shows error.
Who: clinic staff first, junior dev if steps fail.

## Normal operation
1. Start server: php artisan serve
2. Patient page: http://127.0.0.1:8000
3. Display: http://127.0.0.1:8000/display
4. Staff login: http://127.0.0.1:8000/login password clinic123 (demo)
5. Start of day: login, Reset Queue, confirm next ticket is 1
6. During clinic: Call Next for each patient
7. End of day: logout

## Incident 1: Display not updating
Symptoms: Now Serving number does not change.
1. Wait 5 seconds, display auto-refreshes
2. Refresh browser Ctrl+R
3. Check server terminal is still running
4. If stopped, run php artisan serve again
Verify: take a ticket, Call Next, display changes.
If fails: escalate, do not reset queue.

## Incident 2: Staff locked out
Symptoms: login redirects back, or admin opens login page.
1. Check password clinic123, caps lock off
2. Logout, then login again
3. Clear browser cookies for 127.0.0.1
Note: demo password is hardcoded in routes/web.php. Production must use hashed password in database.
Verify: /admin opens after login.
If fails: escalate to dev.

## Incident 3: Queue stuck
Symptoms: same number serving, Call Next does nothing.
1. Check there is a waiting ticket, take a test ticket
2. Click Call Next once, wait
3. Status flow is waiting -> serving -> done, only one serving
Verify: serving number changes, old ticket is done.
If fails: do not reset during clinic unless prof/supervisor approves. Escalate.

## Incident 4: App shows 500 error
1. Stop server Ctrl+C, start again php artisan serve
2. Run php artisan migrate
3. Run php artisan config:clear
Verify: home page and /display load.
If fails: screenshot error, escalate.

## What I practiced today
Created incident runbook with Codex assistance, Codex file creation stalled, created file manually, tested display restart procedure.