-- SANAD LABOUR SERVICES - database schema (MySQL / MariaDB)
-- XAMPP : phpMyAdmin > Import > choose this file > Go
-- Docker: imported automatically the first time the database container starts

CREATE DATABASE IF NOT EXISTS sanad_labour_services
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sanad_labour_services;

CREATE TABLE IF NOT EXISTS transactions (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
  transaction_number VARCHAR(30)  NOT NULL,
  service            VARCHAR(60)  NOT NULL,
  employee_name      VARCHAR(100) NOT NULL,
  civil_id           VARCHAR(20)  NOT NULL,
  cr_number          VARCHAR(20)  NOT NULL,
  submission_date    DATE         NOT NULL,
  status             ENUM('Pending','Approved','Rejected','Completed','Need More Documents')
                                  NOT NULL DEFAULT 'Pending',
  created_at         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
                                  ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_transaction_number (transaction_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
