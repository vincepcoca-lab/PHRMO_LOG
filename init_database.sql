-- Document Logbook System Database Schema
-- Run this script to initialize the database

CREATE DATABASE IF NOT EXISTS logbook_db;
USE logbook_db;

-- Received Documents Table
CREATE TABLE IF NOT EXISTS received_documents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    document_no VARCHAR(255) NOT NULL,
    date_received DATETIME NOT NULL,
    type_of_document VARCHAR(255) NOT NULL,
    control_no VARCHAR(100) NOT NULL UNIQUE,
    subject TEXT NOT NULL,
    to_person VARCHAR(255),
    released_by VARCHAR(255),
    dated DATE,
    routed_to VARCHAR(255),
    date_time_routed DATETIME,
    remarks VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_control_no (control_no),
    INDEX idx_date_received (date_received),
    INDEX idx_type (type_of_document)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Released Documents Table
CREATE TABLE IF NOT EXISTS released_documents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    date_received DATETIME,
    office_client VARCHAR(255) NOT NULL,
    type_of_document VARCHAR(255) NOT NULL,
    control_no VARCHAR(100),
    purpose TEXT,
    office VARCHAR(255),
    responsible_person VARCHAR(255),
    date_time_released DATETIME,
    released_to VARCHAR(255),
    remarks VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_control_no (control_no),
    INDEX idx_date_received (date_received),
    INDEX idx_office_client (office_client)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- File Records Table (201 Files)
