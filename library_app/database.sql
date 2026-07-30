-- ============================================================
-- Library Management System Database
-- ============================================================
CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

-- ─── category ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS category (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

-- ─── publisher ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS publisher (
    publisher_id       INT AUTO_INCREMENT PRIMARY KEY,
    publisher_name     VARCHAR(150) NOT NULL,
    publication_language VARCHAR(50),
    publication_type   VARCHAR(50)
);

-- ─── location ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS location (
    location_id INT AUTO_INCREMENT PRIMARY KEY,
    shelf_no    VARCHAR(20),
    shelf_name  VARCHAR(100),
    floor_no    INT
);

-- ─── author ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS author (
    author_id  INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name  VARCHAR(100) NOT NULL
);

-- ─── book ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS book (
    book_id          INT AUTO_INCREMENT PRIMARY KEY,
    ISBN_Code        VARCHAR(20)  UNIQUE,
    book_title       VARCHAR(255) NOT NULL,
    category_id      INT,
    publisher_id     INT,
    publication_year INT,
    book_edition     VARCHAR(20),
    copies_total     INT DEFAULT 1,
    copies_available INT DEFAULT 1,
    location_id      INT,
    FOREIGN KEY (category_id)  REFERENCES category(category_id)  ON DELETE SET NULL,
    FOREIGN KEY (publisher_id) REFERENCES publisher(publisher_id) ON DELETE SET NULL,
    FOREIGN KEY (location_id)  REFERENCES location(location_id)  ON DELETE SET NULL
);

-- ─── book_author ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS book_author (
    book_id   INT NOT NULL,
    author_id INT NOT NULL,
    PRIMARY KEY (book_id, author_id),
    FOREIGN KEY (book_id)   REFERENCES book(book_id)     ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES author(author_id) ON DELETE CASCADE
);

-- ─── member_status ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS member_status (
    active_status_id   INT AUTO_INCREMENT PRIMARY KEY,
    account_type       VARCHAR(50),
    account_status     VARCHAR(30),
    membership_start_date DATE,
    membership_end_date   DATE
);

-- ─── member ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS member (
    member_id      INT AUTO_INCREMENT PRIMARY KEY,
    first_name     VARCHAR(100) NOT NULL,
    last_name      VARCHAR(100) NOT NULL,
    city           VARCHAR(100),
    mobile_no      VARCHAR(20),
    email_id       VARCHAR(150) UNIQUE,
    date_of_birth  DATE,
    active_status_id INT,
    FOREIGN KEY (active_status_id) REFERENCES member_status(active_status_id) ON DELETE SET NULL
);

-- ─── library_staff ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS library_staff (
    issued_by_id     INT AUTO_INCREMENT PRIMARY KEY,
    staff_name       VARCHAR(150) NOT NULL,
    staff_designation VARCHAR(100)
);

-- ─── book_issue ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS book_issue (
    issue_id    INT AUTO_INCREMENT PRIMARY KEY,
    book_id     INT NOT NULL,
    member_id   INT NOT NULL,
    issue_date  DATE NOT NULL,
    return_date DATE,
    issue_status VARCHAR(30) DEFAULT 'issued',
    issued_by_id INT,
    FOREIGN KEY (book_id)     REFERENCES book(book_id)            ON DELETE CASCADE,
    FOREIGN KEY (member_id)   REFERENCES member(member_id)        ON DELETE CASCADE,
    FOREIGN KEY (issued_by_id) REFERENCES library_staff(issued_by_id) ON DELETE SET NULL
);

-- ─── book_request_status ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS book_request_status (
    available_status_id INT AUTO_INCREMENT PRIMARY KEY,
    available_status    VARCHAR(50),
    nearest_available_date DATE
);

-- ─── book_request ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS book_request (
    request_id        INT AUTO_INCREMENT PRIMARY KEY,
    book_id           INT NOT NULL,
    member_id         INT NOT NULL,
    request_date      DATE NOT NULL,
    available_status_id INT,
    FOREIGN KEY (book_id)           REFERENCES book(book_id)                         ON DELETE CASCADE,
    FOREIGN KEY (member_id)         REFERENCES member(member_id)                     ON DELETE CASCADE,
    FOREIGN KEY (available_status_id) REFERENCES book_request_status(available_status_id) ON DELETE SET NULL
);

-- ─── fine_due ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS fine_due (
    fine_id    INT AUTO_INCREMENT PRIMARY KEY,
    member_id  INT NOT NULL,
    issue_id   INT NOT NULL,
    fine_date  DATE,
    fine_total DECIMAL(10,2) DEFAULT 0.00,
    FOREIGN KEY (member_id) REFERENCES member(member_id)     ON DELETE CASCADE,
    FOREIGN KEY (issue_id)  REFERENCES book_issue(issue_id)  ON DELETE CASCADE
);

-- ─── fine_payment ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS fine_payment (
    fine_payment_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id       INT NOT NULL,
    payment_date    DATE,
    payment_amount  DECIMAL(10,2),
    FOREIGN KEY (member_id) REFERENCES member(member_id) ON DELETE CASCADE
);

-- ============================================================
-- SAMPLE DATA
-- ============================================================
INSERT INTO category (category_name) VALUES
('Fiction'),('Science'),('History'),('Technology'),('Philosophy'),('Arts'),('Medicine');

INSERT INTO publisher (publisher_name, publication_language, publication_type) VALUES
('Penguin Books','English','Print'),
('Oxford Press','English','Print'),
('HarperCollins','English','Digital'),
('Springer','English','Print'),
('Elsevier','English','Digital');

INSERT INTO location (shelf_no, shelf_name, floor_no) VALUES
('A1','Main Hall',1),('B2','East Wing',1),('C3','West Wing',2),
('D4','Science Section',2),('E5','Reference Room',3);

INSERT INTO author (first_name, last_name) VALUES
('George','Orwell'),('J.K.','Rowling'),('Stephen','Hawking'),
('Yuval','Harari'),('Leo','Tolstoy'),('Jane','Austen'),('Isaac','Asimov');

INSERT INTO book (ISBN_Code, book_title, category_id, publisher_id, publication_year, book_edition, copies_total, copies_available, location_id) VALUES
('978-0451524935','1984',1,1,1949,'1st',5,3,1),
('978-0439708180','Harry Potter and the Sorcerer Stone',1,3,1997,'1st',8,5,2),
('978-0553380163','A Brief History of Time',2,4,1988,'1st',4,2,4),
('978-0062316110','Sapiens: A Brief History',3,3,2011,'2nd',6,4,1),
('978-0140449136','War and Peace',1,1,1869,'Reprint',3,1,3),
('978-0141439518','Pride and Prejudice',1,1,1813,'Reprint',4,3,3),
('978-0553293357','Foundation',2,1,1951,'Reprint',5,5,4);

INSERT INTO book_author (book_id, author_id) VALUES
(1,1),(2,2),(3,3),(4,4),(5,5),(6,6),(7,7);

INSERT INTO member_status (account_type, account_status, membership_start_date, membership_end_date) VALUES
('Premium','Active','2024-01-01','2025-01-01'),
('Standard','Active','2024-03-15','2025-03-15'),
('Student','Active','2024-06-01','2025-06-01'),
('Senior','Expired','2023-01-01','2024-01-01');

INSERT INTO member (first_name, last_name, city, mobile_no, email_id, date_of_birth, active_status_id) VALUES
('Ali','Khan','Islamabad','03001234567','ali.khan@email.com','1990-05-15',1),
('Sara','Ahmed','Lahore','03111234567','sara.ahmed@email.com','1995-08-22',2),
('Usman','Malik','Karachi','03211234567','usman.malik@email.com','1988-12-01',3),
('Fatima','Siddiqui','Rawalpindi','03311234567','fatima.s@email.com','2000-03-10',1),
('Bilal','Chaudhry','Islamabad','03411234567','bilal.c@email.com','1993-07-19',2);

INSERT INTO library_staff (staff_name, staff_designation) VALUES
('Mr. Hassan','Head Librarian'),
('Ms. Zara','Assistant Librarian'),
('Mr. Tariq','Cataloguer');

INSERT INTO book_issue (book_id, member_id, issue_date, return_date, issue_status, issued_by_id) VALUES
(1,1,'2024-11-01','2024-11-15','returned',1),
(2,2,'2024-11-10',NULL,'issued',2),
(3,3,'2024-11-20','2024-12-04','returned',1),
(4,4,'2024-12-01',NULL,'issued',2),
(5,1,'2024-12-10',NULL,'issued',3);

INSERT INTO book_request_status (available_status, nearest_available_date) VALUES
('Pending','2025-01-10'),
('Approved','2024-12-20'),
('Rejected',NULL);

INSERT INTO book_request (book_id, member_id, request_date, available_status_id) VALUES
(5,2,'2024-12-05',1),
(7,3,'2024-12-06',2),
(1,4,'2024-12-07',1);

INSERT INTO fine_due (member_id, issue_id, fine_date, fine_total) VALUES
(2,2,'2024-12-01',150.00),
(4,4,'2024-12-15',75.00);

INSERT INTO fine_payment (member_id, payment_date, payment_amount) VALUES
(2,'2024-12-05',150.00),
(4,'2024-12-16',75.00);
