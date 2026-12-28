-- Annapurna Agro Industries - Database Setup
-- Create database first: CREATE DATABASE annapurna_agro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- Then use: USE annapurna_agro;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---- products ----
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category ENUM('broiler','layer','cattle','pig') NOT NULL,
    brand VARCHAR(100) NOT NULL,
    short_description VARCHAR(500) NOT NULL DEFAULT '',
    full_description TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    is_featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---- gallery ----
CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    youtube_url VARCHAR(255) DEFAULT NULL,
    type ENUM('photo','video') NOT NULL,
    category VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---- news ----
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    author VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_published TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---- leadership ----
CREATE TABLE leadership (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    position VARCHAR(150) NOT NULL,
    bio TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    display_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---- contacts ----
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(255) DEFAULT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---- admins ----
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    last_login DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---- technical_support ----
CREATE TABLE technical_support (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category ENUM('khor_management','vaccination','brooding','feed_medicine') NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---- Seed Data ----

-- Create an admin account with a unique password hash before deployment.

-- Sample products (one per category)
INSERT INTO products (name, category, brand, short_description, full_description, image, is_featured) VALUES
('Broiler Starter Feed', 'broiler', 'Dhaulagiri', 'High-protein starter feed for day-old to 3 week broilers.', 'Scientifically formulated with 22-24% protein, essential amino acids, vitamins A, D3, E, and optimal calcium-phosphorus ratio for rapid early growth and strong skeletal development. Contains probiotics for healthy gut flora.', NULL, 1),
('Layer Layer Feed Premium', 'layer', 'Machhapuchhre', 'Balanced feed for maximum egg production and shell strength.', 'Premium layer feed enriched with 3.5% calcium, methionine, lysine, and key trace minerals for consistent daily egg production with strong shells and vibrant yolks.', NULL, 1),
('Cattle Milk Booster', 'cattle', 'Urber', 'Energy-dense feed to boost milk production in dairy cattle.', 'Specially formulated with bypass protein, protected fats, mineral premix, and vitamins to significantly increase milk yield while maintaining body condition score in lactating cattle.', NULL, 1),
('Pig Grower Complete', 'pig', 'Kopila', 'Complete nutritional formula for healthy pig growth.', 'Balanced feed with proper energy-to-protein ratio, added digestive enzymes, and essential minerals for optimal daily weight gain and feed conversion in growing pigs from 25-60 kg.', NULL, 1);

-- Sample news
INSERT INTO news (title, slug, content, author, is_published) VALUES
('Annapurna Agro Expands Distribution to Western Region', 'expands-western-region', 'We are excited to announce the expansion of our product distribution network to Western Nepal. Farmers in the region will now have access to our full range of broiler, layer, cattle, and pig feed products through authorized dealers. This initiative will serve over 2,000 new farming households.', 'Admin', 1),
('New Product Launch: Cattle Health Mix Premium', 'cattle-health-mix-launch', 'Introducing our latest product — Cattle Health Mix Premium, a vitamin and mineral supplemented feed designed for overall cattle health. After 8 months of research and testing, this product is ready for farmers nationwide.', 'Admin', 1);

-- Sample leadership
INSERT INTO leadership (name, position, bio, image, display_order) VALUES
('Ramesh Kumar Shrestha', 'Chairman & Founder', 'A visionary entrepreneur from Rupandehi with over 20 years of experience in agriculture and agribusiness. Founded Annapurna Agro in 2007 with a mission to provide quality feed to Nepali farmers.', NULL, 1),
('Bishnu Prasad Poudel', 'Managing Director', 'Leading operations and strategic growth since 2013. Oversees manufacturing quality, supply chain management, and farmer relations programs.', NULL, 2),
('Durga Bahadur Thapa', 'Technical Head', 'Veterinarian and animal nutrition expert with 15 years of experience. Leads R&D and formulations for all Annapurna Agro product lines.', NULL, 3);

-- ---- site_settings ----
CREATE TABLE IF NOT EXISTS site_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT,
  setting_label VARCHAR(200),
  setting_group VARCHAR(100) DEFAULT 'general',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO site_settings (setting_key, setting_value, setting_label, setting_group) VALUES
('company_name', 'Annapurna Agro Industries Pvt. Ltd.', 'Company Name', 'general'),
('tagline', 'Nepal''s No.1 Feed Manufacturing Company', 'Tagline', 'general'),
('phone_1', '+977-71-5438002', 'Phone Number 1', 'contact'),
('phone_2', '+977-71-5614092', 'Phone Number 2', 'contact'),
('email', 'info@annapurnaagro.com.np', 'Email Address', 'contact'),
('address', 'Madhawaliya VDC-8, Rupandehi, Nepal', 'Full Address', 'contact'),
('address_short', 'Rupandehi, Nepal', 'Short Address', 'contact'),
('whatsapp', '977715438002', 'WhatsApp Number (no + or dashes)', 'contact'),
('office_hours', 'Sunday – Friday: 9:00 AM – 5:00 PM', 'Office Hours', 'contact'),
('map_lat', '27.6244', 'Map Latitude', 'map'),
('map_lng', '83.3748', 'Map Longitude', 'map'),
('map_embed_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3533.3!2d83.3748!3d27.6244!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjfCsDM3JzI3LjgiTiA4M8KwMjInMjkuMyJF!5e0!3m2!1sen!2snp!4v1', 'Google Maps Embed URL', 'map'),
('map_directions_url', 'https://www.google.com/maps/dir/?api=1&destination=27.6244,83.3748', 'Get Directions URL', 'map'),
('map_view_url', 'https://www.google.com/maps?q=27.6244,83.3748', 'View Location URL', 'map'),
('facebook_url', '', 'Facebook Page URL', 'social'),
('instagram_url', '', 'Instagram URL', 'social'),
('youtube_url', '', 'YouTube Channel URL', 'social');

SET FOREIGN_KEY_CHECKS = 1;
