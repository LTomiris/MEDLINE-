CREATE DATABASE IF NOT EXISTS medical_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE medical_db;

DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS doctors;
DROP TABLE IF EXISTS specializations;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(30),
    password VARCHAR(100) NOT NULL,
    role VARCHAR(20) DEFAULT 'user'
);

CREATE TABLE specializations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization_id INT,
    experience INT,
    rating DECIMAL(2,1),
    price DECIMAL(12,2),
    image TEXT,
    description TEXT,
    work_time VARCHAR(100),
    FOREIGN KEY (specialization_id) REFERENCES specializations(id)
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    doctor_id INT,
    appointment_date DATE,
    appointment_time VARCHAR(20),
    complaint TEXT,
    status VARCHAR(30) DEFAULT 'Қабылданды',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO specializations(name) VALUES
('Терапевт'),
('Стоматолог'),
('Кардиолог'),
('Невролог'),
('Педиатр'),
('Дерматолог'),
('Хирург'),
('Окулист');

INSERT INTO users(name,email,phone,password,role) VALUES
('Admin','admin@mail.com','87000000000','12345','admin');

INSERT INTO doctors(name,specialization_id,experience,rating,price,image,description,work_time) VALUES
('Айгерім Нұрланқызы',1,8,4.8,7000,'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=900&q=80','Жалпы терапия, анализ, алғашқы тексеріс.','09:00 - 17:00'),
('Ермек Сапарұлы',2,12,4.9,12000,'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=900&q=80','Тіс емдеу, пломба, консультация.','10:00 - 18:00'),
('Мадина Ерғалиқызы',3,10,4.7,15000,'https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&w=900&q=80','Жүрек, қысым, ЭКГ кеңесі.','09:00 - 16:00'),
('Асқар Болатұлы',4,9,4.6,13000,'https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=900&q=80','Бас ауруы, жүйке жүйесі, ұйқы мәселесі.','11:00 - 19:00'),
('Динара Қайратқызы',5,7,4.8,9000,'https://images.unsplash.com/photo-1651008376811-b90baee60c1f?auto=format&fit=crop&w=900&q=80','Балалар дәрігері, тексеріс, кеңес.','09:00 - 15:00'),
('Руслан Әлиұлы',6,6,4.5,11000,'https://images.unsplash.com/photo-1607990281513-2c110a25bd8c?auto=format&fit=crop&w=900&q=80','Тері аурулары, аллергия, безеу.','10:00 - 17:00'),
('Нұрбек Серікұлы',7,14,4.9,18000,'https://images.unsplash.com/photo-1537368910025-700350fe46c7?auto=format&fit=crop&w=900&q=80','Хирургиялық кеңес, тексеріс.','09:00 - 18:00'),
('Әлия Мұратқызы',8,11,4.7,10000,'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=900&q=80','Көз тексеру, көру қабілеті, линза кеңесі.','10:00 - 16:00');
