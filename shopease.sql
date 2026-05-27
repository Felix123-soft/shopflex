-- ============================================================
-- shopease_database.sql
-- ShopEase Store — Complete MySQL Database Setup
-- ============================================================
-- HOW TO USE ON WAMP:
--   1. Open your browser → go to http://localhost/phpmyadmin
--   2. Click the "SQL" tab at the top
--   3. Copy and paste ALL of this file into the box
--   4. Click "Go"
--   Done! Your database is ready.
-- ============================================================


-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS shopease
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Step 2: Use that database
USE shopease;


-- ============================================================
-- TABLE: categories
-- Stores product categories (Electronics, Furniture, etc.)
-- ============================================================
CREATE TABLE IF NOT EXISTS categories (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ============================================================
-- TABLE: products
-- Stores all products in the store
-- ============================================================
CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(200)   NOT NULL,
    category_id INT            NOT NULL,
    price       DECIMAL(12, 2) NOT NULL,        -- e.g. 45000.00
    stock       INT            NOT NULL DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    -- Link category_id to the categories table
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);


-- ============================================================
-- TABLE: sales
-- Each row is one sale transaction
-- ============================================================
CREATE TABLE IF NOT EXISTS sales (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT            NOT NULL,
    qty        INT            NOT NULL,
    unit_price DECIMAL(12, 2) NOT NULL,         -- price at time of sale
    total      DECIMAL(12, 2) NOT NULL,         -- qty * unit_price
    sale_date  DATE           NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    -- Link product_id to the products table
    -- ON DELETE RESTRICT = cannot delete a product that has sales
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);


-- ============================================================
-- SAMPLE DATA — so you can see the app working right away
-- ============================================================

-- Categories
INSERT INTO categories (name) VALUES
('Electronics'),
('Furniture'),
('Clothing'),
('Stationery'),
('Food');

-- Products
INSERT INTO products (name, category_id, price, stock) VALUES
('Bluetooth Speaker',  1, 45000,  10),
('Wireless Mouse',     1, 25000,  15),
('USB Flash Drive',    1, 12000,  30),
('Office Chair',       2, 120000,  5),
('Study Desk',         2, 180000,  3),
('School Uniform',     3, 35000,  20),
('Exercise Book (5pk)',4, 8000,   50),
('Ball Pen (Box)',     4, 15000,  40);

-- Sales
INSERT INTO sales (product_id, qty, unit_price, total, sale_date) VALUES
(1, 2, 45000,  90000,  '2026-05-20'),
(2, 3, 25000,  75000,  '2026-05-22'),
(4, 1, 120000, 120000, '2026-05-23'),
(3, 5, 12000,  60000,  '2026-05-24'),
(6, 2, 35000,  70000,  '2026-05-25'),
(7, 4, 8000,   32000,  '2026-05-26'),
(1, 1, 45000,  45000,  '2026-05-27');

-- ✅ Setup complete!
-- You should now see: shopease → tables: categories, products, sales
