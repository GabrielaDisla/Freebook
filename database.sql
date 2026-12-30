create table usuarios (
    ID int auto_increment primary key,
    nombre varchar(100) not null,
    Usuario varchar(50) not null,
    Correo varchar(150) not null,
    Password varchar(255) not null,
    fecha_registro timestamp default current_timestamp,
    unique key (Usuario),
    unique key (Correo)
);

create table libros (
    ID int auto_increment primary key,
    Titulo varchar(200) not null,
    Autor varchar(200) not null,
    Categoria varchar(110) not null,
    Correo varchar(150),
    Descripcion text,
    Archivo varchar(255),
    usuario_ID int not null,
    fecha_publicacion timestamp default current_timestamp,
    foreign key (usuario_ID) references usuarios(ID)
);
