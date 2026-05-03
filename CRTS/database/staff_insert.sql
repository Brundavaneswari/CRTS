-- Staff Members Insert Statements
-- Run this SQL to create staff members in the database

USE crts_db;

-- Insert Staff Members
INSERT INTO staff (staff_id, first_name, last_name, email, phone, department, username, password, role, status) VALUES
('STF001', 'John', 'Smith', 'john.smith@crts.com', '555-0101', 'Infrastructure', 'john.smith', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'active'),
('STF002', 'Sarah', 'Johnson', 'sarah.johnson@crts.com', '555-0102', 'Sanitation', 'sarah.johnson', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'active'),
('STF003', 'Mike', 'Williams', 'mike.williams@crts.com', '555-0103', 'Water Supply', 'mike.williams', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'technician', 'active'),
('STF004', 'Emily', 'Davis', 'emily.davis@crts.com', '555-0104', 'Electricity', 'emily.davis', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'active'),
('STF005', 'Robert', 'Brown', 'robert.brown@crts.com', '555-0105', 'Transportation', 'robert.brown', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'technician', 'active');

-- Insert Admin (if not exists)
INSERT INTO admins (admin_id, first_name, last_name, email, username, password, role, status) VALUES
('ADM001', 'System', 'Admin', 'admin@crts.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 'active');

-- Insert Users (if not exists)
INSERT INTO users (user_id, first_name, last_name, email, phone, address, username, password, role, status) VALUES
('USR001', 'Alice', 'Williams', 'alice.williams@email.com', '555-1001', '123 Main St, City', 'alice.williams', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active'),
('USR002', 'Bob', 'Johnson', 'bob.johnson@email.com', '555-1002', '456 Oak Ave, City', 'bob.johnson', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active'),
('USR003', 'Charlie', 'Davis', 'charlie.davis@email.com', '555-1003', '789 Pine Rd, City', 'charlie.davis', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active'),
('USR004', 'Diana', 'Martinez', 'diana.martinez@email.com', '555-1004', '321 Elm St, City', 'diana.martinez', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active'),
('USR005', 'Edward', 'Garcia', 'edward.garcia@email.com', '555-1005', '654 Maple Dr, City', 'edward.garcia', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', 'active');
