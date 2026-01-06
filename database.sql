CREATE DATABASE BuyMatch;
USE BuyMatch;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    password VARCHAR(255),
    role ENUM('buyer','organizer','admin'),
    is_active BOOLEAN DEFAULT 0,
    phone VARCHAR(20),
    profile_photo VARCHAR(255) ,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE matches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150),
    location VARCHAR(150),
    match_date DATETIME,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    organizer_id INT,
    FOREIGN KEY (organizer_id) REFERENCES users(id)
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    match_id INT,
    name VARCHAR(50),
    price DECIMAL(10,2),
    FOREIGN KEY (match_id) REFERENCES matches(id) ON DELETE CASCADE
);

CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    match_id INT,
    category_id INT,
    seat_number VARCHAR(10),
    UNIQUE(match_id, seat_number),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (match_id) REFERENCES matches(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    match_id INT NOT NULL,
    comment TEXT NOT NULL,
    rating TINYINT CHECK (rating BETWEEN 1 AND 5),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (match_id) REFERENCES matches(id) ON DELETE CASCADE,
    UNIQUE (user_id, match_id)
);



-- ALTER TABLE matches
-- MODIFY COLUMN status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending';


INSERT INTO matches (title, location, match_date, status, organizer_id) VALUES
('Spring Cup Final', 'Stadium A', '2026-03-15 16:00:00', 'pending', 3),
('City League Match', 'Community Field', '2026-03-18 14:30:00', 'approved', 3),
('Friendly Match vs Eagles', 'Stadium B', '2026-03-20 10:00:00', 'rejected', 3),
('Youth Tournament', 'Sports Complex', '2026-03-25 09:00:00', 'approved', 3),
('Charity Match', 'Central Park', '2026-04-01 11:00:00', 'pending', 3);
