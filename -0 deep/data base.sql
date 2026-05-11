-- Insert admin user (password: admin123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@travel.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');

-- Insert regular test user (password: user123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', 'user');

-- Insert sample voyages
INSERT INTO voyages (destination, description, price, duration, start_date, end_date, available_seats, image_url) VALUES
('Paris, France', 'Romantic getaway to the City of Lights. Visit Eiffel Tower, Louvre Museum, and enjoy French cuisine.', 899.00, 5, '2025-06-15', '2025-06-20', 15, 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34'),
('Tokyo, Japan', 'Experience futuristic technology and ancient traditions. Includes Tokyo Tower, Shibuya, and sushi making class.', 1299.00, 7, '2025-07-10', '2025-07-17', 20, 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf'),
('New York, USA', 'The Big Apple adventure! Visit Times Square, Central Park, Statue of Liberty, and Broadway shows.', 1099.00, 6, '2025-08-05', '2025-08-11', 12, 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9'),
('Bali, Indonesia', 'Tropical paradise with beautiful beaches, rice terraces, and spiritual temples.', 749.00, 8, '2025-09-20', '2025-09-28', 25, 'https://images.unsplash.com/photo-1537996194471-e657df975ab4'),
('Rome, Italy', 'Historical journey through the Roman Empire. Colosseum, Vatican City, and authentic pasta making.', 949.00, 5, '2025-10-01', '2025-10-06', 18, 'https://images.unsplash.com/photo-1552832230-c0197dd311b5');

SHOW TABLES;

DESCRIBE users;
DESCRIBE voyages;
DESCRIBE reservations;
DROP TABLE IF EXISTS user;

-- Check structure of the correct users table
DESCRIBE users;

-- Check if data exists in users
SELECT * FROM users;

-- Make sure reservations properly references users
SHOW CREATE TABLE reservations;