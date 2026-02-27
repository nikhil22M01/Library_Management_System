-- =====================================================
-- Library Management System - Database Schema
-- =====================================================
-- This file contains all the SQL queries to create the database
-- Run this in phpMyAdmin to set up your database

-- Create database
CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- =====================================================
-- Table: users
-- Purpose: Stores registered user information
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: books
-- Purpose: Stores book information
-- =====================================================
CREATE TABLE IF NOT EXISTS books (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    isbn VARCHAR(50) NOT NULL UNIQUE,
    publisher VARCHAR(100),
    publication_year VARCHAR(4),
    category VARCHAR(50) DEFAULT 'General',
    quantity INT(11) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_title (title),
    INDEX idx_author (author),
    INDEX idx_isbn (isbn)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: issued_books
-- Purpose: Tracks book issues and returns
-- =====================================================
CREATE TABLE IF NOT EXISTS issued_books (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    book_id INT(11) NOT NULL,
    user_id INT(11) NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date TIMESTAMP NULL DEFAULT NULL,
    status ENUM('issued', 'returned') DEFAULT 'issued',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_book_id (book_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Insert Sample Data (Optional - for testing)
-- =====================================================

-- Sample Users (password is "password123" for all)
INSERT INTO users (name, email, phone, password) VALUES
('John Doe', 'john@example.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Jane Smith', 'jane@example.com', '9876543211', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Bob Johnson', 'bob@example.com', '9876543212', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample Books
INSERT INTO books (title, author, isbn, publisher, publication_year, category, quantity) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', '978-0-7432-7356-5', 'Scribner', '1925', 'Fiction', 5),
('To Kill a Mockingbird', 'Harper Lee', '978-0-06-112008-4', 'J.B. Lippincott & Co.', '1960', 'Fiction', 3),
('1984', 'George Orwell', '978-0-452-28423-4', 'Secker & Warburg', '1949', 'Fiction', 4),
('Pride and Prejudice', 'Jane Austen', '978-0-14-143951-8', 'T. Egerton', '1813', 'Fiction', 2),
('The Catcher in the Rye', 'J.D. Salinger', '978-0-316-76948-0', 'Little, Brown and Company', '1951', 'Fiction', 3),
('Harry Potter and the Philosopher Stone', 'J.K. Rowling', '978-0-7475-3269-9', 'Bloomsbury', '1997', 'Fiction', 6),
('The Hobbit', 'J.R.R. Tolkien', '978-0-547-92822-7', 'George Allen & Unwin', '1937', 'Fiction', 4),
('Introduction to Algorithms', 'Thomas H. Cormen', '978-0-262-03384-8', 'MIT Press', '2009', 'Technology', 2),
('Clean Code', 'Robert C. Martin', '978-0-13-235088-4', 'Prentice Hall', '2008', 'Technology', 3),
('A Brief History of Time', 'Stephen Hawking', '978-0-553-38016-3', 'Bantam Books', '1988', 'Science', 2);

-- Sample Issued Books
INSERT INTO issued_books (book_id, user_id, issue_date, due_date, status) VALUES
(1, 1, '2025-01-15', '2025-01-29', 'issued'),
(2, 2, '2025-01-20', '2025-02-03', 'issued'),
(8, 1, '2025-01-10', '2025-01-24', 'returned');

-- =====================================================
-- Verification Queries (Optional - to check data)
-- =====================================================

-- Check users
-- SELECT * FROM users;

-- Check books
-- SELECT * FROM books;

-- Check issued books
-- SELECT * FROM issued_books;

-- View issued books with details
-- SELECT ib.*, b.title, u.name 
-- FROM issued_books ib 
-- JOIN books b ON ib.book_id = b.id 
-- JOIN users u ON ib.user_id = u.id;

-- =====================================================
-- Notes:
-- 1. The sample password for all users is: password123
-- 2. Sample data is optional - you can delete those INSERT statements if you want to start fresh
-- 3. Foreign keys ensure data integrity (deleting a book deletes its issue records)
-- 4. Indexes improve query performance on frequently searched columns
-- =====================================================
