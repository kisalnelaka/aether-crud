CREATE DATABASE IF NOT EXISTS aether_demo;
USE aether_demo;

CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    position VARCHAR(255) NOT NULL,
    department VARCHAR(255) NOT NULL,
    salary DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert some demo data
INSERT INTO employees (name, email, position, department, salary) VALUES
('John Doe', 'john@example.com', 'Senior Engineer', 'Engineering', 95000.00),
('Jane Smith', 'jane@example.com', 'Product Manager', 'Product', 105000.00),
('Mike Johnson', 'mike@example.com', 'UI Designer', 'Design', 85000.00);
