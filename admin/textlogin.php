<?php
require_once(__DIR__."/sistema.class.php");
$app = new Sistema();
$roles = $app->getRoles('berenicerc@gmail.com');
print_r($roles);
$permisos = $app->getPermisos('berenicerc@gmail.com');
print_r($permisos);
if(isset($_SESSION['perrito'])){
    $_SESSION['perrito'] = $_SESSION['perrito'] * 5;
}
if($app->login('berenicerc@gmail.com', '12345')){
    echo "BienvenidA";
} else {
    echo "Login fallido";
}
print_r($_SESSION);
?>


<?php