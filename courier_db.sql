-- Courier Management System Database Schema
-- Database: courier_db

CREATE DATABASE IF NOT EXISTS courier_db;
USE courier_db;

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Staff table
CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Consignments table
CREATE TABLE IF NOT EXISTS consignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tracking_id VARCHAR(20) UNIQUE NOT NULL,
    sender_name VARCHAR(100) NOT NULL,
    sender_phone VARCHAR(20) NOT NULL,
    sender_address TEXT NOT NULL,
    sender_city VARCHAR(50) NOT NULL,
    sender_state VARCHAR(50) NOT NULL,
    sender_pincode VARCHAR(10) NOT NULL,
    receiver_name VARCHAR(100) NOT NULL,
    receiver_phone VARCHAR(20) NOT NULL,
    receiver_address TEXT NOT NULL,
    receiver_city VARCHAR(50) NOT NULL,
    receiver_state VARCHAR(50) NOT NULL,
    receiver_pincode VARCHAR(10) NOT NULL,
    package_type VARCHAR(50) NOT NULL,
    weight DECIMAL(10,2) NOT NULL,
    dimensions VARCHAR(50),
    description TEXT,
    declared_value DECIMAL(10,2),
    delivery_type ENUM('standard', 'express', 'overnight') DEFAULT 'standard',
    status ENUM('pending', 'picked', 'in_transit', 'out_for_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
    current_location VARCHAR(100),
    expected_delivery_date DATE,
    actual_delivery_date DATE,
    assigned_staff_id INT,
    created_by_admin_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_staff_id) REFERENCES staff(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by_admin_id) REFERENCES admins(id) ON DELETE SET NULL
);

-- Consignment tracking history
CREATE TABLE IF NOT EXISTS tracking_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    consignment_id INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    location VARCHAR(100),
    description TEXT,
    updated_by_staff_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (consignment_id) REFERENCES consignments(id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by_staff_id) REFERENCES staff(id) ON DELETE SET NULL
);

-- Insert default admin user
INSERT INTO admins (username, password, email, full_name) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@courier.com', 'System Administrator')
ON DUPLICATE KEY UPDATE username = username;

-- Insert default staff user
INSERT INTO staff (username, password, email, full_name, phone, address) VALUES 
('staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff@courier.com', 'Demo Staff', '9876543210', '123 Office Street, City')
ON DUPLICATE KEY UPDATE username = username;

-- Insert sample consignments
INSERT INTO consignments (
    tracking_id, sender_name, sender_phone, sender_address, sender_city, sender_state, sender_pincode,
    receiver_name, receiver_phone, receiver_address, receiver_city, receiver_state, receiver_pincode,
    package_type, weight, description, delivery_type, status, current_location,
    expected_delivery_date, created_by_admin_id
) VALUES 
('CRT2024ABC12345', 'John Doe', '9876543210', '123 Main St, Delhi', 'Delhi', 'Delhi', '110001',
 'Jane Smith', '9876543211', '456 Park Ave, Mumbai', 'Mumbai', 'Maharashtra', '400001',
 'Document', 0.5, 'Important documents', 'express', 'in_transit', 'Mumbai Hub',
 DATE_ADD(CURDATE(), INTERVAL 2 DAY), 1),
 
('CRT2024DEF67890', 'Alice Johnson', '9876543212', '789 Cross Road, Bangalore', 'Bangalore', 'Karnataka', '560001',
 'Bob Wilson', '9876543213', '321 Circle St, Chennai', 'Chennai', 'Tamil Nadu', '600001',
 'Package', 2.5, 'Electronics items', 'standard', 'delivered', 'Delivered',
 DATE_SUB(CURDATE(), INTERVAL 1 DAY), 1),
 
('CRT2024GHI11111', 'Charlie Brown', '9876543214', '555 Market St, Kolkata', 'Kolkata', 'West Bengal', '700001',
 'Diana Prince', '9876543215', '777 Garden Ave, Hyderabad', 'Hyderabad', 'Telangana', '500001',
 'Fragile', 1.2, 'Glass items - Handle with care', 'overnight', 'out_for_delivery', 'Hyderabad Hub',
 CURDATE(), 1);

-- Insert tracking history for sample consignments
INSERT INTO tracking_history (consignment_id, status, location, description) VALUES
(1, 'pending', 'Delhi', 'Consignment created and awaiting pickup'),
(1, 'picked', 'Delhi', 'Package picked up from sender'),
(1, 'in_transit', 'Mumbai Hub', 'Package in transit to destination'),
(2, 'pending', 'Bangalore', 'Consignment created and awaiting pickup'),
(2, 'picked', 'Bangalore', 'Package picked up from sender'),
(2, 'in_transit', 'Chennai Hub', 'Package in transit to destination'),
(2, 'out_for_delivery', 'Chennai', 'Package out for delivery'),
(2, 'delivered', 'Chennai', 'Package successfully delivered'),
(3, 'pending', 'Kolkata', 'Consignment created and awaiting pickup'),
(3, 'picked', 'Kolkata', 'Package picked up from sender'),
(3, 'in_transit', 'Hyderabad Hub', 'Package in transit to destination'),
(3, 'out_for_delivery', 'Hyderabad', 'Package out for delivery');

-- Create indexes for better performance
CREATE INDEX idx_tracking_id ON consignments(tracking_id);
CREATE INDEX idx_status ON consignments(status);
CREATE INDEX idx_assigned_staff ON consignments(assigned_staff_id);
CREATE INDEX idx_consignment_id ON tracking_history(consignment_id);
CREATE INDEX idx_created_at ON consignments(created_at);
CREATE INDEX idx_staff_username ON staff(username);
CREATE INDEX idx_admin_username ON admins(username);