CREATE TABLE IF NOT EXISTS file_records (
    id INT PRIMARY KEY AUTO_INCREMENT,
    office VARCHAR(255) NOT NULL,
    file_type VARCHAR(255) NOT NULL,
    covered_period VARCHAR(255),
    date_time_received DATETIME,
    date_time_routed DATETIME,
    remarks VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_office (office),
    INDEX idx_file_type (file_type),
    INDEX idx_date_received (date_time_received)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Data - Received Documents
INSERT INTO received_documents 
(document_no, date_received, type_of_document, control_no, subject, to_person, released_by, dated, routed_to, date_time_routed, remarks) 
VALUES 
('Memo No. 81-2026', '2026-07-20 09:24:00', 'BIOMETRIC EXEMPTION', 'BIO-1', 'WFH-Excuse from biometric effective July 1,2026-Dec. 31,2026', 'Emelito L.Bolonia', 'PGO', '2026-07-10', 'Sarah May Laurente', '2026-07-20 10:00:00', 'Forwarded'),
('Communication', '2026-07-20 10:23:00', 'INTENT TO RETIRE', 'COM-1', 'Effective December 31.2027- Last day of work', 'Romy C. Barrera', 'OPAG', '2026-07-19', 'Sarah May Laurente', '2026-07-20 10:30:00', 'Forwarded'),
('Loan Application', '2026-07-20 12:38:00', 'PAG-IBIG LOAN', 'PIL-1', 'For Approval', 'Alshane Angel M. Arpon', '-', '2026-07-20', 'Evan Ryan Mandangan', '2026-07-20 01:26:00', 'Acted'),
('', '2026-07-20 01:44:00', 'STATEMENT OF SALARY SAVINGS', 'SOSS-1', 'For Salaries of COS of Doctor (for the Month of June 2026)', 'Cortes Municipal Hospital', '-', '-', 'Nanita Villones', '2026-07-20 01:49:00', 'Acted'),
('Loan Application', '2026-07-20 03:20:00', 'PAG-IBIG LOAN', 'PIL-2', 'For Approval', 'Myrrh Jasmine Morse', '-', '2026-07-20', 'Ace R. Orcullo', '2026-07-20 03:15:00', 'Acted'),
('Memo Order No.58-2026', '2026-07-20 03:52:00', 'COMMUNICATION', 'COM-2', 'Temporary Road closure from NBI to the Main Entrance of Capitol Grounds effective July 18,2026 until lifted', 'All Capitol Employees', 'PGO', '2026-07-17', 'Ace R. Orcullo', '2026-07-20 04:07:00', 'Forwarded'),
('Job Application', '2026-07-20 04:55:00', 'APPLICATION', 'APP-1', 'Intent to apply for the position Asst. Prov\'l ENR Officer', 'Xiara M. Lincuna', '-', '2026-07-17', 'Korina Avila', '2026-07-21 08:20:00', 'Forwarded'),
('Communication', '2026-07-21 10:33:00', 'COMMUNICATION', 'COM-3', 'Invite to attend Meeting of the Committee Good on Gov\'t,Public Ethics and Accoutabilty on July 21,2026 @10am@SP Session Hall Telaje Tandag', 'Ace R. Orcullo', 'OSSP', '2026-07-20', 'Ace R. Orcullo', '2026-07-21 10:40:00', 'Forwarded');

-- Sample Data - Released Documents
INSERT INTO released_documents 
(date_received, office_client, type_of_document, control_no, purpose, office, responsible_person, date_time_released, released_to, remarks) 
VALUES 
('2026-07-20', 'Patrick P. Pacheco', 'Certificate of Employment', 'COE-1', 'Employment', 'PASSO', 'Dr Ariel A. Gera', '2026-07-20 09:34:00', 'Joan Pia', 'Released'),
('2026-07-20', 'Apple Grace Espinoza', 'Plantilla of Personnel', 'POP-1', 'For the computation of the budget proposed', 'PSWDO', 'Ivy Mariel Josol', '2026-07-20 09:31:00', 'Joan Pia', 'For release'),
('2026-07-20', 'Elizabeth Abiñon', 'Medical Allowance Voucher', 'MAV-1', 'For Quotation', 'OSSP', 'Ace R. Orcullo', '2026-07-20 10:02:00', 'Liason Rico', 'Released by Ma\'am Jenny'),
('2026-07-20', 'Alshane Angel M. Arpon', 'Loan Application (JO)', 'PIL-1', 'For Pag-IBIG Loan Approval', 'SPM-Sanchez', 'Ace R. Orcullo', '2026-07-20 01:57:00', 'Joan Pia', 'For release'),
('2026-07-20', 'Hon. Henrich M. Pimentel (OSSP)', 'ORDINANCE', 'ORD-1', 'Draft Ordinances(Prov\'l Coop. Dev,PYD&PWDA) for the creation of the Offices (dated July 14,2026 From PHRMO)', 'OSSP', 'Ace R. Orcullo', '2026-07-21 08:20:00', 'OSSP', 'Released by Evan Ryan Mandangan'),
('2026-07-20', 'Renato E. Abarico', 'CERTIFICATE OF LEAVE CREDITS', 'CLC-1', 'For Terminal Leave Claim', 'PEO', 'Joy Ortiz', '2026-07-20', 'Joan Pia', 'Released'),
('2026-07-20', 'Raul C. Arlalejo', 'CERTIFICATE OF LEAVE CREDITS', 'CLC-2', 'For Terminal Leave Claim', 'PEO', 'Joy Ortiz', '2026-07-20', 'Joan Pia', 'Released'),
('2026-07-20', 'Cortes Municipal Hospital', 'Statement of Salary Savings', 'SOSS-1', 'For Salaries of COS of Doctor (for the Month of June 2026)', 'CMH', 'Nanita Villones', '2026-07-20', 'Joan Pia', 'For release');

-- Sample Data - 201 File Records
INSERT INTO file_records 
(office, file_type, covered_period, date_time_received, date_time_routed, remarks) 
VALUES 
('Prov\'l Legal Office', 'IPCR', 'January-June 2026(RATED)', '2026-07-20 09:09:00', '2026-07-21 08:00:00', 'Received and Routed');

-- Create user table for future authentication
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(255),
    role ENUM('admin', 'user', 'viewer') DEFAULT 'viewer',
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create activity log table for audit trail
CREATE TABLE IF NOT EXISTS activity_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(255),
    table_name VARCHAR(100),
    record_id INT,
    old_value JSON,
    new_value JSON,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Success message
SELECT 'Database initialized successfully!' as status;
