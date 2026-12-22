# Clinic Queue

A simple clinic queue system built with Laravel. Patients take a numbered ticket, staff call the next patient from an admin page, and the queue is stored in a database.

## Features

- Take a Number: patient gets the next ticket number automatically
- Tickets are saved in the database and count up: 1, 2, 3...
- Admin page for staff: shows Now Serving and how many people are waiting
- Call Next button: marks the current patient as done and calls the next waiting number
- Clean, mobile-friendly UI for patients and staff
- Waiting room display: huge Now Serving number, auto-refreshes every 5 seconds
- Reset Queue: staff can clear all tickets and restart numbering at 1 for a new day, with confirmation popup
- Staff login: admin, call next and reset are protected by password, with logout

## How It Works

1. Patient opens the home page and clicks Take a Number
2. System creates a ticket with status `waiting`
3. Staff opens Admin and clicks Call Next
4. Current ticket becomes `done`, next waiting ticket becomes `serving`

Ticket statuses: `waiting` -> `serving` -> `done`

## Pages

| Page | URL | Who uses it |
| --- | --- | --- |
| Home | `/` | Patient |
| Ticket | `/ticket` | Patient |
| Admin | `/admin` | Staff |
| Display | `/display` | Waiting room |
| Staff Login | `/login` | Staff enter password to access admin. Demo password: `clinic123` |

## Tech Stack

- Laravel (PHP)
- Blade templates
- SQLite / MySQL database
- HTML and CSS

## Run Locally

```bash
composer install
php artisan migrate
php artisan serve
```

Then open `http://127.0.0.1:8000`

## Runbook

### Start of day
1. Open `/display` on the waiting room screen
2. Staff logs in at `/login`
3. Click Reset Queue and confirm, numbering restarts at 1
4. Patients take numbers from the home page `/`

### During clinic
1. Staff clicks Call Next when the doctor is ready
2. Current ticket becomes `done`, next waiting ticket becomes `serving`
3. Waiting room display updates automatically every 5 seconds

### End of day
1. Staff clicks Logout
2. Admin page is protected again until next login


## Roadmap

- [x] Waiting room display screen with auto-refresh
- [x] Reset queue for a new day
- [x] Staff login

## Incident Runbook
See [RUNBOOK.md](RUNBOOK.md) for incidents: display not updating, staff locked out, queue stuck, and 500 error.