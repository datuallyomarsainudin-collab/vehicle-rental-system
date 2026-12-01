CREATE DATABASE IF NOT EXISTS vehicle_rental_db;
USE vehicle_rental_db;

CREATE TABLE rentals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    vehicle_plate VARCHAR(20) NOT NULL,
    rental_start DATE NOT NULL,
    return_date DATE NOT NULL
);

-- Fictional sample records
INSERT INTO rentals (customer_name, vehicle_plate, rental_start, return_date) VALUES
    ('Avery Tan', 'ABC-1234', '2026-11-10', '2026-11-12'),
    ('Blake Santos', 'XYZ-7890', '2026-11-15', '2026-11-20'),
    ('Drew Fernandez', 'JKL-4567', '2026-12-01', '2026-12-03'),
    ('Quinn Aquino', 'MNO-2468', '2026-12-05', '2026-12-06');
