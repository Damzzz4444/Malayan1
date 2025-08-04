CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    price DECIMAL(6,2),
    type ENUM('makanan', 'minuman'),
    image VARCHAR(255)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payment_method VARCHAR(50),
    total_price DECIMAL(8,2),
    created_at DATETIME
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    item_name VARCHAR(100),
    quantity INT,
    price DECIMAL(6,2),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
