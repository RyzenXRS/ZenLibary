
-- MySQL 
-- Authors
CREATE TABLE IF NOT EXISTS authors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Books
CREATE TABLE IF NOT EXISTS books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author_id INT NULL,
  year INT NULL,
  pages INT NULL,
  cover_image VARCHAR(255) NULL,
  synopsis TEXT NULL,
  CONSTRAINT fk_books_authors FOREIGN KEY (author_id)
    REFERENCES authors(id)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Members
CREATE TABLE IF NOT EXISTS members (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NULL,
  phone VARCHAR(50) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed data
INSERT INTO authors (name, email) VALUES
  ('Agatha Christie', 'agatha@example.com'),
  ('J.K. Rowling', 'jk@example.com'),
  ('Haruki Murakami', 'haruki@example.com');

INSERT INTO books (title, author_id, year, pages) VALUES
  ('Murder on the Orient Express', (SELECT id FROM authors WHERE name='Agatha Christie'), 1934, 256),
  ('Kafka on the Shore', (SELECT id FROM authors WHERE name='Haruki Murakami'), 2002, 467);

INSERT INTO members (name, email, phone) VALUES
  ('Rina', 'rina@example.com', '081234567890'),
  ('Budi', 'budi@example.com', '082233445566');