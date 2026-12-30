-- SWAD NEPAL Database Schema
-- Import this file into MySQL before running the app:
--   mysql -u root -p < database.sql
-- Or use phpMyAdmin -> Import

CREATE DATABASE IF NOT EXISTS `SWAD-NEPAL Original` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `SWAD-NEPAL Original`;

-- ---------------------------------------------------------------
-- Users (both normal visitors and admin use this table)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------
-- Categories (Momo, Newari, Thakali, Street Food, Dessert, etc.)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
);

-- ---------------------------------------------------------------
-- Restaurants
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    address VARCHAR(255) NOT NULL,
    province VARCHAR(100) DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    is_demo TINYINT(1) NOT NULL DEFAULT 0,
    latitude DECIMAL(10,7),
    longitude DECIMAL(10,7),
    price_range ENUM('unknown', 'cheap', 'mid', 'premium') NOT NULL DEFAULT 'unknown',
    category_id INT,
    cover_image VARCHAR(255) DEFAULT NULL,
    source_url VARCHAR(500) DEFAULT NULL,
    added_by INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (added_by) REFERENCES users(id) ON DELETE SET NULL
);

-- ---------------------------------------------------------------
-- Extra photos per restaurant (gallery)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS restaurant_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------
-- Reviews
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    restaurant_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------
-- Contact messages submitted through the public contact page
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------
-- Seed data
-- ---------------------------------------------------------------

-- Default admin account: email admin@swadnepal.com / password: admin123
INSERT INTO users (name, email, password, role)
SELECT 'Admin', 'admin@swadnepal.com', '$2b$12$/R5epNBgAyXFiPq3nGC6W.C.Nynfece.ElzoyW2pNe5iTcRMDmTZK', 'admin'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'admin@swadnepal.com');
-- The hash above is a verified bcrypt hash for the password "admin123".
-- Change this password after first login in a real deployment.
-- Alternative: register a normal account through the site, then run:
--   UPDATE users SET role='admin' WHERE email='youremail@example.com';

INSERT IGNORE INTO categories (name) VALUES
('Newari'), ('Momo'), ('Thakali'), ('Street Food'), ('Dessert'), ('South Indian'), ('Fast Food'), ('Local Thali'), ('Nepali');

INSERT INTO restaurants (name, description, address, province, city, is_demo, latitude, longitude, price_range, category_id, cover_image, added_by)
SELECT seed.name, seed.description, seed.address, 'Koshi Province', 'Biratnagar', 1, NULL, NULL, seed.price_range, c.id, NULL, u.id
FROM (
    SELECT 'Yeti Momo Corner' AS name, 'DEMO DATA: Sample momo listing for testing only; this is not a verified business.' AS description, 'Mahendra Chowk, Biratnagar' AS address, 'cheap' AS price_range, 'Momo' AS category_name
    UNION ALL SELECT 'Newari Bhoj Ghar', 'DEMO DATA: Sample Newari food listing for testing only; this is not a verified business.', 'Traffic Chowk, Biratnagar', 'mid', 'Newari'
    UNION ALL SELECT 'Thakali Kitchen', 'DEMO DATA: Sample Thakali food listing for testing only; this is not a verified business.', 'Main Road, Biratnagar', 'mid', 'Thakali'
    UNION ALL SELECT 'Station Chatpat Stall', 'DEMO DATA: Sample street food listing for testing only; this is not a verified business.', 'Bus Park Area, Biratnagar', 'cheap', 'Street Food'
    UNION ALL SELECT 'Mishti Ghar', 'DEMO DATA: Sample dessert listing for testing only; this is not a verified business.', 'Ranibari, Biratnagar', 'cheap', 'Dessert'
) AS seed
INNER JOIN categories c ON c.name = seed.category_name
LEFT JOIN users u ON u.email = 'admin@swadnepal.com'
WHERE NOT EXISTS (
    SELECT 1 FROM restaurants existing
    WHERE existing.name = seed.name AND existing.city = 'Biratnagar'
);

INSERT INTO restaurants (name, description, address, province, city, is_demo, latitude, longitude, price_range, category_id, cover_image, added_by)
SELECT 'Bajeko sekuwa', 'Community listing. Check the source listing for current details before visiting.', 'Main Road, Biratnagar', 'Koshi Province', 'Biratnagar', 0, NULL, NULL, 'unknown', categories.id, NULL, NULL
FROM categories
WHERE categories.name = 'Nepali'
    AND NOT EXISTS (SELECT 1 FROM restaurants WHERE name = 'Bajeko sekuwa');

