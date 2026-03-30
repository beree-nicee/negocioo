<?php
require_once(__DIR__."/sistema.class.php");
$app = new Sistema();
$accion = isset($_GET['accion']) ? $_GET['accion'] : '';
$mensaje = isset($_GET['mensaje']) ? $_GET['mensaje'] : '';

switch($accion){
    case 'login':
        if(isset($_POST['correo']) && isset($_POST['contrasena'])){
            $correo = $_POST['correo'];
            $contrasena = $_POST['contrasena'];
            if($app->login($correo, $contrasena)){
                header("Location: index.php");
                exit();
            } else {
                $app->alerta("danger", "Correo o contraseña incorrectos");
            }
        } else {
            $app->alerta("danger", "Completa");
        }
        //require_once(__DIR__ . "/views/login/login_header.php");
        include(__DIR__ . "/views/login/index.php");
        break;
    case 'recuperar':
        require_once(__DIR__ . "/views/login/login_header.php");
        break;
    case 'logout':
        $app->logout();
        //require_once(__DIR__ . "/views/login/login_header.php");
        $app->alerta("success", "Has cerrado sesión correctamente");
        include(__DIR__ . "/views/login/index.php");
        break;
    default:
        require_once(__DIR__ . "/views/login/login_header.php");
        include(__DIR__ . "/views/login/index.php");
        //break;
}
?>