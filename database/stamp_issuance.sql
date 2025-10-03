-- Stamp Issuance Table
CREATE TABLE IF NOT EXISTS stamp_issuances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Applicant Information
    applicant_through ENUM('self', 'agent') NOT NULL,
    applicant_name VARCHAR(255) NOT NULL,
    applicant_contact VARCHAR(20) NOT NULL,
    applicant_cnic VARCHAR(20) NOT NULL,
    applicant_email VARCHAR(255) NOT NULL,
    applicant_address TEXT NOT NULL,
    applicant_relation VARCHAR(50),
    applicant_relation_name VARCHAR(255),
    
    -- Agent Information (if applicable)
    agent_name VARCHAR(255) NULL,
    agent_contact VARCHAR(20) NULL,
    agent_cnic VARCHAR(20) NULL,
    agent_email VARCHAR(255) NULL,
    
    -- Stamp Details (JSON format for multiple stamps)
    stamps_data JSON NOT NULL,
    
    -- Total Amount
    total_amount DECIMAL(10,2) NOT NULL,
    
    -- Status and Metadata
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes
    INDEX idx_applicant_cnic (applicant_cnic),
    INDEX idx_created_at (created_at),
    INDEX idx_status (status)
);

-- Stamp Details Table (for individual stamps)
CREATE TABLE IF NOT EXISTS stamp_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stamp_issuance_id INT NOT NULL,
    
    -- Stamp Information
    serial_number VARCHAR(50) NOT NULL UNIQUE,
    denomination DECIMAL(10,2) NOT NULL,
    purpose VARCHAR(255) NOT NULL,
    reason TEXT,
    
    -- Status
    status ENUM('issued', 'used', 'cancelled') DEFAULT 'issued',
    issued_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- Foreign Key
    FOREIGN KEY (stamp_issuance_id) REFERENCES stamp_issuances(id) ON DELETE CASCADE,
    
    -- Indexes
    INDEX idx_serial_number (serial_number),
    INDEX idx_stamp_issuance_id (stamp_issuance_id),
    INDEX idx_status (status)
);
