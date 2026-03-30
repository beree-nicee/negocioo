<?php
require_once(__DIR__ . "/../sistema.class.php");

class Empleado extends Sistema {
    
    function leer() {
        $this->conectar();
        $sql = "SELECT e.*, u.correo, n.negocio, m.municipio 
                FROM empleado e 
                INNER JOIN negocio n ON e.id_negocio = n.id_negocio 
                INNER JOIN municipio m ON e.id_municipio = m.id_municipio 
                INNER JOIN usuario u ON e.id_usuario = u.id_usuario";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $empleados;
    }

    function leer_usuario() {
        $this->conectar();
        $sql = "SELECT * FROM usuario";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function leerUno($id_empleado) {
        $this->conectar();
        $sql = "SELECT e.*, u.correo, n.negocio, m.municipio
                FROM empleado e 
                INNER JOIN negocio n ON e.id_negocio = n.id_negocio 
                INNER JOIN usuario u ON e.id_usuario = u.id_usuario 
                INNER JOIN municipio m ON e.id_municipio = m.id_municipio
                WHERE e.id_empleado = :id_empleado";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":id_empleado", $id_empleado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function crear($data) {
        $this->conectar();
        $this->db->beginTransaction();
        $cantidad = 0;
        try {
            // 1. Verificar si el correo ya existe
            $sql = "SELECT correo FROM usuario WHERE correo = :correo";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':correo', $data['correo'], PDO::PARAM_STR);
            $stmt->execute();

            
            if ($stmt->rowCount() == 0) {
                // 2. Insertar Usuario
                
                $sql = "INSERT INTO usuario (correo, contrasena) VALUES (:correo, :contrasena)";
                $stmt = $this->db->prepare($sql);
                $x = $data['contrasena'];
                $data['contrasena'] = md5($data['contrasena']);
                $stmt->bindParam(':correo', $data['correo'], PDO::PARAM_STR);
                $stmt->bindParam(':contrasena', $data['contrasena'], PDO::PARAM_STR);
                $stmt->execute();
                
                $id_usuario = $this->db->lastInsertId(); // Es más eficiente que hacer otro SELECT

                $fotografia= $this->cargarFotografia('fotografia', 'empleado', $data);
                $sql = "INSERT INTO empleado (nombre, primer_apellido, segundo_apellido, fecha_nacimiento, rfc, curp, id_municipio, id_usuario, id_negocio, fotografia) 
                        VALUES (:nombre, :primer_apellido, :segundo_apellido, :fecha_nacimiento, :rfc, :curp, :id_municipio, :id_usuario, :id_negocio, :fotografia)";
                $stmt = $this->db->prepare($sql);
                
                $stmt->bindParam(':nombre', $data['nombre'], PDO::PARAM_STR);
                $stmt->bindParam(':primer_apellido', $data['primer_apellido'], PDO::PARAM_STR);
                $stmt->bindParam(':segundo_apellido', $data['segundo_apellido'], PDO::PARAM_STR);
                $stmt->bindParam(':fecha_nacimiento', $data['fecha_nacimiento'], PDO::PARAM_STR);
                $stmt->bindParam(':rfc', $data['rfc'], PDO::PARAM_STR);
                $stmt->bindParam(':curp', $data['curp'], PDO::PARAM_STR);
                $stmt->bindParam(':id_municipio', $data['id_municipio'], PDO::PARAM_INT);
                $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
                $stmt->bindParam(':id_negocio', $data['id_negocio'], PDO::PARAM_INT);
                $stmt->bindParam(':fotografia', $fotografia, PDO::PARAM_STR);
                $stmt->execute();
                $cantidad = $stmt->rowCount();
                $cuerpo = 'Bienvenido a la empresa <br>' . $data['nombre'] . '<br> su contraseña es: ' . $x;
                //$cuerpo = 'Bienvenido a la empresa <br>', $data['nombre'], '<br> su contraseña es: ' , $x;
                $asunto = 'Bienvenido al sistema';
                $this -> envioCorreo($data['nombre'], $data['correo'], $asunto, $cuerpo);
                $this->db->commit();
                return $cantidad;
            } else {
                $this->db->rollBack();
                return 0;
            }   
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    function actualizar($id_empleado, $data) {
        $this->conectar(); // Ahora solo conecta si no hay conexión previa
        $this->db->beginTransaction();
        print_r($_FILES);
        //die();
        try {
            $actual = $this->leerUno($id_empleado);
            if (!$actual) {
                if ($this->db->inTransaction()) $this->db->rollBack();
                return 0;
            }
            $id_usuario = $actual['id_usuario'];

            // 1. Validar correo
            if ($actual['correo'] != $data['correo']) {
                $sql = "SELECT correo FROM usuario WHERE correo = :correo";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(':correo', $data['correo'], PDO::PARAM_STR);
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    $this->db->rollBack();
                    return 0;
                }
            }

            // 2. Actualizar Usuario
            $sql = "UPDATE usuario SET correo = :correo WHERE id_usuario = :id_usuario";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':correo', $data['correo']);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();

            // 3. Contraseña
            if (isset($data['contrasena']) && !empty($data['contrasena'])) {
                $pass = md5($data['contrasena']);
                $sql = "UPDATE usuario SET contrasena = :contrasena WHERE id_usuario = :id_usuario";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(':contrasena', $pass);
                $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
                $stmt->execute();
            }

            // 4. Fotografía
            $nombre_foto = $actual['fotografia']; 
            if (isset($_FILES['fotografia']) && $_FILES['fotografia']['error'] == UPLOAD_ERR_OK) {
                $nueva_foto = $this->cargarFotografia('fotografia', 'empleado', $data);
                if ($nueva_foto) {
                    $nombre_foto = $nueva_foto;
                }
            }

            // 5. Update Empleado
            $sql = "UPDATE empleado SET 
                    nombre = :nombre, 
                    primer_apellido = :primer_apellido, 
                    segundo_apellido = :segundo_apellido, 
                    fecha_nacimiento = :fecha_nacimiento, 
                    rfc = :rfc, 
                    curp = :curp, 
                    id_municipio = :id_municipio, 
                    id_negocio = :id_negocio,
                    fotografia = :fotografia
                    WHERE id_empleado = :id_empleado";

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nombre', $data['nombre']);
            $stmt->bindParam(':primer_apellido', $data['primer_apellido']);
            $stmt->bindParam(':segundo_apellido', $data['segundo_apellido']);
            $stmt->bindParam(':fecha_nacimiento', $data['fecha_nacimiento']);
            $stmt->bindParam(':rfc', $data['rfc']);
            $stmt->bindParam(':curp', $data['curp']);
            $stmt->bindParam(':id_municipio', $data['id_municipio'], PDO::PARAM_INT);
            $stmt->bindParam(':id_negocio', $data['id_negocio'], PDO::PARAM_INT);
            $stmt->bindParam(':fotografia', $nombre_foto); 
            $stmt->bindParam(':id_empleado', $id_empleado, PDO::PARAM_INT);
            
            $stmt->execute();
            
            $this->db->commit();
            return 1;

        } catch (PDOException $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }


    
    

    function borrar($id_empleado) {
        $this->conectar();
        $sql = "DELETE FROM empleado WHERE id_empleado = :id_empleado";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id_empleado', $id_empleado, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount();
    }

    
}
?>