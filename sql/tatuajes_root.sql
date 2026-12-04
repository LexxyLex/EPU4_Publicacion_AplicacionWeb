create database if not exists tatuajes character set utf8mb4 collate utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'pleyades_ink'@'%' IDENTIFIED BY 'Pl3y4d3s#Ink-2026_9xQ';
GRANT ALL PRIVILEGES ON tatuajes.* TO 'pleyades_ink'@'%';
FLUSH PRIVILEGES;

use tatuajes;

create table user(
  id integer not null primary key auto_increment,
  name varchar(255) not null,
  email varchar(255) not null,
  phone varchar(255) not null,
  password varchar(255) not null
);

create table estilo(
  id integer not null primary key auto_increment,
  name varchar(255) not null,
  description varchar(255) not null
);

create table tatuaje(
  id integer not null primary key auto_increment,
  name varchar(255) not null,
  description varchar(255) not null,
  price double not null,
  estilo varchar(255) not null
);

create table tatuador(
  id integer not null primary key auto_increment,
  name varchar(255) not null,
  specialty varchar(255) not null,
  phone varchar(255) not null,
  experience integer not null
);

create table cliente(
  id integer not null primary key auto_increment,
  name varchar(255) not null,
  email varchar(255) not null,
  phone varchar(255) not null,
  birthdate date not null
);

create table cita(
  id integer not null primary key auto_increment,
  cliente varchar(255) not null,
  tatuador varchar(255) not null,
  tatuaje varchar(255) not null,
  fecha datetime not null,
  estado varchar(50) not null
);

insert into user(name, email, phone, password) values
('Ricardo', 'ricardo@tintapleyades.com', '7771234501', '$2y$10$sZ1.GfjdGLuu24QuSvuaL.Uu9Lgk1XtAXd4PBh0yR78cLKiumxmTW'),
('Diego', 'diego@tintapleyades.com', '7771234502', '$2y$10$sZ1.GfjdGLuu24QuSvuaL.Uu9Lgk1XtAXd4PBh0yR78cLKiumxmTW'),
('Oscar', 'oscar@tintapleyades.com', '7771234503', '$2y$10$sZ1.GfjdGLuu24QuSvuaL.Uu9Lgk1XtAXd4PBh0yR78cLKiumxmTW');

insert into estilo(name, description) values
('Realismo', 'Retratos y escenas con sombreado detallado, en negro y gris o a color'),
('Tradicional', 'Líneas gruesas, paleta limitada y motivos clásicos como rosas y anclas'),
('Blackwork', 'Tinta negra sólida, patrones geométricos y contraste alto'),
('Fine line', 'Trazos delgados para piezas pequeñas y minimalistas'),
('Acuarela', 'Manchas de color con degradados que imitan la pintura en agua'),
('Neotradicional', 'Evolución del tradicional con más detalle y una paleta más amplia');

insert into tatuaje(name, description, price, estilo) values
('Rosa con daga', 'Rosa y daga en línea gruesa, 12 cm', 1800.00, 'Tradicional'),
('Retrato de mascota', 'Retrato en negro y gris a partir de foto, 15 cm', 3500.00, 'Realismo'),
('Mandala geométrico', 'Mandala de puntos y líneas para brazo o espalda', 2800.00, 'Blackwork'),
('Luna y estrellas', 'Diseño pequeño de trazo fino para muñeca o tobillo', 900.00, 'Fine line'),
('Colibrí acuarela', 'Colibrí con salpicaduras de color, 10 cm', 2200.00, 'Acuarela'),
('Serpiente y flores', 'Serpiente enroscada entre flores, color amplio', 3200.00, 'Neotradicional'),
('Frase manuscrita', 'Frase corta en letra cursiva, hasta 8 palabras', 700.00, 'Fine line'),
('Brazalete tribal', 'Banda negra continua alrededor del brazo', 2000.00, 'Blackwork');

insert into tatuador(name, specialty, phone, experience) values
('Valeria Montes', 'Realismo y retrato', '7771234601', 8),
('Andrés Quiroz', 'Tradicional y neotradicional', '7771234602', 5),
('Camila Ferrer', 'Fine line y acuarela', '7771234603', 4);

insert into cliente(name, email, phone, birthdate) values
('Mariana López', 'mariana.lopez@correo.com', '7771234701', '1998-04-12'),
('Jorge Salgado', 'jorge.salgado@correo.com', '7771234702', '1995-09-30'),
('Fernanda Ríos', 'fernanda.rios@correo.com', '7771234703', '2001-01-18'),
('Luis Beltrán', 'luis.beltran@correo.com', '7771234704', '1990-07-05');

insert into cita(cliente, tatuador, tatuaje, fecha, estado) values
('Mariana López', 'Camila Ferrer', 'Luna y estrellas', '2026-12-10 11:00:00', 'Confirmada'),
('Jorge Salgado', 'Valeria Montes', 'Retrato de mascota', '2026-12-12 16:00:00', 'Pendiente'),
('Fernanda Ríos', 'Andrés Quiroz', 'Rosa con daga', '2026-12-15 13:30:00', 'Pendiente'),
('Luis Beltrán', 'Andrés Quiroz', 'Brazalete tribal', '2026-11-28 10:00:00', 'Realizada');