-- Publicly listed Itahari places. Prices and coordinates are not seeded unless sourced.
INSERT INTO categories (name) VALUES ('Fast Food'), ('Cafe & Tea')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO restaurants (name, description, address, province, city, is_demo, latitude, longitude, price_range, category_id, cover_image, source_url)
SELECT seed.name, seed.description, seed.address, 'Koshi Province', 'Itahari', 0, NULL, NULL, 'unknown', c.id, NULL, seed.source_url
FROM (
    SELECT 'Itahari Bamboo Mo:Mo House' AS name, 'Public business listing for a local momo place. Confirm current menu and opening hours with the business.' AS description, 'Sangit Chowk, Itahari, Nepal' AS address, 'Momo' AS category_name, 'https://www.cybo.com/NP-biz/itahari-bamboo-mo-mo-house' AS source_url
    UNION ALL SELECT 'The Mo:Mo Factory', 'Public business listing for a momo restaurant. Confirm current menu and opening hours with the business.', 'M77F+PWQ, Dharan Road, Itahari 56705, Nepal', 'Momo', 'https://www.google.com/maps/search/?api=1&query=The+Mo%3AMo+Factory%2C+Itahari'
    UNION ALL SELECT 'MP Momo House', 'Public business listing for a momo place. Confirm current menu and opening hours with the business.', 'M77G+WVG, Itahari 56705, Nepal', 'Momo', 'https://www.google.com/maps/search/?api=1&query=MP+Momo+House%2C+Itahari'
    UNION ALL SELECT 'Subhakamana Momo House', 'Public business listing for a momo place. Confirm current menu and opening hours with the business.', 'Itahari-6, Sunsari Paschim Line, Itahari 56705, Nepal', 'Momo', 'https://www.google.com/maps/search/?api=1&query=Subhakamana+Momo+House%2C+Itahari'
    UNION ALL SELECT 'MoMo Center & Noodles Bar', 'Public business listing for a momo and noodles restaurant. Confirm current menu and opening hours with the business.', 'M784+VJ3, Tax Office Bus Stop, Mahendra Highway, Itahari 56705, Nepal', 'Fast Food', 'https://www.cybo.com/NP-biz/momo-center-noodles-bar'
    UNION ALL SELECT 'Sevale Khaja Ghar', 'Public business listing for a local khaja place. Confirm current menu and opening hours with the business.', 'M78C+4XH, Aitabare Path, Itahari 56705, Nepal', 'Street Food', 'https://www.google.com/maps/search/?api=1&query=Sevale+Khaja+Ghar%2C+Itahari'
    UNION ALL SELECT 'Didi Bhaini Khaja Ghar', 'Public business listing for a local khaja place. Confirm current menu and opening hours with the business.', 'Gorkha Galli, Itahari 56709, Nepal', 'Street Food', 'https://www.google.com/maps/search/?api=1&query=Didi+Bhaini+Khaja+Ghar%2C+Itahari'
    UNION ALL SELECT 'Mustang House Authentic Restaurant', 'Restaurant listing describes Nepali food. Check the source for current details before visiting.', 'Graphica Road, Itahari Chowk, near Everest Bank, Itahari 56705, Nepal', 'Nepali', 'https://www.tripadvisor.com/Restaurant_Review-g12616297-d17712427-Reviews-Mustang_House_Authentic_Restaurant-Itahari_Kosi_Zone_Eastern_Region.html'
    UNION ALL SELECT 'Chintan Chautari', 'Restaurant listing describes Nepali and other cuisines. Check the source for current details before visiting.', 'Biratnagar Line, Itahari 56705, Nepal', 'Nepali', 'https://www.tripadvisor.com/Restaurant_Review-g12616297-d24024242-Reviews-Chintan_Chautari-Itahari_Kosi_Zone_Eastern_Region.html'
    UNION ALL SELECT 'Chiya Manthan', 'Public business listing for a local tea and cafe place. Confirm current menu and opening hours with the business.', 'Koshi Highway, Itahari 56705, Nepal', 'Cafe & Tea', 'https://www.google.com/maps/search/?api=1&query=Chiya+Manthan%2C+Itahari'
) AS seed
INNER JOIN categories c ON c.name = seed.category_name
WHERE NOT EXISTS (
    SELECT 1 FROM restaurants existing
    WHERE existing.name = seed.name AND existing.city = 'Itahari'
);

-- ---------------------------------------------------------------
-- Review photos (uploaded alongside a review)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS review_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    review_id INT NOT NULL,
    restaurant_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (review_id) REFERENCES reviews(id) ON DELETE CASCADE,
    FOREIGN KEY (restaurant_id) REFERENCES restaurants(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------
-- Public place suggestions (submitted via suggest_place.php)
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS place_suggestions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    place_name VARCHAR(150) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100),
    food_type VARCHAR(100),
    why TEXT NOT NULL,
    your_name VARCHAR(100) NOT NULL,
    your_email VARCHAR(150) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
