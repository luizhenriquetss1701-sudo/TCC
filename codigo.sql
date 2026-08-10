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
status enum ('pendente', 'em andamento', 'resolvida', 'rejeitada') default 'pendente',
data_denuncias date not null,
id_usuario int not null,
foreign key (id_usuario) references usuarios (id_usuario)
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
 

INSERT INTO condominio (nome, bloco) VALUES
('Condomínio Residencial Primavera', 'A'),
('Condomínio Parque das Flores', 'B'),
('Condomínio Vila Verde', 'C'),
('Condomínio Jardim Europa', 'D'),
('Condomínio Morada do Sol', 'E');


INSERT INTO usuarios 
(nome, senha, cpf, email, telefone, apartamento, id_condominio) VALUES
('João Silva', '12345678', '12345678901', 'joao@email.com', '11987654321', '101', 1),
('Maria Santos', '87654321', '23456789012', 'maria@email.com', '11987654322', '202', 2),
('Carlos Oliveira', '11223344', '34567890123', 'carlos@email.com', '11987654323', '303', 3),
('Ana Souza', '44332211', '45678901234', 'ana@email.com', '11987654324', '404', 4),
('Pedro Costa', '55667788', '56789012345', 'pedro@email.com', '11987654325', '505', 5);




INSERT INTO denuncias
(titulo, descricao, categoria, status, data_denuncias, id_usuario) VALUES
(
'Lâmpada queimada no corredor',
'A iluminação do corredor do primeiro andar está queimada.',
'Iluminação',
'pendente',
'2026-08-01',
1
),
(
'Vazamento de água',
'Foi identificado um vazamento próximo à área da garagem.',
'Manutenção',
'em andamento',
'2026-08-02',
2
),
(
'Lixo acumulado',
'Existe acúmulo de lixo próximo à entrada do condomínio.',
'Limpeza',
'resolvida',
'2026-08-03',
3
),
(
'Problema no portão',
'O portão eletrônico da garagem está apresentando problemas.',
'Segurança',
'em andamento',
'2026-08-04',
4
),
(
'Barulho após horário permitido',
'Foi registrado barulho excessivo durante o período noturno.',
'Convivência',
'rejeitada',
'2026-08-05',
5
);


INSERT INTO alertas
(tipo, valor, titulo, descricao, notificado, data_limite, status, id_condominio) VALUES
(
'aviso',
NULL,
'Manutenção do elevador',
'O elevador ficará temporariamente indisponível para manutenção.',
'todos',
'2026-08-15',
'ativo',
1
),
(
'prazo',
NULL,
'Prazo para pagamento do condomínio',
'O prazo para pagamento da taxa condominial está próximo.',
'todos',
'2026-08-10',
'ativo',
2
),
(
'multa',
150.00,
'Multa por atraso',
'Multa referente ao atraso no pagamento da taxa condominial.',
'admin',
'2026-08-12',
'ativo',
3
),
(
'aviso',
NULL,
'Limpeza da caixa d’água',
'A limpeza da caixa d’água será realizada nesta semana.',
'todos',
'2026-08-20',
'ativo',
4
),
(
'prazo',
NULL,
'Cadastro de visitantes',
'Prazo final para atualização do cadastro de visitantes.',
'todos',
'2026-08-18',
'ativo',
5
);

INSERT INTO encomenda
(destinatario, unidade, data_chegada, transportadora, descricao, status, id_usuario) VALUES
(
'João Silva',
'101',
'2026-08-01',
'Correios',
'Encomenda contendo produtos pessoais.',
'aguardando retirada',
1
),
(
'Maria Santos',
'202',
'2026-08-02',
'Mercado Livre',
'Pacote contendo produtos eletrônicos.',
'retirado',
2
),
(
'Carlos Oliveira',
'303',
'2026-08-03',
'Amazon',
'Encomenda contendo livros.',
'aguardando retirada',
3
),
(
'Ana Souza',
'404',
'2026-08-04',
'Shopee',
'Pacote contendo roupas e acessórios.',
'retirado',
4
),
(
'Pedro Costa',
'505',
'2026-08-05',
'Jadlog',
'Encomenda contendo produtos para casa.',
'aguardando retirada',
5
);
 
ALTER TABLE usuarios ADD COLUMN tipo_usuario ENUM('Administrador', 'Morador') DEFAULT 'Morador';
drop table administrador;
 
UPDATE usuarios 
SET tipo_usuario = ('Administrador') 
WHERE email = 'luizhenriquetss1701@gmail.com';

select*from usuarios;
 
ALTER TABLE usuarios MODIFY COLUMN senha VARCHAR(32) NOT NULL;

INSERT INTO usuarios 
(nome, senha, cpf, email, telefone, apartamento, id_condominio, tipo_usuario) VALUES
('Luiz', '12345678001', '234241145', 'Lu123@email.com', '11987654456', '190', 1, 'Administrador');



