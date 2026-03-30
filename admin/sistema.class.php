<?php
require_once(__DIR__."/config.php");
class Sistema{
    var$db;

    function __construct() {
        // Iniciar sesión si no se ha iniciado ya
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
    function conectar(){
        if (!is_null($this->db)) {
            return;
        }
        

        try {
            $this->db = new PDO(
                DBDRIVER.":host=".DBHOST.";dbname=".DBNAME, DBUSER, DBPASSWORD
            );
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    function alerta($tipo,$mensaje) {
        if (!is_null($tipo) && !is_null($mensaje)){    
        $alerta = array();
        $alerta['tipo']=$tipo;
        $alerta['mensaje']=$mensaje;
        include(__DIR__ . '/views/alerta.php');
        }
    }

    function cargarFotografia($nombreInput, $carpeta, $data){
        // 1. Validar que el archivo exista en $_FILES y no tenga errores
        if (isset($_FILES[$nombreInput]) && $_FILES[$nombreInput]['error'] == UPLOAD_ERR_OK) {
            $origen = $_FILES[$nombreInput]['tmp_name'];
            $partes = explode('.', $_FILES[$nombreInput]['name']);
            // 2. Obtener extensión (definirla PRIMERO)
            $extension = strtolower(end($partes));
            $maxSize = 50 * 1024 * 1024; //  MB en bytes
            if ($_FILES[$nombreInput]['size'] > $maxSize) {
                return null; 
            }
            $permitidosMime = $this->getExtensionesImagenes();
            $tipoArchivo = $_FILES[$nombreInput]['type'];
            //$permitidos = $this->getExtensionesImagenes(); //array de image/jpeg}
            $extensionesPermitidas = array('jpg', 'jpeg', 'png', 'gif', 'webp');
            
            if (in_array($tipoArchivo, $permitidosMime) && in_array($extension, $extensionesPermitidas)) {
               $nombreArchivo = $data['rfc'] . '.' . $extension;
                $destino = __DIR__ . '/../uploads/' . $carpeta . '/' . $nombreArchivo;

                if(move_uploaded_file($origen, $destino)){
                    return $nombreArchivo;
                }
            }
        }
        return null;
    }

    public function getExtensionesImagenes(){
        return array('image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/jpg', 'image/pjpeg');
    }
    public function getRoles($correo) {
        $this->conectar();
        $sql = "SELECT r.rol FROM rol r 
                INNER JOIN usuario_rol ur ON r.id_rol = ur.id_rol
                INNER JOIN usuario u ON ur.id_usuario = u.id_usuario
                WHERE u.correo = :correo";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();
        
        // fetchAll(PDO::FETCH_COLUMN) simplifica obtener un array plano
        return $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    }
    /*
    public function getRoles($correo){
        $this->conectar();
        $sql = "select r.rol from rol r inner join usuario_rol ur on r.id_rol = ur.id_rol
                        inner join usuario u on ur.id_usuario = u.id_usuario
            where u.correo=:correo";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();
        $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $aux = [];
        foreach ($roles as $rol) {
            print_r($rol);
            array_push($aux, $rol['rol']);
        }
        return $aux;

    }

    
    public function getPermisos($permiso){
        $this->conectar();
        $sql = "select p.permiso from rol r inner join usuario_rol ur on r.id_rol = ur.id_rol
                            inner join usuario u on ur.id_usuario = u.id_usuario
                            inner join rol_permiso rp on r.id_rol = rp.id_rol
                            inner join permiso p on rp.id_permiso = p.id_permiso
                where u.correo = :correo";
        $stmt = $this->db->prepare($sql);
        $stmt->fetchAll(PDO::FETCH_STR);
        $stmt->bindParam(':correo', $permiso);
        $stmt->execute();
        $permisos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $aux = [];
        foreach ($permisos as $permiso) {
            print_r($permiso);
            array_push($aux, $permiso['permiso ']);
        }
        return $aux;

    }
        */


    public function getPermisos($correo) {
        $this->conectar();
        $sql = "SELECT p.permiso FROM rol r 
                INNER JOIN usuario_rol ur ON r.id_rol = ur.id_rol
                INNER JOIN usuario u ON ur.id_usuario = u.id_usuario
                INNER JOIN rol_permiso rp ON r.id_rol = rp.id_rol
                INNER JOIN permiso p ON rp.id_permiso = p.id_permiso
                WHERE u.correo = :correo";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':correo', $correo);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
    }

    public function login($correo, $contrasena){
        $this->conectar();
        $contrasena = md5($contrasena);
        $sql = "SELECT * FROM usuario WHERE correo = :correo AND contrasena = :contrasena";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
        $stmt->bindParam(':contrasena', $contrasena, PDO::PARAM_STR);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        if (isset($usuario['correo'])){
            $_SESSION['validado'] = true;
            $_SESSION['correo'] = $usuario['correo'];
            $_SESSION['roles'] = $this->getRoles($usuario['correo']);
            $_SESSION['permisos'] = $this->getPermisos($usuario['correo']);
            return true;
        }else{
            session_destroy();
            return false;
        }
    }

    public function logout(){
        unset($_SESSION);
        session_destroy();
    }

    public function checarRol($rol){
        if (isset($_SESSION['validado']) && $_SESSION['validado'] === true) {
           $roles = $_SESSION['roles'];
           if (in_array($rol, $roles)) {
                return true;
            }
        }
        $this->alerta("danger", "No tienes el rol necesario para acceder a esta sección");
        die();   
        return false;
    }
    
    public function validarPermiso($permiso){
        if (isset($_SESSION['validado']) && $_SESSION['validado'] === true) {
            $permisos = $_SESSION['permisos'];
            if (in_array($permiso, $permisos)) {
                return true;
            }
        }
         
        return false;
    }

    function envioCorreo($nombre_destinatario, $destinatario, $asunto, $cuerpo) {
        // 1. Cargar el autoloader de Composer
        require_once __DIR__ . '/../vendor/autoload.php';

        // 2. Instanciar usando el nombre completo de la clase (Namespace)
        // Esto evita tener que usar la palabra reservada 'use' dentro de la función
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        try {
            // Configuración del servidor
            $mail->isSMTP();
            $mail->SMTPDebug = 0; // Cambiar a 2 para debuguear si hay errores
            $mail->Host       = 'smtp.gmail.com';
            $mail->Port       = 465;
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            $mail->SMTPAuth   = true;
            $mail->Username   = '23030687@itcelaya.edu.mx';
            $mail->Password   = 'bgum mgjl vvyv rkxi';

            // Destinatarios
            $mail->setFrom('23030687@itcelaya.edu.mx', 'Berenice');
            $mail->addAddress($destinatario, $nombre_destinatario);

            // Contenido del correo
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = $asunto;
            $mail->Body    = $cuerpo;
            $mail->AltBody = strip_tags($cuerpo);

            return $mail->send();
            
        } catch (\PHPMailer\PHPMailer\Exception $e) {
            // Log de errores en caso de fallo
            error_log("Error al enviar correo: {$mail->ErrorInfo}");
            return false;
        }
    } 
}



