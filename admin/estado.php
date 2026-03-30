<?php
require_once(__DIR__ . "/sistema.class.php");
require_once(__DIR__ . "/models/estado.php");
$app = new Estado;
$app->checarRol("Administrador");
print_r($_GET);
$id = (isset($_GET['id'])) ? $_GET['id'] : null;
$accion = (isset($_GET['accion'])) ? $_GET['accion'] : null;
include_once(__DIR__ . '/views/header.php');
switch ($accion) {
    case 'crear':
        if (isset($_POST['estado'])) {
            $data = $_POST;
            $cantidad = $app->crear($data);
            
            $estados = $app->leer();
            require(__DIR__ . "/views/estado/index.php");
        } else {
            require(__DIR__ . "/views/estado/formulario_crear.php");
        }

        break;
    case 'actualizar':
        if (isset($_POST['estado'])) {
            $data = $_POST;
            $cantidad = $app->actualizar($id, $data);
            $estados = $app->leer();
            require(__DIR__ . "/views/estado/index.php");
        } else {
            $data=$app->leerUno($id);
            require(__DIR__ . "/views/estado/formulario_actualizar.php");
        }
        break;
    case 'borrar':
        $cantidad = $app->borrar($id);
        if ($cantidad) {
             $mensaje = "Se elimino un registro";
            $app->alerta('success','se elimino el estado');

        }else{
            $app->alerta('danger','no se dio de alta nada');

        }
        
            echo $mensaje;
            $estados = $app->leer();
            require(__DIR__ . "/views/estado/index.php");
        
        break;
    case 'leer':
    default:
        $estados = $app->leer();
        require(__DIR__ . "/views/estado/index.php");
       
}
 include_once(__DIR__ . '/views/footer.php');
