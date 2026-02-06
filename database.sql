
CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user'
);

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100),
    category VARCHAR(50),
    status ENUM('available', 'borrowed') DEFAULT 'available',
    image_url VARCHAR(255)
);

CREATE TABLE borrow_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    book_id INT,
    borrow_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    return_date TIMESTAMP NULL,
    status ENUM('active', 'returned') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

-- ข้อมูลตัวอย่างสำหรับทดสอบ
INSERT INTO users (username, password, fullname, role) VALUES ('admin', 'admin', 'ผู้ดูแลระบบ', 'admin');
INSERT INTO users (username, password, fullname, role) VALUES ('user1', '1234', 'สมชาย ใจดี', 'user');

INSERT INTO books (title, author, category, status, image_url) VALUES 
('The Great Gatsby', 'F. Scott Fitzgerald', 'Classic', 'available', 'https://picsum.photos/seed/1/400/600'),
('1984', 'George Orwell', 'Dystopian', 'available', 'https://picsum.photos/seed/2/400/600'),
('Modern PHP', 'Josh Lockhart', 'Tech', 'available', 'https://picsum.photos/seed/3/400/600');
