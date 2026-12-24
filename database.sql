-- BlueHorizon Lines database. Import once with phpMyAdmin (Import tab).
-- All prices and people are fictional sample data.
-- On web hosting, delete the next two lines and import into the database your host gives you.
CREATE DATABASE IF NOT EXISTS bluehorizon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bluehorizon;

DROP TABLE IF EXISTS documents, tracking_updates, bookings, quotes, vessel_schedules, rates, container_types, ports, enquiries, users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  remember_hash CHAR(64) NULL, remember_expires DATETIME NULL,
  reset_hash CHAR(64) NULL, reset_expires DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE ports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code CHAR(5) NOT NULL UNIQUE,
  name VARCHAR(80) NOT NULL,
  country VARCHAR(60) NOT NULL,
  latitude DECIMAL(8,4) NOT NULL,
  longitude DECIMAL(8,4) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE container_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  dimensions VARCHAR(60) NOT NULL,
  capacity VARCHAR(30) NOT NULL,
  max_payload_kg INT NOT NULL,
  best_for VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE rates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  container_type_id INT NOT NULL UNIQUE,
  base_price DECIMAL(10,2) NOT NULL,
  per_nm DECIMAL(8,2) NOT NULL,
  per_tonne DECIMAL(8,2) NOT NULL,
  FOREIGN KEY (container_type_id) REFERENCES container_types(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE quotes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  origin_port_id INT NOT NULL,
  destination_port_id INT NOT NULL,
  container_type_id INT NOT NULL,
  quantity INT NOT NULL,
  weight_kg DECIMAL(12,2) NOT NULL,
  addons VARCHAR(100) NOT NULL DEFAULT '',
  total DECIMAL(14,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (origin_port_id) REFERENCES ports(id),
  FOREIGN KEY (destination_port_id) REFERENCES ports(id),
  FOREIGN KEY (container_type_id) REFERENCES container_types(id)
) ENGINE=InnoDB;

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tracking_id VARCHAR(20) NULL UNIQUE,
  user_id INT NOT NULL,
  quote_id INT NOT NULL UNIQUE,
  cargo_description VARCHAR(255) NOT NULL,
  consignee_name VARCHAR(80) NOT NULL,
  consignee_address VARCHAR(255) NOT NULL,
  pickup_date DATE NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'Booked',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (quote_id) REFERENCES quotes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tracking_updates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  status VARCHAR(30) NOT NULL,
  location VARCHAR(100) NOT NULL DEFAULT '',
  note VARCHAR(255) NOT NULL DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  original_name VARCHAR(150) NOT NULL,
  stored_name VARCHAR(80) NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE vessel_schedules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vessel_name VARCHAR(80) NOT NULL,
  voyage_no VARCHAR(20) NOT NULL,
  origin_port_id INT NOT NULL,
  destination_port_id INT NOT NULL,
  departure_date DATE NOT NULL,
  arrival_date DATE NOT NULL,
  FOREIGN KEY (origin_port_id) REFERENCES ports(id),
  FOREIGN KEY (destination_port_id) REFERENCES ports(id)
) ENGINE=InnoDB;

CREATE TABLE enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL,
  subject VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Logins: admin@bluehorizon.test / Admin@123  and  demo@bluehorizon.test / Demo@123
INSERT INTO users (id, name, email, phone, password_hash, role) VALUES
(1, 'Site Admin', 'admin@bluehorizon.test', '9000000001', '$2y$10$fZi2QuEE4uliTS78MWR64.hGRc25fAIgUROT0qN3VQ92fF6ZiyaZ.', 'admin'),
(2, 'Demo Customer', 'demo@bluehorizon.test', '9000000002', '$2y$10$kryqs5Uxq/ZHIZr9xnp3eeM2FJ9LklPYhBU0LtqFEcCbvWJ19VXBK', 'customer');

