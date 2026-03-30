<?php
require_once(__DIR__ . "/sistema.class.php");
require_once(__DIR__ . "/models/empleado.php");
require_once(__DIR__ . "/models/usuario.php");  
require_once(__DIR__ . "/models/municipio.php"); 
require_once(__DIR__ . "/models/negocio.php");
$app = new Empleado;
$app->checarRol("Administrador");
$objUsuario = new Usuario;
$objMunicipio = new Municipio;
$objNegocio = new Negocio;
//print_r($_GET);
$id = (isset($_GET['id'])) ? $_GET['id'] : null;
$accion = (isset($_GET['accion'])) ? $_GET['accion'] : null;
$usuarios = $objUsuario->leer(); 
$municipios = $objMunicipio->leer();
$negocios = $objNegocio->leer();
//$empleado = [];
$data = [];

include_once(__DIR__ . '/views/header.php');

switch ($accion) {
    case 'crear':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = $_POST;
        $cantidad = $app->crear($data);

        if($cantidad){
                $app->alerta("success", "Empleado y usuario creados con éxito");
        } else {
            $app->alerta("danger", "Error: El correo ya existe o hubo un problema");
        }

        $empleados = $app->leer();
        require(__DIR__ . "/views/empleado/index.php");
    } else {
        require(__DIR__ . "/views/empleado/formulario.php");
    }
    break;
   
    case 'actualizar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            //print_r($data);
            //die();
            $cantidad = $app->actualizar($id, $data);
            if ($cantidad) {
                $app->alerta('success', 'Empleado actualizado con éxito');
            } else {
                $app->alerta('danger', 'Error al actualizar el empleado');
            }

            $empleados = $app->leer();
            require(__DIR__ . "/views/empleado/index.php");
        } else {
            $data = $app->leerUno($id);
            require(__DIR__ . "/views/empleado/formulario.php");
        }
        break;
    case 'borrar':
        $cantidad = $app->borrar($id);
        if ($cantidad) {
            $app->alerta('success','se elimino el empleado');

        }else{
            $app->alerta('danger','no se dio de alta nada');

        }
        $empleados = $app->leer();
        require(__DIR__ . "/views/empleado/index.php");
        break;
    case 'leer':
    default:
        $empleados = $app->leer();
        require(__DIR__ . "/views/empleado/index.php");
       
}
 include_once(__DIR__ . '/views/footer.php');
