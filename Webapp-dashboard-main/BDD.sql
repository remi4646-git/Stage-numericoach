CREATE DATABASE IF NOT EXISTS rh_dashboard CHARSET utf8mb4;
USE rh_dashboard;

CREATE TABLE IF NOT EXISTS employes (
    id_employes INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS primes (
    id_primes INT PRIMARY KEY AUTO_INCREMENT,
    montant DECIMAL(10,2) NOT NULL,
    description VARCHAR(255),
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS employe_prime (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employe_id INT NOT NULL,
    prime_id INT NOT NULL,
    date_attribution DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_employe
        FOREIGN KEY (employe_id)
        REFERENCES employes(id_employes)
        ON DELETE CASCADE,

    CONSTRAINT fk_prime
        FOREIGN KEY (prime_id)
        REFERENCES primes(id_primes)
        ON DELETE CASCADE,

    UNIQUE KEY uq_employe_prime (employe_id, prime_id)
) ENGINE=InnoDB;

CREATE VIEW v_dashboard_rh AS
SELECT 
    e.id_employes AS employe_id,
    e.nom,
    e.prenom,
    e.email,
    p.id_primes AS prime_id,
    p.montant,
    p.description,
    ep.date_attribution
FROM employes e
LEFT JOIN employe_prime ep ON e.id_employes = ep.employe_id
LEFT JOIN primes p ON ep.prime_id = p.id_primes;

INSERT INTO employes (nom, prenom, email)
VALUES 
('Fornoni', 'Marina', 'marina@mail.com'),
('Martin', 'Paul', 'paul.martin@mail.com'),
('Durand', 'Sophie', 'sophie.durand@mail.com');

INSERT INTO primes (montant, description)
VALUES (1400, 'Prime exceptionnelle');

INSERT INTO employe_prime (employe_id, prime_id)
VALUES (1, 1);

