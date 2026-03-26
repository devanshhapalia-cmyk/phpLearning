-- BlogApp Database Schema
-- Run this file in phpMyAdmin or MySQL CLI: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS blogapp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blogapp;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  NOT NULL UNIQUE,
    password   VARCHAR(255)  NOT NULL,
    role       ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: categories
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    slug       VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: posts
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS posts (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    category_id INT DEFAULT NULL,
    title       VARCHAR(255) NOT NULL,
    slug        VARCHAR(280) NOT NULL UNIQUE,
    excerpt     VARCHAR(500) DEFAULT NULL,
    content     TEXT         NOT NULL,
    thumbnail   VARCHAR(255) DEFAULT NULL,
    status      ENUM('draft','published') DEFAULT 'draft',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Table: comments
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS comments (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    post_id    INT  NOT NULL,
    user_id    INT  NOT NULL,
    body       TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id)  REFERENCES posts(id)  ON DELETE CASCADE,
    FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE
) ENGINE=InnoDB;

-- --------------------------------------------------------
-- Seed Data
-- --------------------------------------------------------

-- Admin user  (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@blog.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Regular user  (password: user123)
INSERT INTO users (name, email, password, role) VALUES
('Jane Doe', 'jane@blog.com', '$2y$10$TKh8H1.PfSM4XDYB/MRb7e3K5X5.o8JHJflB3mFQs8F1n5YHqBQe', 'user');

-- Note: The above hashes are placeholders. To generate real hashes, run:
--   php -r "echo password_hash('admin123', PASSWORD_BCRYPT);"
-- Then replace the hash values above.

-- Categories
INSERT INTO categories (name, slug) VALUES
('Technology', 'technology'),
('Travel',     'travel'),
('Food',       'food'),
('Lifestyle',  'lifestyle'),
('Science',    'science');

-- Sample Posts
INSERT INTO posts (user_id, category_id, title, slug, excerpt, content, status) VALUES
(1, 1, 'Getting Started with PHP MVC', 'getting-started-with-php-mvc',
 'Learn how to build a clean MVC application from scratch with PHP.',
 'Model-View-Controller (MVC) is a software design pattern that separates an application into three main components. In this post, we explore how to implement a clean MVC architecture using plain PHP without any framework.\n\nThe Model handles data and business logic, the View renders HTML, and the Controller ties everything together by processing requests and returning responses.\n\nThis separation of concerns makes your code easier to maintain, test, and scale.',
 'published'),

(2, 2, 'Top 5 Hidden Beaches in Southeast Asia', 'top-5-hidden-beaches-southeast-asia',
 'Escape the crowds and discover pristine shores most tourists never find.',
 'Southeast Asia is home to thousands of islands, many with beaches that see just a handful of visitors each day. From the crystal-clear waters of the Philippines to the untouched shores of Myanmar, this guide covers five stunning beaches that should be on every traveler''s list.\n\n1. Nacpan Beach, El Nido, Philippines\n2. Koh Kradan, Thailand\n3. Selong Belanak, Lombok, Indonesia\n4. Silver Beach, Koh Samui, Thailand\n5. Ngapali Beach, Myanmar',
 'published'),

(1, 3, 'The Perfect Homemade Pizza Dough', 'perfect-homemade-pizza-dough',
 'Master the art of pizza dough with this simple, foolproof recipe.',
 'Making pizza dough at home is easier than you think. With just five ingredients — flour, water, yeast, salt, and olive oil — you can create a dough that rivals any pizzeria.\n\nThe secret is in the hydration ratio and the resting time. A 65% hydration dough gives you a chewy, airy crust with beautiful blistering when cooked at high heat.\n\nMix, knead for 10 minutes, let it rise for at least 1 hour, and you''re ready to top and bake at 250°C for the best pizza of your life.',
 'published');
