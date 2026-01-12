-- Create database
CREATE DATABASE IF NOT EXISTS network_fault_system;
USE network_fault_system;

-- Users table
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    user_type ENUM('student', 'staff', 'admin') NOT NULL,
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active'
);

-- Fault categories table
CREATE TABLE fault_categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL,
    description TEXT,
    priority_level ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium'
);

-- Fault reports table
CREATE TABLE fault_reports (
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(100) NOT NULL,
    severity ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    status ENUM('pending', 'in_progress', 'resolved', 'closed') DEFAULT 'pending',
    assigned_to INT,
    reported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    resolution_notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (category_id) REFERENCES fault_categories(category_id),
    FOREIGN KEY (assigned_to) REFERENCES users(user_id)
);

-- Insert default fault categories
INSERT INTO fault_categories (category_name, description, priority_level) VALUES
('Wi-Fi', 'Wireless network connectivity issues', 'medium'),
('LAN', 'Local Area Network problems', 'high'),
('Server', 'Server-related issues and downtime', 'critical'),
('Internet Outage', 'Complete internet connectivity loss', 'critical');

-- Create admin user (password: admin123)
INSERT INTO users (username, password, email, full_name, user_type) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@gctu.edu.gh', 'System Administrator', 'admin');

-- Insert sample data for testing
INSERT INTO users (username, password, email, full_name, user_type, phone) VALUES
('john_doe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'john@gctu.edu.gh', 'John Doe', 'student', '0241234567'),
('jane_staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'jane@gctu.edu.gh', 'Jane Smith', 'staff', '0551234567');

-- Insert sample fault reports
INSERT INTO fault_reports (user_id, category_id, title, description, location, severity) VALUES
(2, 1, 'Wi-Fi not working in Library', 'Cannot connect to campus Wi-Fi in the main library', 'Main Library', 'medium'),
(2, 3, 'Server down - cannot access student portal', 'Student portal showing 500 error', 'Computer Lab 1', 'high'),
(3, 2, 'LAN connection intermittent', 'Ethernet connection keeps dropping', 'Admin Block', 'medium');
