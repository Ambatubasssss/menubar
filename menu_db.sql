-- Create database
CREATE DATABASE IF NOT EXISTS menu_db;

-- Use the database
USE menu_db;

-- Create table: site_settings
-- This table stores key/value settings (including HTML and CSS) that your PHP pages can fetch.
CREATE TABLE IF NOT EXISTS site_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) UNIQUE,
  setting_value LONGTEXT
);

-- Insert setting: navbar_css
-- Simple horizontal navbar styling.
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'navbar_css',
  '.navbar {
  background: #0066cc;
  padding: 12px 16px;
}

.navbar a {
  color: #ffffff;
  text-decoration: none;
  margin-right: 16px;
  font-family: Arial, sans-serif;
  font-size: 16px;
}

.navbar a:hover {
  text-decoration: underline;
}'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Insert setting: navbar_html
INSERT INTO site_settings (setting_key, setting_value)
VALUES (
  'navbar_html',
  '<nav class="navbar">
  <a href="index.php">Home</a>
  <a href="news.php">News</a>
  <a href="contact.php">Contact</a>
  <a href="about.php">About</a>
</nav>'
)
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
