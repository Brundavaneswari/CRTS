-- Sample Data for CRTS
USE crts_db;

-- Insert Categories (use INSERT IGNORE to avoid duplicate errors)
INSERT IGNORE INTO complaint_categories (category_id, category_name, category_description, icon, status) VALUES
('CAT001', 'Infrastructure', 'Issues related to buildings, roads, bridges, and public infrastructure', 'bi-building', 'active'),
('CAT002', 'Sanitation', 'Garbage collection, sewage, and cleanliness issues', 'bi-trash', 'active'),
('CAT003', 'Water Supply', 'Water leakage, supply issues, and drainage problems', 'bi-droplet', 'active'),
('CAT004', 'Electricity', 'Power outages, street light issues, and electrical hazards', 'bi-lightning', 'active'),
('CAT005', 'Transportation', 'Traffic, road safety, and public transport issues', 'bi-car-front', 'active'),
('CAT006', 'Noise Pollution', 'Excessive noise from commercial or industrial areas', 'bi-volume-up', 'active'),
('CAT007', 'Illegal Construction', 'Unauthorized building construction or modifications', 'bi-bricks', 'active'),
('CAT008', 'Environmental', 'Air pollution, tree cutting, and environmental concerns', 'bi-tree', 'active');

-- Insert Priority Levels (use INSERT IGNORE to avoid duplicate errors)
INSERT IGNORE INTO priority_levels (priority_id, priority_name, priority_level, color, description) VALUES
('PRI001', 'Low', 1, '#28a745', 'Non-urgent issues that can be addressed within 7 days'),
('PRI002', 'Medium', 2, '#ffc107', 'Issues that need attention within 3 days'),
('PRI003', 'High', 3, '#fd7e14', 'Important issues that need immediate attention within 24 hours'),
('PRI004', 'Critical', 4, '#dc3545', 'Emergency issues requiring immediate action');

-- Insert Complaint Status (use INSERT IGNORE to avoid duplicate errors)
INSERT IGNORE INTO complaint_status (status_id, status_name, status_color, status_icon, description, order_num) VALUES
('STS001', 'Pending', '#ffc107', 'bi-clock', 'Complaint submitted and waiting for review', 1),
('STS002', 'Under Review', '#17a2b8', 'bi-eye', 'Complaint is being reviewed by admin', 2),
('STS003', 'Assigned', '#6f42c1', 'bi-person-check', 'Complaint assigned to staff', 3),
('STS004', 'In Progress', '#007bff', 'bi-gear', 'Staff is working on the complaint', 4),
('STS005', 'On Hold', '#6c757d', 'bi-pause-circle', 'Complaint is temporarily paused', 5),
('STS006', 'Resolved', '#28a745', 'bi-check-circle', 'Complaint has been resolved', 6),
('STS007', 'Rejected', '#dc3545', 'bi-x-circle', 'Complaint rejected', 7);

-- Insert Users (with status field)
INSERT IGNORE INTO users (user_id, first_name, last_name, email, phone, address, username, password, role, status, email_verified) VALUES
('USR001', 'John', 'Smith', 'john.smith@example.com', '555-0101', '123 Main St, City', 'johnsmith', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active', 1),
('USR002', 'Sarah', 'Johnson', 'sarah.johnson@example.com', '555-0102', '456 Oak Ave, Town', 'sarahjohnson', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active', 1),
('USR003', 'Michael', 'Brown', 'michael.brown@example.com', '555-0103', '789 Pine Rd, Village', 'michaelbrown', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active', 1),
('USR004', 'Emily', 'Davis', 'emily.davis@example.com', '555-0104', '321 Elm St, City', 'emilydavis', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'inactive', 1),
('USR005', 'David', 'Wilson', 'david.wilson@example.com', '555-0105', '654 Maple Dr, Town', 'davidwilson', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'suspended', 0);

-- Insert System Settings (use INSERT IGNORE to avoid duplicate errors)
INSERT IGNORE INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('site_name', 'CRTS', 'text', 'System name'),
('site_title', 'Complaint Registration & Tracking System', 'text', 'System title'),
('site_logo', 'logo.png', 'text', 'Logo filename'),
('email_from', 'noreply@crts.com', 'email', 'From email address'),
('email_notifications', '1', 'boolean', 'Enable email notifications'),
('dark_mode', '0', 'boolean', 'Enable dark mode by default'),
('items_per_page', '10', 'number', 'Items per page for pagination'),
('date_format', 'Y-m-d', 'text', 'Date format'),
('time_format', 'H:i:s', 'text', 'Time format');

-- Update Admin password (Password: password - bcrypt hash)
UPDATE admins SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE admin_id = 'ADM001';

-- Update Staff passwords (Password: password - bcrypt hash)
UPDATE staff SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE staff_id = 'STF001';
UPDATE staff SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE staff_id = 'STF002';
UPDATE staff SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE staff_id = 'STF003';
