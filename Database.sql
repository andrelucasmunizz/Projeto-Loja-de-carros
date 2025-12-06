show databases;

create database etec;

use etec;
drop table Usuarios;

CREATE TABLE Usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    CPF VARCHAR(11) NOT NULL UNIQUE,
    NomeUsuario VARCHAR(191) NOT NULL,
    Estado CHAR(2) NOT NULL,
    Telefone VARCHAR(11) NOT NULL,
    Email VARCHAR(191) NOT NULL UNIQUE,
    Senha VARCHAR(255) NOT NULL,
    Role ENUM('user', 'admin') DEFAULT 'user',
    DataCadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE Anuncios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    Tipo ENUM('carro', 'moto') NOT NULL,
    Marca VARCHAR(50) NOT NULL,
    Modelo VARCHAR(50) NOT NULL,
    Ano INT NOT NULL,
    Cor VARCHAR(20) NOT NULL,
    Preco DECIMAL(10, 2) NOT NULL,
    Descricao TEXT,
    DataCadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES Usuarios(id) ON DELETE CASCADE
);


 
create table Atendimento
(CodAtend int(6) not null,
 DataAtend date not null,
 CodTutor int(6) not null,
 CodPet int(6) not null,
FOREIGN KEY (CodTutor) REFERENCES Tutor(CodTutor),
FOREIGN KEY (CodPet) REFERENCES Pet(CodPet));

select Atendimento.CodAtend, Atendimento.DataAtend, Tutor.CodTutor, Pet.CodPet
from Atendimento
inner join Tutor on Atendimento.CodTutor = Tutor.CodTutor
inner join Pet on Atendimento.CodPet = Pet.CodPet
where Atendimento.CodAtend = 123456;

select * from Pet;
select * from Tutor;
select * from Atendimento;

