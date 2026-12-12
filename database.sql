CREATE DATABASE IF NOT EXISTS blood_donor_finder;
USE blood_donor_finder;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,                 -- saved as hash (password_hash)
    role ENUM('donor','recipient','staff','admin') NOT NULL,
    blood_group VARCHAR(3) NULL,
    area VARCHAR(100) NULL,
    hospital VARCHAR(150) NULL,                     -- only for staff
    last_donated DATE NULL,                         -- only for donors
    available TINYINT(1) NOT NULL DEFAULT 1,        -- donor availability switch
    photo VARCHAR(255) NULL,                        -- file name inside uploads/
    status ENUM('active','pending','blocked') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- blood request 
CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    recipient_id INT NOT NULL,
    blood_group VARCHAR(3) NOT NULL,
    area VARCHAR(100) NOT NULL,
    hospital VARCHAR(150) NOT NULL,
    units INT NOT NULL,
    hours INT NOT NULL,                             -- 6, 24 or 72
    urgency ENUM('high','medium','low') NOT NULL,
    status ENUM('open','accepted','fulfilled','expired','cancelled') NOT NULL DEFAULT 'open',
    needed_by DATETIME NOT NULL,
    target_donor_id INT NULL,                       -- NULL = area-wide request
    accepted_by INT NULL,                           -- donor who accepted
    rating TINYINT NULL,                            -- 1 to 5 stars from the recipient
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (recipient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (target_donor_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (accepted_by) REFERENCES users(id) ON DELETE SET NULL
);

-- notification 
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message VARCHAR(255) NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- report for fake donor 
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reported_id INT NOT NULL,
    reported_by INT NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('open','blocked','warned','dismissed') NOT NULL DEFAULT 'open',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reported_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE CASCADE
);
