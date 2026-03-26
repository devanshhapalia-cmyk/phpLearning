-- =============================================
--  ticketbooking — full database schema
-- =============================================
CREATE DATABASE IF NOT EXISTS ticketbooking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ticketbooking;

-- Users (authentication)
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120)         NOT NULL,
    email       VARCHAR(180)         NOT NULL UNIQUE,
    password    VARCHAR(255)         NOT NULL,
    role        ENUM('user','admin') DEFAULT 'user',
    created_at  TIMESTAMP            DEFAULT CURRENT_TIMESTAMP
);

-- Events
CREATE TABLE IF NOT EXISTS events (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    title         VARCHAR(200)  NOT NULL,
    description   TEXT,
    venue         VARCHAR(255)  NOT NULL,
    event_date    DATETIME      NOT NULL,
    price         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_seats   INT           NOT NULL DEFAULT 0,
    seats_left    INT           NOT NULL DEFAULT 0,
    image         VARCHAR(255),
    created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- Booking cart (tickets selected but not yet confirmed)
CREATE TABLE IF NOT EXISTS booking_cart (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    event_id    INT NOT NULL,
    quantity    INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- Confirmed bookings
CREATE TABLE IF NOT EXISTS bookings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT           NOT NULL,
    total       DECIMAL(10,2) NOT NULL,
    status      ENUM('confirmed','cancelled') DEFAULT 'confirmed',
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Booking items (one booking can cover multiple events)
CREATE TABLE IF NOT EXISTS booking_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT           NOT NULL,
    event_id   INT           NOT NULL,
    quantity   INT           NOT NULL,
    price      DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id)   REFERENCES events(id)
);

-- Sample events
INSERT INTO events (title, description, venue, event_date, price, total_seats, seats_left, image) VALUES
('Tech Summit 2025',       'Latest in AI & cloud',      'GMDC Hall, Ahmedabad', '2025-09-15 10:00:00', 499.00, 200, 200, 'tech.jpg'),
('Live Music Night',       'Bollywood fusion concert',  'Sabarmati Riverfront', '2025-10-05 19:00:00', 799.00, 500, 500, 'music.jpg'),
('Startup Pitch Day',      'Demo & network with VCs',   'GIFT City Auditorium', '2025-11-20 09:00:00', 299.00, 150, 150, 'startup.jpg'),
('Comedy Open Mic',        'Stand-up by top comedians', 'Town Hall, Ahmedabad', '2025-12-01 20:00:00', 349.00, 100, 100, 'comedy.jpg');
