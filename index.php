<?php

session_start();

//NOTA: Al no mostrar errores en el navegador si llega a ocurrir un error saldra una pantalla que dice no funciona esta pagina 
ini_set("display_errors", 1); // 0 no muestra errores en el navegador, 1 si los muestra
ini_set("log_errors", 1); //Queremos crear un archivo de errores
ini_set("error_log", __DIR__ . "/error_log.txt"); //Direccion donde queremos guardar el archivo log

/* -------------------------------------------------------------------------- */
/*                                 CONTROLLERS                                */
/* -------------------------------------------------------------------------- */

require_once "brules/plantilla.controller.php";
require_once "brules/usuarios.controller.php";
require_once "brules/platillos.controller.php";
require_once "brules/categoria.controller.php";
require_once "brules/mesa.controller.php";
require_once "brules/caja.controller.php";
require_once "brules/cuentasPagadas.controller.php";
require_once "brules/cancelacion.controller.php";
require_once "brules/pedidosRecientes.controller.php";
require_once "brules/pedidos.controller.php";
require_once "brules/inventario.controller.php";
require_once "brules/gastos.controller.php";
require_once "brules/historialGastos.controller.php";
require_once "brules/catPlatillos.controller.php";
require_once "brules/catInventario.controller.php";
require_once "brules/platillosPedidosRecientes.controller.php";
require_once "brules/recetario.controller.php";
require_once "brules/pedidoRapido.controller.php";
require_once "brules/historialCajas.controller.php";






/* -------------------------------------------------------------------------- */
/*                                   MODELS                                   */
/* -------------------------------------------------------------------------- */


require_once "database/usuarios.model.php";
require_once "database/platillos.model.php";
require_once "database/categoria.model.php";
require_once "database/mesa.model.php";
require_once "database/caja.model.php";
require_once "database/cuentasPagadas.model.php";
require_once "database/cancelacion.model.php";
require_once "database/pedidosRecientes.model.php";
require_once "database/pedidos.model.php";
require_once "database/inventario.model.php";
require_once "database/gastos.model.php";
require_once "database/historialGastos.model.php";
require_once "database/catPlatillos.model.php";
require_once "database/catInventario.model.php";
require_once "database/platillosPedidosRecientes.model.php";
require_once "database/recetario.model.php";
require_once "database/pedidoRapido.model.php";

require_once "database/historialCajas.model.php";






$plantilla = new PlantillaController();
$plantilla->ctrPlantilla();
?>