-- ============================================
-- PHP BLOG SYSTEM DATABASE STRUCTURE
-- ============================================

CREATE DATABASE IF NOT EXISTS phpblog CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE phpblog;

-- USERS TABLE
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(150),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Example admin user (password: admin123)
INSERT INTO users (username, password_hash, name)
VALUES ('admin', '$2y$10$RdlLa5.QYYyWvQxI6KaFe.HfhlhErHdyXMKJSm9E/zSo7vf2jE4Jq', 'Administrator');

-- CATEGORIES TABLE
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) UNIQUE NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name, description)
VALUES
('Technology', 'Latest trends in technology.'),
('Programming', 'Coding tutorials and news.'),
('Web Design', 'Design and UX tips.');

-- POSTS TABLE
CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  content TEXT NOT NULL,
  image VARCHAR(255),
  category_id INT NOT NULL,
  views INT DEFAULT 0,
  status ENUM('draft', 'published') DEFAULT 'draft',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

INSERT INTO posts (title, content, image, category_id, status)
VALUES
('Welcome to Our Blog', 'This is your first post! You can edit or delete it from the admin panel.', NULL, 1, 'published'),
('Learning PHP Step by Step', 'A guide for beginners who want to learn PHP programming.', NULL, 2, 'published');

-- COMMENTS TABLE
CREATE TABLE comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  post_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  comment TEXT NOT NULL,
  status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

INSERT INTO comments (post_id, name, email, comment, status)
VALUES
(1, 'John Doe', 'john@example.com', 'Great article! Looking forward to more.', 'approved'),
(2, 'Jane Smith', 'jane@example.com', 'Very helpful for beginners. Thanks!', 'approved');

-- END OF FILE
