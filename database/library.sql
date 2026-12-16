CREATE DATABASE IF NOT EXISTS library_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE library_management;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NULL,
  username VARCHAR(100) NULL,
  password VARCHAR(255) NULL,
  role ENUM('Admin', 'User') NOT NULL DEFAULT 'User',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS readers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reader_code VARCHAR(50) NOT NULL UNIQUE,
  full_name VARCHAR(255) NOT NULL,
  date_of_birth DATE NULL,
  gender VARCHAR(20) NULL,
  phone VARCHAR(20) NULL,
  email VARCHAR(255) NULL,
  address TEXT NULL,
  account_status VARCHAR(20) NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS books (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  book_code VARCHAR(50) NOT NULL UNIQUE,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(255) NOT NULL,
  category VARCHAR(100) NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 0,
  shelf_location VARCHAR(100) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'available',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS borrow_records (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  record_code VARCHAR(50) NOT NULL UNIQUE,
  reader_id INT UNSIGNED NOT NULL,
  borrow_date DATE NOT NULL,
  due_date DATE NOT NULL,
  status ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_borrow_reader FOREIGN KEY (reader_id) REFERENCES readers(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS borrow_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  borrow_record_id INT UNSIGNED NOT NULL,
  book_id INT UNSIGNED NOT NULL,
  actual_return_date DATE NULL,
  status ENUM('borrowed', 'returned') NOT NULL DEFAULT 'borrowed',
  CONSTRAINT fk_borrow_record FOREIGN KEY (borrow_record_id) REFERENCES borrow_records(id),
  CONSTRAINT fk_borrow_book FOREIGN KEY (book_id) REFERENCES books(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fines (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  borrow_record_id INT UNSIGNED NOT NULL,
  overdue_days INT UNSIGNED NOT NULL DEFAULT 0,
  fine_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  paid_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  remaining_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  status ENUM('unpaid', 'partial', 'paid') NOT NULL DEFAULT 'unpaid',
  payment_date DATE NULL,
  processed_by INT UNSIGNED NULL,
  CONSTRAINT fk_fine_record FOREIGN KEY (borrow_record_id) REFERENCES borrow_records(id),
  CONSTRAINT fk_fine_processor FOREIGN KEY (processed_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
