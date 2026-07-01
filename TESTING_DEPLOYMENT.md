# Testing and Deployment Guide

## Manual Test Checklist

- Login as administrator, librarian, and student.
- Search books by title, ISBN, barcode, and author.
- Add a student and confirm password hashing works.
- Add a book and confirm available copies equal quantity.
- Borrow a book and confirm available copies decrease.
- Return a book and confirm available copies increase.
- Set an old due date in the database and confirm penalties are created on return.
- Print the reports page.
- Confirm unauthorized student access is blocked for staff modules.
- Leave the session idle longer than the configured timeout and confirm logout.

## Deployment on XAMPP

1. Place the project folder inside `xampp/htdocs`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Create and import the database scripts through phpMyAdmin.
4. Confirm `config/env.php` points to the database.
5. Browse to `http://localhost/csucc-library-management-system/public`.

## Production Hardening

- Replace sample passwords and disable demo users.
- Move `config/env.php` outside public web access where possible.
- Configure HTTPS.
- Add scheduled database backups.
- Add SMTP settings for email notifications.
- Add PDF and Excel libraries for real exports.
- Add device-specific barcode/RFID input testing.
