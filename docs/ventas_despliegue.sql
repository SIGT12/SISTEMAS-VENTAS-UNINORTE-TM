CREATE TABLE IF NOT EXISTS `tm_usuario` (
  `usu_id` int(11) NOT NULL AUTO_INCREMENT,
  `usu_nom` varchar(150) NOT NULL,
  `usu_sesion` varchar(150) NOT NULL,
  `usu_clave` varchar(255) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`usu_id`),
  UNIQUE KEY `uk_usu_sesion` (`usu_sesion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tm_usuario`
(`usu_nom`,`usu_sesion`,`usu_clave`,`fech_crea`,`fech_modi`,`fech_elim`,`est`)
VALUES
('Administrador','admin','$2y$10$9Q4nwyVW.esDwnZ0PjK5S.vpCWlpGYzZJw/xjjYYZdv51ce4d2IvO',NOW(),NULL,NULL,1)
ON DUPLICATE KEY UPDATE `usu_nom` = VALUES(`usu_nom`), `est` = 1;

CREATE TABLE IF NOT EXISTS `tm_producto` (
  `prod_id` int(11) NOT NULL AUTO_INCREMENT,
  `prod_nom` varchar(150) NOT NULL,
  `fech_crea` datetime DEFAULT NULL,
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`prod_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
