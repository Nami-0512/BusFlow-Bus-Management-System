-- Run this once in phpMyAdmin on an existing Bus Management System database.
-- It creates the table required for individual seat selection. Existing bookings remain valid;
-- the application reserves a number of seats for pre-feature bookings until they are cancelled.
CREATE TABLE IF NOT EXISTS booking_seats (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  bus_id INT NOT NULL,
  travel_date DATE NOT NULL,
  seat_number INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_booking_seat (booking_id, seat_number),
  KEY idx_bus_date_seat (bus_id, travel_date, seat_number),
  CONSTRAINT fk_booking_seats_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
  CONSTRAINT fk_booking_seats_bus FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE
) ENGINE=InnoDB;
