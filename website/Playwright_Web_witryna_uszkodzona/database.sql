CREATE DATABASE IF NOT EXISTS playwright_learning
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_polish_ci;

USE playwright_learning;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS registrations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    display_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    account_type ENUM('student', 'teacher', 'other') NOT NULL,
    city_code VARCHAR(30) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(100) NOT NULL,
    sender_email VARCHAR(190) NOT NULL,
    topic ENUM('question', 'problem', 'other') NOT NULL,
    message_body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO users (login, password_hash)
VALUES ('student', '$2y$12$vY.AXUzmxhs8Nv8ZqPjYdutiJvNYkUEdT7EoGsq0B78cur9rnsBLu')
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);

INSERT IGNORE INTO registrations (display_name, email, password_hash, account_type, city_code) VALUES
('Anna Kowalska', 'anna.kowalska@example.test', '$2y$12$Rp7oo2WDAMzEI5ClJtVsn.JdYZVcXiP9t9Ivj7SjcalMFLaeTRhjy', 'student', 'jelenia-gora'),
('Jan Nowak', 'jan.nowak@example.test', '$2y$12$Rp7oo2WDAMzEI5ClJtVsn.JdYZVcXiP9t9Ivj7SjcalMFLaeTRhjy', 'teacher', 'wroclaw'),
('Maria Wiśniewska', 'maria.wisniewska@example.test', '$2y$12$Rp7oo2WDAMzEI5ClJtVsn.JdYZVcXiP9t9Ivj7SjcalMFLaeTRhjy', 'other', 'other');
