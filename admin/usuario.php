<?php
require_once(__DIR__ . "/sistema.class.php");
require_once(__DIR__ . "/models/usuario.php");
$app = new Usuario;
$app->checarRol("Administrador");
print_r($_GET);
$id = (isset($_GET['id'])) ? $_GET['id'] : null;
$accion = (isset($_GET['accion'])) ? $_GET['accion'] : null;
include_once(__DIR__ . '/views/header.php');
switch ($accion) {
    /*case 'crear':
        if (isset($_POST['usuario'])) {
            $data = $_POST;
            $cantidad = $app->crear($data);
            
            $usuarios = $app->leer();
            require(__DIR__ . "/views/usuario/index.php");
        } else {
            require(__DIR__ . "/views/usuario/formulario_crear.php");
        }

        break;
        */
    case 'crear':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = $_POST;
        $cantidad = $app->crear($data);

        $usuarios = $app->leer();
        require(__DIR__ . "/views/usuario/index.php");
    } else {
        require(__DIR__ . "/views/usuario/formulario_crear.php");
    }
    break;
        /*
    case 'actualizar':
        if (isset($_POST['usuario'])) {
            $data = $_POST;
            $cantidad = $app->actualizar($id, $data);
            $usuarios = $app->leer();
            require(__DIR__ . "/views/usuario/index.php");
        } else {
            $data=$app->leerUno($id);
            require(__DIR__ . "/views/usuario/formulario_actualizar.php");
        }
        break;
        */
    case 'actualizar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $cantidad = $app->actualizar($id, $data);
            $usuarios = $app->leer();
            require(__DIR__ . "/views/usuario/index.php");
        } else {
            $data = $app->leerUno($id);
            require(__DIR__ . "/views/usuario/formulario_actualizar.php");
        }
        break;
    case 'borrar':
        $cantidad = $app->borrar($id);
        if ($cantidad) {
            //$mensaje = "Se elimino un registro";
            $app->alerta('success','se elimino el usuario');

        }else{
            $app->alerta('danger','no se dio de alta nada');

        }
        
            echo $mensaje;
            $usuarios = $app->leer();
            require(__DIR__ . "/views/usuario/index.php");
        
        break;
    case 'leer':
    default:
        $usuarios = $app->leer();
        require(__DIR__ . "/views/usuario/index.php");
       
}
 include_once(__DIR__ . '/views/footer.php');
