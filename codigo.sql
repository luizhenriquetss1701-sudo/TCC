create database codigo;
use codigo;

create table condominio(
id_condominio int auto_increment primary key,
nome varchar (100) not null,
bloco varchar (2) unique not null
);

create table usuarios(
id_usuario int auto_increment primary key,
nome varchar (100) not null,
senha varchar(36),
cpf varchar (11) unique not null,
email varchar (256) unique not null,
telefone varchar (13) unique not null,
apartamento varchar (10) unique not null,
tipo_usuario ENUM('Administrador', 'Morador') DEFAULT 'Morador',
id_condominio int not null,
foreign key (id_condominio) references condominio (id_condominio)
);


create table denuncias(
id_denuncias int auto_increment primary key,
titulo varchar (300) not null,
descricao text not null,
categoria varchar (50) not null,
prioridade ENUM('Baixa', 'Média', 'Alta') DEFAULT 'Média',
local VARCHAR(100) NOT NULL,
status enum ('pendente', 'em andamento', 'resolvida', 'rejeitada') default 'pendente',
data_denuncias date not null,
id_usuario int not null,
foreign key (id_usuario) references usuarios (id_usuario),
id_condominio int not null,
foreign key (id_condominio) references condominio (id_condominio)
);

create table alertas(
id_alertas int auto_increment primary key,
tipo enum ('multa', 'prazo', 'aviso') not null,
valor decimal (10,2) default null,
titulo varchar (200) not null,
descricao text not null, 
notificado varchar (10) default 'todos',
data_limite date not null,
status enum('ativo', 'resolvido', 'vencido') default 'ativo',
id_condominio int not null,
foreign key (id_condominio) references condominio (id_condominio)
);

 
 create table encomenda(
 id_encomenda int auto_increment primary key,
 destinatario varchar (100) not null,
 unidade varchar (50) not null,
 data_chegada date not null,
 transportadora varchar (50) not null,
 descricao text not null,
 status enum ('aguardando retirada', 'retirado') default 'aguardando retirada',
 id_usuario int not null,
 foreign key (id_usuario) references usuarios (id_usuario)
 );
 
select COUNT(*) AS total From denuncias;

select COUNT(*) AS total_pendentes From denuncias WHERE status = 'pendente';
 
 select COUNT(*) AS total_andamento From denuncias WHERE status = 'em andamento';
 
 select COUNT(*) AS total_resolvido From denuncias WHERE status = 'resolvida';
 
 INSERT INTO condominio (nome, bloco) 
VALUES ('Residencial Bella Vista', 'A');

INSERT INTO usuarios (nome, senha, cpf, email, telefone, apartamento, tipo_usuario, id_condominio) 
VALUES ('João Silva', MD5('senha123'), '12345678901', 'joao@email.com', '11987654321', '101', 'Administrador', 1);

INSERT INTO denuncias (titulo, descricao, categoria, status, data_denuncias, id_usuario, id_condominio) 
VALUES ('Barulho excessivo', 'Vizinho com som alto após as 22h', 'Perturbação', 'pendente', '2026-06-06', 1, 1);

INSERT INTO alertas (tipo, valor, titulo, descricao, notificado, data_limite, status, id_condominio) 
VALUES ('multa', 150.00, 'Estacionamento em vaga incorreta', 'Veículo estacionado na vaga de outro morador', 'todos', '2026-06-15', 'ativo', 1);

INSERT INTO encomenda (destinatario, unidade, data_chegada, transportadora, descricao, status, id_usuario) 
VALUES ('João Silva', 'Apartamento 101', '2026-06-06', 'Mercado Livre', 'Caixa média parda', 'aguardando retirada', 1);

ALTER TABLE usuarios MODIFY senha VARCHAR(255) NOT NULL;

SHOW COLUMNS FROM usuarios LIKE 'senha';
select*from usuarios