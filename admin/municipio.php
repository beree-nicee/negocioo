<?php
require_once(__DIR__ . "/sistema.class.php");
require_once(__DIR__ . "/models/municipio.php");
require_once(__DIR__ . "/models/estado.php");

$app = new Municipio;
$app_estado=new Estado;
$app->checarRol("Administrador");

$id = (isset($_GET['id'])) ? $_GET['id'] : null;
$accion = (isset($_GET['accion'])) ? $_GET['accion'] : null;
include_once(__DIR__ . '/views/header.php');
//nueva
$estados=$app_estado->leer();
switch ($accion) {
    case 'crear':
        if (isset($_POST['municipio'])) {
            $data = $_POST;
            $cantidad = $app->crear($data);
            
            $municipios = $app->leer();
            require(__DIR__ . "/views/municipio/index.php");
        } else {
            require(__DIR__ . "/views/municipio/formulario_crear.php");
        }

        break;
    case 'actualizar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $cantidad = $app->actualizar($id, $data);
            $municipios = $app->leer();
            require(__DIR__ . "/views/municipio/index.php");
        } else {
            $data = $app->leerUno($id);
            require(__DIR__ . "/views/municipio/formulario_actualizar.php");
        }
        break;
    /*case 'actualizar':
        if (isset($_POST['municipio'])) {
            $data = $_POST;
            $cantidad = $app->actualizar($id, $data);
            $municipios = $app->leer();
            require(__DIR__ . "/views/municipio/index.php");
        } else {
            $data=$app->leerUno($id);
            require(__DIR__ . "/views/municipio/formulario_actualizar.php");
        }
        break;*/
    case 'borrar':
        $cantidad = $app->borrar($id);
        if ($cantidad) {
             $mensaje = "Se elimino un registro";
            $app->alerta('success','se elimino el municipio');

        }else{
            $app->alerta('danger','no se dio de alta nada');

        }
        
            echo $mensaje;
            $municipios = $app->leer();
            require(__DIR__ . "/views/municipio/index.php");
        
        break;
    case 'leer':
    default:
        $municipios = $app->leer();
        require(__DIR__ . "/views/municipio/index.php");
       
}
 include_once(__DIR__ . '/views/footer.php');
