# Phases 4 to 12: Implementation Notes

## Phase 4: Backend Development

- MVC bootstrap, router, controllers, models, and PDO database connection are implemented.
- All database operations use prepared statements or fixed SQL.
- Borrowing and returning use transactions to keep records and inventory synchronized.

## Phase 5: Frontend Development

- Bootstrap 5 layout with sidebar navigation, dashboard cards, forms, searchable tables, print buttons, and responsive behavior.
- CSUCC palette uses dark green, white, and gold accents.
- Dark mode is implemented through JavaScript and `localStorage`.

## Phase 6: Authentication

- Login supports email for staff and student ID number for students.
- Password verification uses PHP `password_verify()`.
- Session timeout and role checks are enforced in middleware.
- CSRF tokens protect POST forms.

## Phase 7: Student Module

- Librarians and administrators can add and search students.
- Student records are linked to login accounts through `users`.
- CSV/Excel import is planned as the next enhancement.

## Phase 8: Book Module

- Librarians and administrators can add and search books.
- Books are normalized through author, publisher, and category lookup tables.
- Barcode fields are included and scanner-ready.

## Phase 9: Borrowing and Returning Modules

- Staff can borrow books by student ID and book barcode.
- The system enforces maximum active borrowed books.
- Due dates are calculated from configuration.
- Returns update inventory and create penalties for overdue records.

## Phase 10: Reports

- Reports dashboard includes daily borrowing, monthly borrowing, penalties, and inventory totals.
- Print support is implemented.
- PDF and Excel buttons are reserved for library integration.

## Phase 11: Testing

- Use `docs/TESTING_DEPLOYMENT.md` for the manual test checklist.
- Recommended next step: add PHPUnit tests for models using a test database.

## Phase 12: Deployment

- XAMPP deployment steps are documented.
- Production hardening includes HTTPS, scheduled backups, real SMTP, stronger admin password policy, and server-side PDF/Excel export libraries.
