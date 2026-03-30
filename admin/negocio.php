<?php
require_once(__DIR__ . "/sistema.class.php");
require_once(__DIR__ . "/models/negocio.php");
require_once(__DIR__ . "/models/municipio.php");

$app = new Negocio;
$app_municipio=new Municipio;
$app->checarRol("Administrador");

$id = (isset($_GET['id'])) ? $_GET['id'] : null;
$accion = (isset($_GET['accion'])) ? $_GET['accion'] : null;
include_once(__DIR__ . '/views/header.php');
//nueva
$municipios=$app_municipio->leer();
switch ($accion) {
    case 'crear':
        if (isset($_POST['negocio'])) {
            $data = $_POST;
            $cantidad = $app->crear($data);
            
            $negocios = $app->leer();
            require(__DIR__ . "/views/negocio/index.php");
        } else {
            require(__DIR__ . "/views/negocio/formulario_crear.php");
        }

        break;
    case 'actualizar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            $cantidad = $app->actualizar($id, $data);
            $negocios = $app->leer();
            require(__DIR__ . "/views/negocio/index.php");
        } else {
            $data = $app->leerUno($id);
            require(__DIR__ . "/views/negocio/formulario_actualizar.php");
        }
        break;
    /*case 'actualizar':
        if (isset($_POST['negocio'])) {
            $data = $_POST;
            $cantidad = $app->actualizar($id, $data);
            $negocios = $app->leer();
            require(__DIR__ . "/views/negocio/index.php");
        } else {
            $data=$app->leerUno($id);
            require(__DIR__ . "/views/negocio/formulario_actualizar.php");
        }
        break;*/
    case 'borrar':
        $cantidad = $app->borrar($id);
        if ($cantidad) {
             $mensaje = "Se elimino un registro";
            $app->alerta('success','se elimino el negocio');

        }else{
            $app->alerta('danger','no se dio de alta nada');

        }
        
            echo $mensaje;
            $negocios = $app->leer();
            require(__DIR__ . "/views/negocio/index.php");
        
        break;
    case 'leer':
    default:
        $negocios = $app->leer();
        require(__DIR__ . "/views/negocio/index.php");
       
}
 include_once(__DIR__ . '/views/footer.php');
