-- MySQL create tables for Airline Booking (use in MySQL if preferred)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'user'
);
CREATE TABLE flights (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50),
  src VARCHAR(100),
  dst VARCHAR(100),
  price DECIMAL(12,2)
);
CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  flight_id INT,
  booked_at DATETIME,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (flight_id) REFERENCES flights(id)
);
-- Insert sample users (passwords are plaintext examples; hash them before use)
INSERT INTO users (username,password,role) VALUES ('admin', '$2y$10$examplehash', 'admin');
INSERT INTO users (username,password,role) VALUES ('user', '$2y$10$examplehash2', 'user');
