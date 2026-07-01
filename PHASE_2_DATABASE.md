# Phase 2: Database Design

## Normalization Summary

The schema separates identity (`users`) from student profile data (`students`), bibliographic lookup tables (`authors`, `publishers`, `categories`) from inventory (`books`), and transactional activity (`borrowings`, `reservations`, `penalties`, `visits`). This avoids duplicate text fields and keeps reporting accurate.

## Table Descriptions

- `users`: login credentials, role, status, and last login timestamp.
- `students`: student ID, name, course, year level, contact details, and user linkage.
- `categories`: controlled vocabulary for book categories.
- `authors`: reusable author records.
- `publishers`: reusable publisher records.
- `books`: ISBN, barcode, title, inventory counts, shelf location, image, and status.
- `borrowings`: active and returned circulation records with due date and penalty amount.
- `reservations`: student holds with expiration and approval status.
- `penalties`: assessed fines from late returns.
- `visits`: daily digital library entry log.
- `notifications`: student or staff notification messages.
- `audit_logs`: security and accountability trail.
- `system_settings`: configurable operational values.

## Install Order

1. Import `database/schema.sql`.
2. Import `database/sample_data.sql`.
3. Update `config/env.php` if database credentials differ from XAMPP defaults.
4. Open `/public` in the browser.

## Seed Login

The sample data uses the demo password `password` for all seeded users:

- `admin@csucc.edu.ph`
- `librarian@csucc.edu.ph`
- `2026-0001`

Change these immediately after first login in a real deployment.
