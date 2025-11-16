-- PetCare Database Schema
CREATE DATABASE IF NOT EXISTS petcare_db;
USE petcare_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Shelters table
CREATE TABLE shelters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100),
    capacity INT DEFAULT 0,
    contact_person VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pets table
CREATE TABLE pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    species ENUM('Dog', 'Cat', 'Bird', 'Rabbit', 'Other') NOT NULL,
    breed VARCHAR(100),
    age INT,
    gender ENUM('Male', 'Female') NOT NULL,
    size ENUM('Small', 'Medium', 'Large') DEFAULT 'Medium',
    weight DECIMAL(5,2),
    color VARCHAR(50),
    description TEXT,
    health_status TEXT,
    vaccinated BOOLEAN DEFAULT FALSE,
    neutered BOOLEAN DEFAULT FALSE,
    microchipped BOOLEAN DEFAULT FALSE,
    special_needs TEXT,
    behavior_notes TEXT,
    adoption_fee DECIMAL(10,2) DEFAULT 0,
    status ENUM('Available', 'Adopted', 'Foster', 'Medical') DEFAULT 'Available',
    shelter_id INT,
    photos JSON,
    medical_docs JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (shelter_id) REFERENCES shelters(id)
);

-- Adoption Applications table
CREATE TABLE adoption_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    pet_id INT NOT NULL,
    status ENUM('Submitted', 'Under Review', 'Approved', 'Rejected', 'Completed') DEFAULT 'Submitted',
    application_data JSON,
    notes TEXT,
    fee_paid DECIMAL(10,2) DEFAULT 0,
    documents JSON,
    home_check_date DATE,
    home_check_status ENUM('Pending', 'Passed', 'Failed'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (pet_id) REFERENCES pets(id)
);

-- Medical Records table
CREATE TABLE medical_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    treatment_date DATE,
    vet_name VARCHAR(100),
    documents JSON,
    cost DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pet_id) REFERENCES pets(id)
);

-- Bookings table
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    pet_id INT,
    type ENUM('Vet Appointment', 'Grooming', 'Training', 'Consultation') NOT NULL,
    booking_date DATETIME NOT NULL,
    status ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
    notes TEXT,
    cost DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (pet_id) REFERENCES pets(id)
);

-- Volunteers table
CREATE TABLE volunteers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    volunteer_type ENUM('Foster', 'Event Helper', 'Transport', 'Administrative') NOT NULL,
    availability TEXT,
    experience TEXT,
    approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Donations table
CREATE TABLE donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100),
    receipt_id VARCHAR(100),
    donation_type ENUM('One-time', 'Monthly', 'Annual') DEFAULT 'One-time',
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Messages table
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    application_id INT,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    read_status BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id),
    FOREIGN KEY (receiver_id) REFERENCES users(id),
    FOREIGN KEY (application_id) REFERENCES adoption_applications(id)
);

-- Notifications table
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('Application', 'Booking', 'General', 'Medical') DEFAULT 'General',
    read_status BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert default admin user
INSERT INTO users (name, email, password, role, verified) VALUES 
('Admin User', 'admin@petcare.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', TRUE);

-- Insert sample shelter
INSERT INTO shelters (name, location, address, phone, email, capacity, contact_person) VALUES 
('Happy Paws Shelter', 'Downtown', '123 Pet Street, City Center', '+1234567890', 'contact@happypaws.com', 50, 'John Smith');

-- Insert sample pets
INSERT INTO pets (name, species, breed, age, gender, size, description, health_status, vaccinated, neutered, shelter_id, photos) VALUES 
('Buddy', 'Dog', 'Golden Retriever', 3, 'Male', 'Large', 'Friendly and energetic dog, great with kids', 'Healthy', TRUE, TRUE, 1, '["buddy1.jpg", "buddy2.jpg"]'),
('Luna', 'Cat', 'Persian', 2, 'Female', 'Medium', 'Calm and affectionate cat, loves to cuddle', 'Healthy', TRUE, TRUE, 1, '["luna1.jpg", "luna2.jpg"]'),
('Max', 'Dog', 'Labrador Mix', 4, 'Male', 'Large', 'Active and loyal companion, needs daily exercise', 'Healthy', TRUE, FALSE, 1, '["max1.jpg"]');
