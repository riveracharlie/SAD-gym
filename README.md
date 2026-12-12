# SAD-System: Gym Membership System

A gym membership system built with PHP, PostgreSQL and Bootstrap, run with Docker.

**Features**

- Staff and admin login with separate access
- Add, edit and search members
- Record membership payments (cash or online) with a confirmation step
- Edit plan prices (admin)
- Check-in kiosk where members log in and out by name
- Dashboards, payment list, member check-in history and staff history

## What you need

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (installed and running)
- Git
- Optional: [pgAdmin](https://www.pgadmin.org/) to look at the database

You do **not** need to install PHP or PostgreSQL. Docker provides both.

## Setup

1. Get the code:

   ```
   git clone https://github.com/riveracharlie/SAD-gym.git
   cd SAD-gym
   ```

2. Open Docker Desktop and wait until it says the engine is running.

3. Start everything:

   ```
   docker compose up --build
   ```

   The first start creates the database and runs every file in the `database` folder in number order (01, 02, 03 ...). Leave this terminal open while you use the system.

4. Open the system in your browser:

   | Page | Address |
   |---|---|
   | Log in | http://localhost:8080/login.php |
   | Check-in kiosk | http://localhost:8080/kiosk.php |

## Default logins

| Role | Username | Password |
|---|---|---|
| Admin | `superadmin` | `admin123` |
| Staff | `staff1` | `staff123` |

**Change these before using the system for real.** They are written in `database/02_seed_basics.sql`, so anyone who has the code knows them. Passwords are stored scrambled in the database after the first login. To add more staff, log in as admin and open **Staffs**.

## Using the system

- **Admin:** dashboard, members (view and edit), activities, payments, staffs (add staff, reset passwords, login history) and plans (edit prices).
- **Staff:** dashboard (with members expiring in the next 7 days), members (add, edit, record payments from a member's profile), activities and payments.
- **Kiosk:** the member types their name, then taps Log-in or Log-out. A member with no active plan cannot log in.

A member gets a plan and an expiry date when a payment is recorded. Paying again before the plan ends counts as a renewal and continues from the old expiry date.

## Look at the database (optional)

In pgAdmin, register a new server with:

| Setting | Value |
|---|---|
| Host | `localhost` |
| Port | `5433` |
| Maintenance database | `gym_db` |
| Username | `gym_admin` |
| Password | `gym_admin_pass` |

Then open **Databases > gym_db > Schemas > public > Tables**. pgAdmin does not refresh by itself, so use the refresh button after making changes in the system.

## Project structure

```
SAD-gym/
  backend/          PHP database connection (config) and JSON API (api)
  database/         SQL files, run in order on the first start
  frontend/
    admin/          admin pages
    staff/          staff pages
    actions/        files that save forms (members, payments, staff, plans, kiosk)
    includes/       shared header, footer, login check
    assets/         CSS, JavaScript, images
    login.php, logout.php, kiosk.php, kiosk-welcome.php
  docker-compose.yml
```

## Everyday commands

| What | Command |
|---|---|
| Start | `docker compose up` |
| Start and rebuild | `docker compose up --build` |
| Stop | press `Ctrl + C` in the terminal, or run `docker compose down` |
| Reset the database to the starting data | `docker compose down -v`, then `docker compose up --build` |

`docker compose down -v` **deletes all members, payments and staff you entered.** The database SQL files only run on a brand-new database, so use it after pulling changes to the `database` folder (only before you have real data).

## Troubleshooting

- **"Failed to connect to the docker API":** Docker Desktop is not running. Open it and wait for it to start.
- **404 Not Found:** use `http://localhost:8080/...`, not a Live Server address such as `127.0.0.1:5500`.
- **"Port is already in use":** another program uses port 8080 or 5433. Change the left-hand number in `docker-compose.yml` (for example `"8081:80"`).
- **A change doesn't show up:** press `Ctrl + F5` in the browser.
- **Too many redirects:** clear the site's cookies, or open `http://localhost:8080/logout.php`.

## Before using this for real

This project is set up for learning and local use. Before putting it online:

- Change the default admin and staff passwords.
- Move the database passwords out of `docker-compose.yml` and `backend/config/db.php` into a private `.env` file (already ignored by git).
- Make the website connect with a limited database account instead of `gym_admin`.
- Serve it over HTTPS.

## License

MIT. See the `LICENSE` file.