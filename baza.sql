SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS grand_hotel2 CHARACTER SET utf8mb4;
USE grand_hotel2;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, ism VARCHAR(60), login VARCHAR(30) UNIQUE, parol VARCHAR(255), rol VARCHAR(10) DEFAULT 'user');
CREATE TABLE xonalar (id INT AUTO_INCREMENT PRIMARY KEY, nomi VARCHAR(80), tavsif VARCHAR(255), narx INT, rasm VARCHAR(100));
CREATE TABLE bronlar (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, xona_id INT, telefon VARCHAR(20), kirish DATE, chiqish DATE,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY (xona_id) REFERENCES xonalar(id) ON DELETE CASCADE);
CREATE TABLE sharhlar (id INT AUTO_INCREMENT PRIMARY KEY, ism VARCHAR(60), matn VARCHAR(300), sana TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO xonalar (nomi,tavsif,narx,rasm) VALUES
('Standart xona','Bir kishilik qulay xona, Wi-Fi va konditsioner',350000,'standart.jpg'),
('Oilaviy xona','Ikki karavotli keng xona, nonushta bilan',600000,'oilaviy.jpg'),
('Lyuks xona','Shahar manzarasi, mini-bar va jakuzi',950000,'lyuks.jpg');
INSERT INTO sharhlar (ism,matn) VALUES ('Aziza','Xonalar juda toza, xizmat a’lo darajada!'),('Sardor','Nonushta mazali, joylashuvi qulay.');
-- Admin qilish: saytda ro'yxatdan o'tgach:  UPDATE users SET rol='admin' WHERE login='sizning_login';
