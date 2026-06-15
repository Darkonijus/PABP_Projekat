
CREATE DATABASE IF NOT EXISTS skolska_biblioteka CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE skolska_biblioteka;

CREATE TABLE IF NOT EXISTS korisnici (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ime VARCHAR(50) NOT NULL,
    prezime VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    lozinka VARCHAR(255) NOT NULL,
    uloga ENUM('admin', 'bibliotekar', 'nastavnik') DEFAULT 'nastavnik',
    datum_registracije DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ucenici (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ime VARCHAR(50) NOT NULL,
    prezime VARCHAR(50) NOT NULL,
    broj_indeksa VARCHAR(20) NOT NULL UNIQUE,
    razred VARCHAR(10) NOT NULL,
    odeljenje VARCHAR(5) NOT NULL,
    email VARCHAR(100),
    telefon VARCHAR(20),
    datum_upisa DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ucionice (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naziv VARCHAR(50) NOT NULL,
    sprat INT NOT NULL DEFAULT 0,
    kapacitet INT NOT NULL DEFAULT 30,
    tip ENUM('kabinet', 'ucionica', 'laboratorija', 'sala') DEFAULT 'ucionica',
    opis TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS udzbenici (
    id INT AUTO_INCREMENT PRIMARY KEY,
    naslov VARCHAR(200) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    isbn VARCHAR(20),
    izdavac VARCHAR(100),
    godina_izdanja YEAR,
    predmet VARCHAR(100) NOT NULL,
    razred VARCHAR(10) NOT NULL,
    ukupan_broj INT NOT NULL DEFAULT 0,
    dostupan_broj INT NOT NULL DEFAULT 0,
    datum_dodavanja DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS zaduzenja (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ucenik_id INT NOT NULL,
    udzbenik_id INT NOT NULL,
    ucionica_id INT,
    korisnik_id INT NOT NULL,
    datum_zaduzenja DATE NOT NULL,
    rok_vracanja DATE NOT NULL,
    napomena TEXT,
    FOREIGN KEY (ucenik_id) REFERENCES ucenici(id) ON DELETE CASCADE,
    FOREIGN KEY (udzbenik_id) REFERENCES udzbenici(id) ON DELETE CASCADE,
    FOREIGN KEY (ucionica_id) REFERENCES ucionice(id) ON DELETE SET NULL,
    FOREIGN KEY (korisnik_id) REFERENCES korisnici(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS vracanja (
    id INT AUTO_INCREMENT PRIMARY KEY,
    zaduzenje_id INT NOT NULL,
    datum_vracanja DATE NOT NULL,
    stanje ENUM('dobro', 'osteceno', 'izgubljeno') DEFAULT 'dobro',
    napomena TEXT,
    korisnik_id INT NOT NULL,
    FOREIGN KEY (zaduzenje_id) REFERENCES zaduzenja(id) ON DELETE CASCADE,
    FOREIGN KEY (korisnik_id) REFERENCES korisnici(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Unos podrazumevanog administratora (lozinka: admin123)
INSERT INTO korisnici (ime, prezime, email, lozinka, uloga) VALUES
('Admin', 'Sistem', 'admin@skola.rs', '$2y$12$l8FwOnFaBRJ9s7ACpKDc7OI8BxqAL769EeIj0D7vFSS/kTs6qlIWq', 'admin');
