-- ============================================
-- GATE - Cross-Border Digital Currency Exchange
-- MySQL Database Schema
-- ============================================
-- Run this SQL in phpMyAdmin or MySQL CLI:
--   mysql -u root -p < gate_cbdc.sql
-- ============================================

CREATE DATABASE IF NOT EXISTS gate_cbdc
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE gate_cbdc;

-- ============ Users Table ============
CREATE TABLE IF NOT EXISTS users (
    id          VARCHAR(10) PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- ============ Wallets Table ============
CREATE TABLE IF NOT EXISTS wallets (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     VARCHAR(10) NOT NULL,
    currency    VARCHAR(5) NOT NULL,
    balance     DECIMAL(18,4) NOT NULL DEFAULT 0.0000,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_user_currency (user_id, currency),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id)
) ENGINE=InnoDB;

-- ============ Transactions Table ============
CREATE TABLE IF NOT EXISTS transactions (
    id              VARCHAR(20) PRIMARY KEY,
    user_id         VARCHAR(10) NOT NULL,
    type            VARCHAR(20) NOT NULL DEFAULT 'exchange',
    from_currency   VARCHAR(5) NOT NULL,
    to_currency     VARCHAR(5) NOT NULL,
    from_amount     DECIMAL(18,4) NOT NULL,
    to_amount       DECIMAL(18,4) NOT NULL,
    rate            DECIMAL(18,6) NOT NULL,
    status          VARCHAR(20) NOT NULL DEFAULT 'completed',
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_date (user_id, created_at DESC),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- ============ Default Data ============
-- Default user (password: password123)
INSERT INTO users (id, name, email, password, created_at) VALUES
('USR001', 'Anil Jain', 'anil@gate.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW());

-- Default wallets for demo user
INSERT INTO wallets (user_id, currency, balance) VALUES
('USR001', 'INR', 500000.0000),
('USR001', 'USD', 2500.0000),
('USR001', 'EUR', 2000.0000),
('USR001', 'GBP', 1500.0000),
('USR001', 'JPY', 150000.0000),
('USR001', 'CNY', 8000.0000);

-- Sample transactions
INSERT INTO transactions (id, user_id, type, from_currency, to_currency, from_amount, to_amount, rate, status, created_at) VALUES
('TXN001', 'USR001', 'exchange', 'INR', 'USD', 50000, 595, 0.011900, 'completed', DATE_SUB(NOW(), INTERVAL 1 DAY)),
('TXN002', 'USR001', 'exchange', 'USD', 'EUR', 200, 184, 0.920000, 'completed', DATE_SUB(NOW(), INTERVAL 2 DAY)),
('TXN003', 'USR001', 'exchange', 'INR', 'GBP', 100000, 945, 0.009450, 'completed', DATE_SUB(NOW(), INTERVAL 3 DAY)),
('TXN004', 'USR001', 'exchange', 'EUR', 'JPY', 500, 81250, 162.500000, 'completed', DATE_SUB(NOW(), INTERVAL 4 DAY)),
('TXN005', 'USR001', 'exchange', 'GBP', 'INR', 300, 31746, 105.820000, 'completed', DATE_SUB(NOW(), INTERVAL 5 DAY)),
('TXN006', 'USR001', 'exchange', 'INR', 'CNY', 75000, 6487, 0.086500, 'pending', DATE_SUB(NOW(), INTERVAL 6 DAY)),
('TXN007', 'USR001', 'exchange', 'JPY', 'USD', 50000, 334.8, 0.006696, 'completed', DATE_SUB(NOW(), INTERVAL 7 DAY)),
('TXN008', 'USR001', 'exchange', 'USD', 'INR', 1000, 84034, 84.034000, 'completed', DATE_SUB(NOW(), INTERVAL 8 DAY));

-- ============ Done ============
SELECT 'GATE CBDC Database created successfully!' AS status;
