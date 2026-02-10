CREATE DATABASE IF NOT EXISTS prova_pratica;
USE prova_pratica;

CREATE TABLE montadoras (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL
);

INSERT INTO montadoras (nome) VALUES
('Volkswagen'),
('Ford'),
('Fiat'),
('Chevrolet');

CREATE TABLE automoveis (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    placa CHAR(7) NOT NULL,
    chassi CHAR(17) NOT NULL,
    montadora INT NOT NULL,
    FOREIGN KEY (montadora) REFERENCES montadoras(codigo)
);

INSERT INTO automoveis (nome, placa, chassi, montadora)
VALUES ('Gol', 'ABC1234', '9BWZZZ377VT004251', 1);

SELECT * FROM automoveis;
SELECT * FROM montadoras;
