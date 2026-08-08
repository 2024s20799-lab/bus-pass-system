# CityLink BusPass — Online Bus Route Scheduling & Season Pass Management System

Group 45 — CS2001

## Tech stack
HTML, CSS, JavaScript, PHP (PDO/MySQLi via PDO), MySQL. QR codes are generated
client-side with the `qrcode.js` library (loaded from CDN) — no server extensions needed.

## Folder structure
```
bus-pass-system/
├── database.sql              <- import this first
├── config.php                <- DB connection (edit if your MySQL has a password)
├── index.php                 <- landing page
├── register.php               login.php               logout.php
├── css/style.css
├── includes/  (header.php, footer.php, auth.php)
├── citizen/   (dashboard, search_routes, apply_pass, pass_status, download_pass)
├── admin/     (dashboard, manage_routes, edit_route, manage_pricing, verify_passes)
└── uploads/id_documents/     <- uploaded ID documents are stored here
```

## Run it locally with XAMPP — step by step

1. **Install XAMPP** (if not already) from https://www.apachefriends.org and open the
   XAMPP Control Panel.

2. **Start Apache and MySQL** — click "Start" next to both `Apache` and `MySQL`
   in the Control Panel. Both rows should turn green.

3. **Copy the project folder into htdocs.**
   Copy the whole `bus-pass-system` folder into:
   - Windows: `C:\xampp\htdocs\`
   - macOS: `/Applications/XAMPP/htdocs/`
   - Linux: `/opt/lampp/htdocs/`

   So you end up with `htdocs/bus-pass-system/index.php`.

4. **Create the database.**
   Open `http://localhost/phpmyadmin` in your browser.
   - Click **Import** in the top menu.
   - Click **Choose File** and select `database.sql` from the project folder.
   - Click **Go**. This creates the `bus_pass_system` database, its 3 tables,
     a default admin account, and 5 sample bus routes.

5. **Check the DB config.**
   Open `config.php` — the defaults (`root` user, empty password) match a
   stock XAMPP install, so you usually don't need to change anything. If you
   set a MySQL root password yourself, update `$DB_PASS` in `config.php`.

6. **Make the uploads folder writable** (usually automatic on Windows/XAMPP;
   on macOS/Linux run `chmod -R 755 uploads/`).

7. **Open the site.**
   Go to `http://localhost/bus-pass-system/` in your browser.

8. **Log in.**
   - As a citizen: click **Register**, create an account, then log in.
   - As the administrator: click **Login** and use
     - Email: `admin@buspass.lk`
     - Password: `admin123`

## Using the system

- **Citizen:** Register → Search Routes → Apply for a Season Pass (upload your
  NIC/ID) → check **My Pass** for status → once an admin approves it,
  **Download Pass** to get a printable card with a QR code.
- **Admin:** Log in → **Verify Passes** to approve/reject applications (you can
  view the uploaded ID document) → **Routes** to add/edit/delete timetables →
  **Pricing** to bulk-update fares.

## Notes
- Passwords are hashed with PHP's `password_hash()` (bcrypt) — never stored in plain text.
- All database queries use PDO prepared statements to prevent SQL injection.
- The QR code encodes a static verification string (pass ID, name, NIC, route)
  generated once when the admin approves the application.
- If you ever want to reset the database, just re-import `database.sql` in
  phpMyAdmin (drop the `bus_pass_system` database first, or run
  `DROP DATABASE bus_pass_system;` in the SQL tab).
