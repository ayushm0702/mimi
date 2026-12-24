# BlueHorizon Lines: Shipping Line Portal

A responsive web portal to get freight quotes, book cargo and track consignments.
Mini project for ITE 209, Programming Lab II (Web).

**Stack:** HTML5, CSS3, JavaScript, PHP 8, MySQL/MariaDB. No framework.

> BlueHorizon Lines is a fictional company. Prices, schedules, offices and testimonials are sample data.

![Landing page](docs/screenshots/landing.png)

## Features
- Register, login, logout, remember me, forgot password
- Instant quote calculator (AJAX + JSON) with cost breakdown
- Booking with tracking ID, invoice, document upload, cancellation
- Public tracking timeline and REST API
- Vessel schedules, ports, office map and nearest-office finder
- Admin panel: users, bookings, tracking, ports, rates, schedules, enquiries

## Run it with XAMPP (PHP 8.1 or newer)
1. Copy this folder into `C:\xampp\htdocs\bluehorizon-lines`.
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Open `http://localhost/phpmyadmin`, choose **Import**, select `database.sql` and run it.
4. Open `http://localhost/bluehorizon-lines/`.

Importing `database.sql` again resets all data.

| Role | Email | Password |
|---|---|---|
| Admin | admin@bluehorizon.test | Admin@123 |
| Customer | demo@bluehorizon.test | Demo@123 |

Sample tracking ID: `BHL2026000001`

**These passwords are public in this repository. Change them before hosting the site.**

## REST API
```bash
curl "http://localhost/bluehorizon-lines/api/track.php?id=BHL2026000001"

curl -X POST http://localhost/bluehorizon-lines/api/quote.php \
  -H "Content-Type: application/json" \
  -d '{"origin":1,"destination":7,"container_type":1,"quantity":1,"weight":12000,"addons":["customs"]}'
```

## Folder structure
```
api/        REST endpoints          includes/  layout and helpers
admin/      admin panel             classes/   Database, User, Quote (OOP)
assets/     CSS, JS, images, video  uploads/   booking documents (private)
config/     database settings       docs/      requirements, wireframes, hosting, viva
*.php       public pages            database.sql
```

## Documentation
[Requirements](docs/requirements.md) · [Wireframes](docs/wireframes.md) · [Hosting](docs/hosting.md) · [Viva questions](docs/viva.md)

GitHub Pages cannot run this project because it does not execute PHP.
