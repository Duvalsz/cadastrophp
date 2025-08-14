create database clientes;
use clientes;

create table usuarios (
id int auto_increment primary key,
login varchar (20),
senha varchar(200)
);

ALTER TABLE usuarios modify senha VARCHAR(255);                          

select * from usuarios;