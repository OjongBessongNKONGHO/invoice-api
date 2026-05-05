CREATE DATABASE IF NOT EXISTS php_invoice_api;
USE php_invoice_api;

CREATE TABLE IF NOT EXISTS invoices (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100)  NOT NULL,
  amount        DECIMAL(10,2) NOT NULL,
  tax_rate      DECIMAL(5,2)  DEFAULT 20.00,
  discount_rate DECIMAL(5,2)  DEFAULT 0.00,
  status        VARCHAR(50)   DEFAULT 'draft',
  token         VARCHAR(255)  NOT NULL,
  created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);