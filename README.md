# Library Management System for Caraga State University Cabadbaran Campus

Production-oriented PHP 8/MySQL MVC starter for digitizing student visits, book borrowing, returns, reservations, penalties, and reports.

## Stack

- PHP 8+
- MySQL / MariaDB
- PDO prepared statements
- Bootstrap 5
- Vanilla JavaScript / AJAX-ready endpoints
- XAMPP-compatible layout

## Quick Start on XAMPP

1. Copy this folder to `htdocs/csucc-library-management-system`.
2. Create a MySQL database named `csucc_library`.
3. Import [database/schema.sql](database/schema.sql), then [database/sample_data.sql](database/sample_data.sql).
4. Copy [config/env.example.php](config/env.example.php) to `config/env.php` and update database credentials.
5. Visit `http://localhost/csucc-library-management-system/public`.

Default seeded users use the demo password `password`:

- Admin: `admin@csucc.edu.ph` / `password`
- Librarian: `librarian@csucc.edu.ph` / `password`
- Student: `2026-0001` / `password`

Change demo passwords immediately after first login.

## Project Structure

```text
app/
  Controllers/
  Core/
  Middleware/
  Models/
  Views/
config/
database/
docs/
helpers/
public/
  assets/
    css/
    js/
uploads/
```

## Current Deliverables

- Phase 1 documentation: SRS, requirements, diagrams, table descriptions
- Phase 2 database design: normalized schema and sample data
- Phase 3 UI/UX wireframes and navigation flow
- PHP MVC scaffold with secure authentication, RBAC, CSRF helpers, dashboard, student/book/borrow/return/reservation/report modules
- Responsive Bootstrap interface using CSUCC dark green, white, and gold accents

## Notes

This is intentionally framework-free to match the requested stack and make it easy to run on XAMPP. Future production hardening should add SMTP credentials, scheduled backup jobs, PDF/Excel export libraries, and barcode/RFID device integration.
