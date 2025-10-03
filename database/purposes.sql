-- Purposes table for E-Stamp system
CREATE TABLE IF NOT EXISTS purposes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    denomination DECIMAL(10,2) NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample purposes with their denominations
INSERT INTO purposes (name, denomination, description) VALUES
('Property Registration', 200.00, 'Registration of property documents'),
('Vehicle Registration', 500.00, 'Vehicle registration and transfer'),
('Business License', 1000.00, 'Business registration and licensing'),
('Legal Document', 150.00, 'Legal document attestation'),
('Educational Certificate', 100.00, 'Educational certificate attestation'),
('Marriage Certificate', 250.00, 'Marriage certificate attestation'),
('Birth Certificate', 100.00, 'Birth certificate attestation'),
('Death Certificate', 100.00, 'Death certificate attestation'),
('Power of Attorney', 300.00, 'Power of attorney document'),
('Affidavit', 50.00, 'Affidavit and sworn statements'),
('Contract Agreement', 400.00, 'Contract and agreement documents'),
('Insurance Policy', 200.00, 'Insurance policy documents'),
('Bank Guarantee', 1000.00, 'Bank guarantee documents'),
('Lease Agreement', 300.00, 'Lease and rental agreements'),
('Other', 100.00, 'Other miscellaneous documents');

-- Create index for better performance
CREATE INDEX idx_purposes_active ON purposes(is_active);
CREATE INDEX idx_purposes_name ON purposes(name);
