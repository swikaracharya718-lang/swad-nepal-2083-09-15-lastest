-- Apply once to an existing SWAD-NEPAL Original database.
-- New installations should import database.sql instead.
USE `SWAD-NEPAL Original`;

ALTER TABLE restaurants
    ADD COLUMN IF NOT EXISTS source_url VARCHAR(500) DEFAULT NULL AFTER cover_image;

ALTER TABLE restaurants
    MODIFY price_range ENUM('unknown', 'cheap', 'mid', 'premium') NOT NULL DEFAULT 'unknown';

INSERT IGNORE INTO categories (name) VALUES
('Fast Food'),
('Cafe & Tea');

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
