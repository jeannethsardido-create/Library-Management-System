USE csucc_library;

INSERT INTO users (name, email, password_hash, role) VALUES
('System Administrator', 'admin@csucc.edu.ph', '$2y$10$vUOwZYrsfNooN9Of199YF.mCqbiBy3sxBr/v2szcdjq7hnkHVj2NG', 'administrator'),
('Library Staff', 'librarian@csucc.edu.ph', '$2y$10$vUOwZYrsfNooN9Of199YF.mCqbiBy3sxBr/v2szcdjq7hnkHVj2NG', 'librarian'),
('Maria Santos', 'maria.santos@student.csucc.edu.ph', '$2y$10$vUOwZYrsfNooN9Of199YF.mCqbiBy3sxBr/v2szcdjq7hnkHVj2NG', 'student');

INSERT INTO students (user_id, student_id_number, first_name, last_name, course, year_level, contact_number) VALUES
(3, '2026-0001', 'Maria', 'Santos', 'BS Information Technology', 2, '09171234567');

INSERT INTO categories (name, description) VALUES
('Information Technology', 'Computing, programming, networking, and systems books'),
('Education', 'Teaching, learning, and curriculum references'),
('General Reference', 'General academic reference materials');

INSERT INTO authors (name) VALUES
('Robert C. Martin'),
('Andrew S. Tanenbaum'),
('CSUCC Library Committee');

INSERT INTO publishers (name) VALUES
('Pearson'),
('Prentice Hall'),
('CSUCC Publications');

INSERT INTO books (isbn, barcode, title, author_id, publisher_id, category_id, edition, year_published, shelf_location, quantity, available_copies, description) VALUES
('9780132350884', 'CSUCC-BK-0001', 'Clean Code', 1, 1, 1, '1st', 2008, 'IT-A1', 3, 3, 'Software engineering practices and code quality principles.'),
('9780132126953', 'CSUCC-BK-0002', 'Computer Networks', 2, 2, 1, '5th', 2010, 'IT-B2', 2, 2, 'Network architecture and protocol reference.'),
('CSUCC-REF-001', 'CSUCC-BK-0003', 'Student Research Guide', 3, 3, 3, '2026', 2026, 'REF-C1', 5, 5, 'Campus guide for student research and citation.');

INSERT INTO visits (student_id, visit_date, time_in, method) VALUES
(1, CURDATE(), NOW(), 'student_id');

INSERT INTO reservations (student_id, book_id, status, reserved_at, expires_at) VALUES
(1, 2, 'pending', NOW(), DATE_ADD(NOW(), INTERVAL 2 DAY));

INSERT INTO system_settings (setting_key, setting_value) VALUES
('max_books', '5'),
('borrow_days', '7'),
('penalty_per_day', '5.00');
