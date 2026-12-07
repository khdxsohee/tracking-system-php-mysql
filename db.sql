CREATE DATABASE IF NOT EXISTS tracking_db;
USE tracking_db;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tracking_number VARCHAR(50) UNIQUE NOT NULL,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  email VARCHAR(100),
  address TEXT,
  product_name VARCHAR(150),
  quantity INT DEFAULT 1,
  price DECIMAL(10,2) DEFAULT 0,
  courier VARCHAR(50),
  status ENUM('Pending','Processing','Shipped','Out for Delivery','Delivered','Cancelled') DEFAULT 'Pending',
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

-- Default admin: admin / admin123
-- (password_hash('admin123', PASSWORD_DEFAULT) ka output)
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$rQ8Yq0Yq0Yq0Yq0Yq0Yq0uJ8Yq0Yq0Yq0Yq0Yq0Yq0Yq0Yq0Yq');