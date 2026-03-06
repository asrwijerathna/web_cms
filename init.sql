CREATE DATABASE IF NOT EXISTS la_web_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE la_web_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL
);

CREATE TABLE IF NOT EXISTS pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    title VARCHAR(255) NOT NULL,
    content LONGTEXT NULL,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content LONGTEXT NULL,
    image_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS downloads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL,
    menu_location ENUM('header_nav', 'footer_nav') NOT NULL,
    order_index INT DEFAULT 0
);

-- Insert a default admin user (password: admin123)
-- MD5/Bcrypt hashing would be handled via PHP, setting a hardcoded bcrypt hash for "admin123"
INSERT IGNORE INTO users (username, password, role) VALUES ('admin', '$2y$10$wJk6d7n15yX4P8jXkOz85On8XhL/c5yGZz.0c7f.7z/.qZG.XqI/C', 'admin');

-- Default Settings
INSERT IGNORE INTO settings (setting_key, setting_value) VALUES 
('site_name_en', 'Government Institute'),
('site_name_si', 'රාජ්‍ය ආයතනය'),
('site_name_ta', 'அரசு நிறுவனம்'),
('logo_path', 'assets/images/default_logo.png'),
('footer_description', 'Official website of the Government Institute.'),
('contact_email', 'info@gov.lk'),
('contact_phone', '011-2345678');

-- Default Pages
INSERT IGNORE INTO pages (slug, title, content) VALUES
('about-us', 'About Us', '<p>Welcome to the Government Institute.</p>'),
('services', 'Services', '<p>Our services include...</p>'),
('contact', 'Contact Us', '<p>Get in touch with us.</p>');

-- Default Menu Items
INSERT IGNORE INTO menu_items (label, url, menu_location, order_index) VALUES
('Home', 'index.php', 'header_nav', 1),
('News', 'news.php', 'header_nav', 2),
('Downloads', 'downloads.php', 'header_nav', 3),
('Services', 'page.php?slug=services', 'header_nav', 4),
('About Us', 'page.php?slug=about-us', 'header_nav', 5),
('Contact Us', 'page.php?slug=contact', 'header_nav', 6);
