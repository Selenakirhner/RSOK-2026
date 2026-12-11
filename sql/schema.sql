DROP DATABASE IF EXISTS salon_lepote;
CREATE DATABASE salon_lepote CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE salon_lepote;

CREATE TABLE korisnici (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ime VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    lozinka VARCHAR(255) NOT NULL,
    rola ENUM('admin', 'klijent') NOT NULL DEFAULT 'klijent',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE usluge (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naziv VARCHAR(100) NOT NULL,
    cena DECIMAL(10, 2) NOT NULL,
    trajanje_minuta INT NOT NULL
);

CREATE TABLE radnici (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ime VARCHAR(50) NOT NULL,
    prezime VARCHAR(50) NOT NULL,
    specijalnost VARCHAR(100)
);

CREATE TABLE termini (
    id INT AUTO_INCREMENT PRIMARY KEY,
    klijent_id INT NOT NULL,
    usluga_id INT NOT NULL,
    radnik_id INT NOT NULL,
    datum_vreme DATETIME NOT NULL,
    status ENUM('zakazano', 'zavrseno', 'otkazano') NOT NULL DEFAULT 'zakazano',
    FOREIGN KEY (klijent_id) REFERENCES korisnici(id) ON DELETE CASCADE,
    FOREIGN KEY (usluga_id) REFERENCES usluge(id) ON DELETE RESTRICT,
    FOREIGN KEY (radnik_id) REFERENCES radnici(id) ON DELETE RESTRICT
);

-- Podrazumevani admin: admin@salon.com / admin123
-- Lozinka je hesovana pomocu password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO korisnici (ime, email, lozinka, rola) VALUES
('Admin', 'admin@salon.com', '$2y$12$UbBf8ykX2wwoYvecl9xcHeR9UwImVT5kHnEAEHJzrgdmK/SjMByvy', 'admin');

INSERT INTO usluge (naziv, cena, trajanje_minuta) VALUES
('Šišanje', 1500.00, 30),
('Manikir', 1200.00, 45),
('Farbanje', 3500.00, 90);

INSERT INTO radnici (ime, prezime, specijalnost) VALUES
('Jovana', 'Petrović', 'Frizer'),
('Milica', 'Jovanović', 'Manikir');
