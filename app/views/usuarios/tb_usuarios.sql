CREATE TABLE tb_usuarios (
    id                 INT (11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre             VARCHAR (512) NOT NULL,
    ap_paterno         VARCHAR (512) NOT NULL,
    ap_materno         VARCHAR (512) NOT NULL,
    ci                 VARCHAR (512) NOT NULL,
    fecha_nacimiento   VARCHAR (512) NOT NULL,
    pais               VARCHAR (512) NOT NULL,
    telefono           VARCHAR (512) NOT NULL,
    codigo_postal      VARCHAR (512) NOT NULL,
    foto_perfil        TEXT NULL,
    email              VARCHAR (512) NOT NULL,
    password           VARCHAR (512) NOT NULL,
    token              VARCHAR (512) NOT NULL,
    cargo              VARCHAR (512) NOT NULL,
    user_creacion      VARCHAR (512) NOT NULL,
    user_actualizacion VARCHAR (512) NOT NULL,
    user_eliminacion   VARCHAR (512) NOT NULL,
    fyh_creacion       DATETIME NULL,
    fyh_actualizacion  DATETIME NULL,
    fyh_eliminacion    DATETIME NULL,
    estado             VARCHAR (512) NULL
);

INSERT INTO `tb_usuarios` (`id`, `nombre`, `ap_paterno`, `ap_materno`, `ci`, `fecha_nacimiento`, `pais`, `telefono`, `codigo_postal`, `foto_perfil`, `email`, `password`, `token`, `cargo`, `user_creacion`, `user_actualizacion`, `user_eliminacion`, `fyh_creacion`, `fyh_actualizacion`, `fyh_eliminacion`, `estado`) VALUES (NULL, 'Daniel', 'Villacampa', 'Morales', '50050050J', '13/01/1997', 'España', '606992032', '28665', NULL, 'daniel.villacampa@gmail.com', '12345', '', 'Administrador', 'Daniel', '', '', '2025-04-26 20:05:33', NULL, NULL, '1');