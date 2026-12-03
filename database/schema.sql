CREATE DATABASE IF NOT EXISTS game_store;

USE game_store;

CREATE TABLE login
(
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(110) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    remember_token_hash VARCHAR(255),
    remember_expires_at INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    FOREIGN KEY (created_by) REFERENCES login(user_id) ON DELETE SET NULL
);

CREATE TABLE account_settings
(
    user_id INT UNSIGNED PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    display_name VARCHAR(50),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    FOREIGN KEY (user_id) REFERENCES login(user_id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES login(user_id) ON DELETE SET NULL
);

CREATE TABLE gallery
(
    game_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    game_name VARCHAR(150) NOT NULL,
    short_description VARCHAR(300),
    genre VARCHAR(80),
    price DECIMAL(10,2), -- 10 numbers including decimals up to two decimal points...
    is_active BOOLEAN DEFAULT true,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    FOREIGN KEY (created_by) REFERENCES login(user_id) ON DELETE SET NULL
);

CREATE TABLE gallery_images
(
    gallery_image_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    game_id INT UNSIGNED NOT NULL,
    image_path VARCHAR(500) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    FOREIGN KEY (game_id) REFERENCES gallery(game_id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES login(user_id) ON DELETE SET NULL
);

CREATE TABLE game_info
(
    game_id INT UNSIGNED PRIMARY KEY,
    full_description TEXT,
    platform VARCHAR(100),
    delivery VARCHAR(100),
    release_date DATE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    FOREIGN KEY (game_id) REFERENCES gallery(game_id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES login(user_id) ON DELETE SET NULL
);

CREATE TABLE game_images
(
    game_image_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    game_id INT UNSIGNED NOT NULL,
    image_path VARCHAR(500) NOT NULL,
    image_type ENUM('banner', 'screenshot') NOT NULL DEFAULT 'screenshot',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    FOREIGN KEY (game_id) REFERENCES gallery(game_id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES login(user_id) ON DELETE SET NULL
);

CREATE TABLE shopping_cart
(
    cart_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    game_id INT UNSIGNED NOT NULL, 
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    UNIQUE (user_id, game_id),
    FOREIGN KEY (user_id) REFERENCES login(user_id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES gallery(game_id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES login(user_id) ON DELETE SET NULL
);

CREATE TABLE admins
(
    user_id INT UNSIGNED PRIMARY KEY,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    FOREIGN KEY (user_id) REFERENCES login(user_id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES login(user_id) ON DELETE SET NULL
);

CREATE TABLE payment_information
(
    payment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    payment_provider VARCHAR(50) NOT NULL,
    card_type VARCHAR(40),
    card_last_four VARCHAR(4),
    expiry_month INT UNSIGNED,
    expiry_year INT UNSIGNED,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    FOREIGN KEY (user_id) REFERENCES login(user_id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES login(user_id) ON DELETE SET NULL
);

CREATE TABLE game_keys
(
    key_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    game_id INT UNSIGNED NOT NULL,
    key_value VARCHAR(255) NOT NULL UNIQUE,
    sold_to_user_id INT UNSIGNED NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_by INT UNSIGNED NULL,
    FOREIGN KEY (game_id) REFERENCES gallery(game_id) ON DELETE RESTRICT,
    FOREIGN KEY (sold_to_user_id) REFERENCES login(user_id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES login(user_id) ON DELETE SET NULL
);