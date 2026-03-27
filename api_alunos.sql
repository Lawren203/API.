-- código do banco de dados no MariaDB

CREATE DATABASE api_pessoal;

USE api_pessoal;

CREATE TABLE pessoas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    peso FLOAT,
    altura FLOAT,
    cor_cabelo VARCHAR(50),
    cor_olho VARCHAR(50)
);