# Phase 3: UI/UX Wireframes and Navigation Flow

## Navigation Flow

```mermaid
flowchart TD
    Login[Login] --> Dashboard[Dashboard]
    Dashboard --> Books[Book Search and Inventory]
    Dashboard --> Students[Student Management]
    Dashboard --> Borrow[Borrow and Return]
    Dashboard --> Reservations[Reservations]
    Dashboard --> Reports[Reports]
    Books --> Borrow
    Borrow --> Reports
```

## Screen Wireframes

### Login

```text
+--------------------------------+
| CSUCC Library                  |
| Email or Student ID            |
| Password                       |
| [ Login ]                      |
+--------------------------------+
```

### Dashboard

```text
+ Sidebar +--------------------------------------+
| Dashboard | Total Books | Available | Overdue  |
| Books     | Active Students | Daily Visitors    |
| Students  | Monthly Borrowing Chart             |
+----------+--------------------------------------+
```

### Borrow and Return

```text
+------------------------------------------------+
| Student ID scanner/input | Book barcode input   |
| [Borrow]                                      |
| Active Borrowings Table                       |
| Student | Book | Borrowed | Due | [Return]     |
+------------------------------------------------+
```

## UI Rules

- Dark green is the primary university color.
- Gold is used for accents and hierarchy.
- Tables are dense and scannable for librarian workflows.
- Mobile view stacks sidebar, search, and form fields vertically.
- Dark mode is available through a local preference toggle.