INSERT INTO ports (id, code, name, country, latitude, longitude) VALUES
(1,'INNSA','Nhava Sheva (JNPT)','India',18.9500,72.9500),
(2,'INMUN','Mundra','India',22.7400,69.7000),
(3,'INMAA','Chennai','India',13.1000,80.3000),
(4,'INCOK','Kochi','India',9.9700,76.2700),
(5,'INCCU','Kolkata','India',22.5400,88.3100),
(6,'INVTZ','Visakhapatnam','India',17.6900,83.2900),
(7,'AEJEA','Jebel Ali','UAE',25.0100,55.0600),
(8,'SGSIN','Singapore','Singapore',1.2600,103.8400),
(9,'LKCMB','Colombo','Sri Lanka',6.9500,79.8400),
(10,'CNSHA','Shanghai','China',31.2300,121.4900),
(11,'NLRTM','Rotterdam','Netherlands',51.9500,4.1400),
(12,'DEHAM','Hamburg','Germany',53.5400,9.9700),
(13,'USNYC','New York','USA',40.6700,-74.0400),
(14,'USLAX','Los Angeles','USA',33.7300,-118.2600);

INSERT INTO container_types (id, name, dimensions, capacity, max_payload_kg, best_for) VALUES
(1,'20ft Standard','5.9 x 2.35 x 2.39 m','33 m³',28000,'Heavy, dense cargo'),
(2,'40ft Standard','12.0 x 2.35 x 2.39 m','67 m³',26500,'General cargo and furniture'),
(3,'40ft High Cube','12.0 x 2.35 x 2.69 m','76 m³',26500,'Light, bulky goods'),
(4,'20ft Reefer','5.4 x 2.29 x 2.27 m','28 m³',27000,'Food and pharmaceuticals'),
(5,'40ft Open Top','12.0 x 2.35 x 2.32 m','65 m³',26000,'Tall cargo loaded by crane'),
(6,'40ft Flat Rack','12.1 x 2.40 x 1.95 m','Open sided',39000,'Heavy machinery and project cargo'),
(7,'LCL (shared space)','Shared container','Up to 15 m³',8000,'Small consignments');

INSERT INTO rates (container_type_id, base_price, per_nm, per_tonne) VALUES
(1,28000,14,450),(2,42000,21,450),(3,46000,23,450),(4,52000,30,600),
(5,50000,26,550),(6,62000,32,700),(7,9000,6,900);

INSERT INTO vessel_schedules (vessel_name, voyage_no, origin_port_id, destination_port_id, departure_date, arrival_date) VALUES
('BH Sagar','BH101E',1,8,'2027-01-05','2027-01-13'),
('BH Sagar','BH102W',8,1,'2027-01-16','2027-01-24'),
('BH Neelam','BH210W',1,7,'2027-01-08','2027-01-12'),
('BH Neelam','BH211W',2,7,'2027-01-22','2027-01-26'),
('BH Pearl','BH305E',3,8,'2027-01-10','2027-01-16'),
('BH Pearl','BH306E',3,10,'2027-02-02','2027-02-16'),
('BH Coral','BH402W',1,11,'2027-01-15','2027-02-07'),
('BH Coral','BH403W',2,12,'2027-02-12','2027-03-09'),
('BH Horizon','BH501S',4,9,'2027-01-07','2027-01-09'),
('BH Horizon','BH502W',1,13,'2027-02-20','2027-03-20'),
('BH Triton','BH601E',10,14,'2027-01-28','2027-02-14'),
('BH Triton','BH602E',5,9,'2027-02-05','2027-02-10');

-- One sample shipment so tracking works immediately: BHL2026000001
INSERT INTO quotes (id, user_id, origin_port_id, destination_port_id, container_type_id, quantity, weight_kg, addons, total)
VALUES (1, 2, 1, 7, 1, 1, 12000, 'insurance,customs', 64981.53);
INSERT INTO bookings (id, tracking_id, user_id, quote_id, cargo_description, consignee_name, consignee_address, pickup_date, status)
VALUES (1, 'BHL2026000001', 2, 1, 'Cotton textiles', 'Sample Trading LLC', 'Jebel Ali Free Zone, Dubai', '2026-12-18', 'In Transit');
INSERT INTO tracking_updates (booking_id, status, location, note, created_at) VALUES
(1,'Booked','Navi Mumbai','Booking confirmed','2026-12-16 10:00:00'),
(1,'Picked Up','Pune','Container collected','2026-12-18 09:30:00'),
(1,'At Origin Port','Nhava Sheva','Gated in','2026-12-19 17:15:00'),
(1,'In Transit','Arabian Sea','Vessel sailed','2026-12-21 06:00:00');
