CREATE DATABASE rock_concert_db;
USE rock_concert_db;

CREATE TABLE attendances (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    concert_name VARCHAR(100),
    venue VARCHAR(100),
    concert_date DATE,
    attendee_name VARCHAR(100),
    ticket_type VARCHAR(50),
    price DECIMAL(10,2)
);

INSERT INTO attendances (concert_name, venue, concert_date, attendee_name, ticket_type, price)
VALUES
('RockFest 2025', 'Manila Arena', '2025-06-15', 'Juan Dela Cruz', 'VIP', 5000.00),
('RockFest 2025', 'Manila Arena', '2025-06-15', 'Maria Santos', 'Regular', 1500.00),
('Metal Night', 'Cavite Coliseum', '2025-07-20', 'Pedro Reyes', 'VIP', 4500.00),
('Indie Jam', 'Tagaytay Grounds', '2025-08-10', 'Ana Lopez', 'Regular', 1200.00);