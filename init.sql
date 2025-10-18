CREATE DATABASE contoh_db;

USE contoh_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

INSERT INTO users (username, email, password) VALUES ('admin', 'admin@gmail.com', 'admin');
INSERT INTO users (username, email, password) VALUES ('alisa', 'alisa@gmail.com', 'alisa');
INSERT INTO users (username, email, password) VALUES ('budi', 'budi@gmail.com', 'budi');
INSERT INTO users (username, email, password) VALUES ('charlie', 'charlie@gmail.com', 'charlie');
INSERT INTO users (username, email, password) VALUES ('david', 'david@gmail.com', 'david');
INSERT INTO users (username, email, password) VALUES ('erwin', 'erwin@gmail.com', 'erwin');
INSERT INTO users (username, email, password) VALUES ('fajar', 'fajar@gmail.com', 'fajar');
INSERT INTO users (username, email, password) VALUES ('gabriel', 'gabriel@gmail.com', 'gabriel');
INSERT INTO users (username, email, password) VALUES ('haris', 'haris@gmail.com', 'haris');
INSERT INTO users (username, email, password) VALUES ('ivan', 'ivan@gmail.com', 'ivan');
INSERT INTO users (username, email, password) VALUES ('joko', 'joko@gmail.com', 'joko');
INSERT INTO users (username, email, password) VALUES ('kurniawan', 'kurniawan@gmail.com', 'kurniawan');
INSERT INTO users (username, email, password) VALUES ('linda', 'linda@gmail.com', 'linda');