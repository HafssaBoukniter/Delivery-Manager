USE delivery_service;

--couriers table
CREATE TABLE couriers(
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    vehicle_type ENUM ('motorcycle','car') NOT NULL,
    description TEXT
);

--deliveries table
CREATE TABLE deliveries(
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_reference VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    amount DECIMAL(10,2) NOT NULL CHECK(amount > 0),
    status ENUM ('pending','delivered') NOT NULL DEFAULT 'pending',
    delivery_date Date NOT NULL,
    courier_id INT NOT NULL,
    FOREIGN KEY (courier_id) REFERENCES couriers(id)
);