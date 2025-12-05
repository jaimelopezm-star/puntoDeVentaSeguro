
-- Tabla para almacenar los platillos del recetario
CREATE TABLE IF NOT EXISTS recetario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platillo VARCHAR(255) NOT NULL
);

-- Tabla para almacenar los insumos de cada receta
CREATE TABLE IF NOT EXISTS receta_insumos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    receta_id INT NOT NULL,
    insumo_id INT NOT NULL,
    cantidad DECIMAL(10, 2) NOT NULL,
    unidad VARCHAR(50) NOT NULL,
    FOREIGN KEY (receta_id) REFERENCES recetario(id),
    FOREIGN KEY (insumo_id) REFERENCES inventario(idinventario)
);

-- Tabla de inventario (si no existe)
CREATE TABLE IF NOT EXISTS inventario (
    idinventario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    unidadM VARCHAR(50) NOT NULL
);


-- nuevo script

CREATE TABLE `playa_del_carmenbd`.`cat_unidad_medida` (
  `idcat_unidad_medida` INT NOT NULL,
  `nombre` VARCHAR(45) NULL,
  PRIMARY KEY (`idcat_unidad_medida`));

ALTER TABLE `playa_del_carmenbd`.`cat_unidad_medida` 
CHANGE COLUMN `idcat_unidad_medida` `idcat_unidad_medida` INT(11) NOT NULL AUTO_INCREMENT ;

INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`nombre`) VALUES ('kg');
INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`idcat_unidad_medida`, `nombre`) VALUES ('', 'L');

UPDATE `playa_del_carmenbd`.`cat_unidad_medida` SET `nombre` = 'kilogramo', `abreviatura` = 'kg' WHERE (`idcat_unidad_medida` = '1');
UPDATE `playa_del_carmenbd`.`cat_unidad_medida` SET `nombre` = 'litros', `abreviatura` = 'L' WHERE (`idcat_unidad_medida` = '2');



UPDATE `playa_del_carmenbd`.`cat_unidad_medida` SET `nombre` = 'gramo', `abreviatura` = 'g' WHERE (`idcat_unidad_medida` = '2');
UPDATE `playa_del_carmenbd`.`cat_unidad_medida` SET `nombre` = 'miligramo', `abreviatura` = 'mg' WHERE (`idcat_unidad_medida` = '3');
INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`nombre`, `abreviatura`) VALUES ('libra', 'lb');
INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`nombre`, `abreviatura`) VALUES ('onza', 'oz');
INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`nombre`, `abreviatura`) VALUES ('litro', 'L');
INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`nombre`, `abreviatura`) VALUES ('ml', 'ml');
INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`nombre`, `abreviatura`) VALUES ('taza', 'tz');
INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`nombre`, `abreviatura`) VALUES ('cucharada', 'cda');
INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`nombre`, `abreviatura`) VALUES ('cucharadita', 'cdta');
INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`nombre`, `abreviatura`) VALUES ('galon', 'gal');
INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`nombre`, `abreviatura`) VALUES ('unidad', 'U');
INSERT INTO `playa_del_carmenbd`.`cat_unidad_medida` (`nombre`, `abreviatura`) VALUES ('docena', 'Dc');


ALTER TABLE inventario ADD COLUMN esMenu BOOLEAN DEFAULT FALSE;