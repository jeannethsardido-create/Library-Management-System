# Phase 1: Software Requirements Specification

## Project Overview

The Library Management System for Caraga State University Cabadbaran Campus digitizes manual visitor logs, book circulation, reservations, penalties, and reports. It replaces paper logbooks with secure student ID login, staff-managed borrowing workflows, inventory tracking, and printable analytics.

## Functional Requirements

- Students can log in using student ID number and password.
- Students can search books, view availability, view borrowing history, penalties, reservations, and notifications.
- Librarians can manage students, books, categories, authors, publishers, borrowings, returns, reservations, penalties, reports, and backups.
- Administrators can manage all librarian/admin accounts, configuration, security settings, audit logs, backup, and restore operations.
- The system calculates due dates using the configured borrowing duration.
- The system detects overdue records and computes penalties per late day.
- The system updates available copies when books are borrowed or returned.
- The system supports QR, barcode, and RFID-ready identifiers through barcode/student ID fields and visit method tracking.

## Non-Functional Requirements

- Security: password hashing, PDO prepared statements, CSRF protection, XSS escaping, session timeout, and role-based access control.
- Reliability: database transactions for borrowing and returning.
- Usability: responsive Bootstrap interface for desktop, tablet, and mobile.
- Performance: indexed search fields for books, students, borrowings, and visits.
- Maintainability: MVC architecture, object-oriented PHP, modular directories.
- Auditability: audit log table and timestamped transactional records.

## Use Case Diagram

```mermaid
flowchart LR
    Student((Student))
    Librarian((Librarian))
    Admin((Administrator))
    Login[Login]
    Search[Search Books]
    Borrow[Borrow Book]
    Return[Return Book]
    Reserve[Reserve Book]
    Reports[Generate Reports]
    ManageBooks[Manage Books]
    ManageStudents[Manage Students]
    ManageUsers[Manage Users]
    Settings[System Settings]
    Student --> Login
    Student --> Search
    Student --> Reserve
    Student --> Borrow
    Student --> Return
    Librarian --> Login
    Librarian --> ManageBooks
    Librarian --> ManageStudents
    Librarian --> Borrow
    Librarian --> Return
    Librarian --> Reports
    Admin --> ManageUsers
    Admin --> Settings
    Admin --> Reports
```

## Activity Diagram: Borrow Book

```mermaid
flowchart TD
    A[Start] --> B[Scan or enter Student ID]
    B --> C[Validate active student]
    C --> D[Scan or enter book barcode]
    D --> E[Check available copies]
    E --> F[Check active borrow count]
    F --> G[Create borrowing record]
    G --> H[Compute due date]
    H --> I[Decrease available copies]
    I --> J[Print or show receipt]
    J --> K[End]
```

## Data Flow Diagram

```mermaid
flowchart LR
    Student[Student] --> Auth[Authentication]
    Librarian[Librarian] --> Circulation[Borrow and Return Module]
    Auth --> Users[(Users)]
    Circulation --> Students[(Students)]
    Circulation --> Books[(Books)]
    Circulation --> Borrowings[(Borrowings)]
    Circulation --> Penalties[(Penalties)]
    Books --> Reports[Reports]
    Borrowings --> Reports
    Penalties --> Reports
    Reports --> Librarian
```

## ER Diagram

```mermaid
erDiagram
    users ||--o| students : owns
    categories ||--o{ books : classifies
    authors ||--o{ books : writes
    publishers ||--o{ books : publishes
    students ||--o{ borrowings : borrows
    books ||--o{ borrowings : borrowed_as
    borrowings ||--o| penalties : may_create
    students ||--o{ reservations : reserves
    books ||--o{ reservations : reserved_as
    students ||--o{ visits : logs
    users ||--o{ notifications : receives
    users ||--o{ audit_logs : performs
```
