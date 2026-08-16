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
 
 INSERT INTO condominio (nome, bloco) VALUES 
('Residencial Vista Verde', 'A'),
('Residencial Vista Verde', 'B');

-- Inserindo Usuários (Atenção: CPF, Email, Telefone e Ap precisam ser únicos por causa da regra UNIQUE)
INSERT INTO usuarios (nome, senha, cpf, email, telefone, apartamento, tipo_usuario, id_condominio) VALUES 
('Carlos Andrade', 'senha123', '12345678901', 'carlos@email.com', '11999998888', 'Ap 12', 'Administrador', 1),
('Ana Souza', 'senha456', '98765432100', 'ana@email.com', '11988887777', 'Ap 34', 'Morador', 1),
('Bruno Lima', 'senha789', '45678912300', 'bruno@email.com', '11977776666', 'Ap 56', 'Morador', 2);

-- Inserindo Denúncias (Criadas com status diferentes para testar seus SELECTs)
INSERT INTO denuncias (titulo, descricao, categoria, status, data_denuncias, id_usuario, id_condominio) VALUES 
('Barulho de madrugada', 'Morador do andar de cima com som alto após as 22h.', 'Barulho', 'pendente', '2026-08-10', 2, 1),
('Infiltração na garagem', 'Vazamento de água na vaga de número 15.', 'Estrutura', 'em andamento', '2026-08-09', 2, 1),
('Lâmpada queimada', 'Lâmpada do hall do bloco A está queimada.', 'Manutenção', 'resolvida', '2026-08-05', 3, 2),
('Lixo no corredor', 'Deixaram sacolas de lixo na área comum.', 'Limpeza', 'pendente', '2026-08-12', 3, 2);

-- Inserindo Alertas
INSERT INTO alertas (tipo, valor, titulo, descricao, notificado, data_limite, status, id_condominio) VALUES 
('aviso', NULL, 'Dedetização das Áreas Comuns', 'Acontecerá no próximo sábado das 08h às 12h.', 'todos', '2026-08-15', 'ativo', 1),
('multa', 250.00, 'Multa por Uso Incorreto da Piscina', 'Infração das regras do regulamento interno.', 'Ap 34', '2026-08-30', 'ativo', 1);

-- Inserindo Encomendas
INSERT INTO encomenda (destinatario, unidade, data_chegada, transportadora, descricao, status, id_usuario) VALUES 
('Ana Souza', 'Ap 34', '2026-08-11', 'Amazon', 'Caixa de papelão média', 'aguardando retirada', 2),
('Bruno Lima', 'Ap 56', '2026-08-12', 'Mercado Livre', 'Pacote pequeno plástico', 'retirado', 3);

UPDATE usuarios SET senha = '$2y$10$4v9rMCH8G0N2.QdE7g0ZquIe7N0I3vHCHJpby/WlE3e0S8oX.9W1e' WHERE email = 'carlos@email.com';
 ALTER TABLE usuarios MODIFY COLUMN senha VARCHAR(255) NOT NULL;
