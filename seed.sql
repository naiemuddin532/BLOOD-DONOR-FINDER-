-- demo data for testing (import AFTER database.sql). Every password is 12345678
USE blood_donor_finder;

INSERT INTO users (id, name, email, phone, password, role, blood_group, area, hospital, last_donated, available, status) VALUES
(1,  'Karim Rahman',   'karim@example.com',   '01700001001', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'donor',     'B+', 'Mirpur',    NULL, DATE_SUB(CURDATE(), INTERVAL 150 DAY), 1, 'active'),
(2,  'Rahim Uddin',    'rahim@example.com',   '01800001002', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'recipient', 'B+', 'Mirpur',    NULL, NULL, 1, 'active'),
(3,  'Rafiq Hasan',    'rafiq@citycare.org',  '01700001003', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'staff',     NULL, 'Mirpur',    'City Care Hospital', NULL, 1, 'active'),
(4,  'Admin',          'admin@example.com',   '01700001004', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'admin',     NULL, NULL,        NULL, NULL, 1, 'active'),
(5,  'Sadia Akter',    'sadia@example.com',   '01700001005', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'donor',     'B+', 'Mirpur',    NULL, DATE_SUB(CURDATE(), INTERVAL 120 DAY), 1, 'active'),
(6,  'Imran Hossain',  'imran@example.com',   '01700001006', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'donor',     'B+', 'Mirpur',    NULL, NULL, 1, 'active'),
(7,  'Nusrat Jahan',   'nusrat@example.com',  '01700001007', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'donor',     'B+', 'Mirpur',    NULL, DATE_SUB(CURDATE(), INTERVAL 180 DAY), 1, 'active'),
(8,  'Tanvir Ahmed',   'tanvir@example.com',  '01700001008', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'donor',     'B+', 'Mirpur',    NULL, DATE_SUB(CURDATE(), INTERVAL 100 DAY), 1, 'active'),
(9,  'Farhana Islam',  'farhana@example.com', '01700001009', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'donor',     'B+', 'Mirpur',    NULL, DATE_SUB(CURDATE(), INTERVAL 240 DAY), 1, 'active'),
(10, 'Hasan Mahmud',   'hasan@example.com',   '01700001010', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'donor',     'B+', 'Mirpur',    NULL, DATE_SUB(CURDATE(), INTERVAL 20 DAY),  1, 'active'),
(11, 'Arif Chowdhury', 'arif@example.com',    '01700001011', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'donor',     'A-', 'Uttara',    NULL, DATE_SUB(CURDATE(), INTERVAL 200 DAY), 1, 'active'),
(12, 'Tariq Aziz',     'tariq@example.com',   '01700001012', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'donor',     'O+', 'Gulshan',   NULL, DATE_SUB(CURDATE(), INTERVAL 90 DAY),  1, 'active'),
(13, 'Mina Begum',     'mina@example.com',    '01700001013', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'donor',     'A+', 'Dhanmondi', NULL, DATE_SUB(CURDATE(), INTERVAL 150 DAY), 1, 'active'),
(14, 'Jamal Uddin',    'jamal@example.com',   '01700001014', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'donor',     'O-', 'Mirpur',    NULL, DATE_SUB(CURDATE(), INTERVAL 300 DAY), 0, 'active'),
(21, 'Salma Khatun',   'salma@greenlife.org', '01700001021', '$2y$10$xdmxrhpd9L.j2WLDAOjE9OkRYcuSwuAY7rl7dBOZYAauRjYBSprrW', 'staff',     NULL, 'Dhanmondi', 'Green Life Clinic', NULL, 1, 'pending');

INSERT INTO requests (recipient_id, blood_group, area, hospital, units, hours, urgency, status, needed_by, accepted_by, created_at) VALUES
(2, 'B+', 'Mirpur', 'City Care Hospital', 2, 6,  'high',   'open',      DATE_ADD(NOW(), INTERVAL 5 HOUR),   NULL, DATE_SUB(NOW(), INTERVAL 12 MINUTE)),
(2, 'B+', 'Mirpur', 'Green Life Clinic',  1, 24, 'medium', 'accepted',  DATE_ADD(NOW(), INTERVAL 20 HOUR),  1,    DATE_SUB(NOW(), INTERVAL 30 HOUR)),
(2, 'B+', 'Mirpur', 'Popular Diagnostic', 1, 72, 'low',    'fulfilled', DATE_SUB(NOW(), INTERVAL 60 HOUR),  5,    DATE_SUB(NOW(), INTERVAL 200 HOUR)),
(2, 'A+', 'Mirpur', 'Square Hospital',    2, 24, 'medium', 'expired',   DATE_SUB(NOW(), INTERVAL 48 HOUR),  NULL, DATE_SUB(NOW(), INTERVAL 100 HOUR)),
(2, 'B+', 'Mirpur', 'City Care Hospital', 1, 72, 'low',    'cancelled', DATE_ADD(NOW(), INTERVAL 40 HOUR),  NULL, DATE_SUB(NOW(), INTERVAL 120 HOUR));

INSERT INTO notifications (user_id, message, is_read, created_at) VALUES
(2, 'Karim R. accepted your B+ request',  0, DATE_SUB(NOW(), INTERVAL 6 MINUTE)),
(2, 'Your B+ request is still open',      0, DATE_SUB(NOW(), INTERVAL 42 MINUTE)),
(2, 'Sadia A. confirmed the donation',    1, DATE_SUB(NOW(), INTERVAL 200 HOUR)),
(1, 'Urgent: B+ blood needed at City Care Hospital (Mirpur)', 0, NOW());

INSERT INTO reports (reported_id, reported_by, reason, status) VALUES
(6,  2, 'Said he would come to the hospital but the phone is always switched off.', 'open'),
(12, 2, 'This donor profile looks fake. The blood group does not match what he told me.', 'open');
