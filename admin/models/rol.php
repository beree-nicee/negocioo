<?php
require_once(__DIR__."/../sistema.class.php");
class Rol extends Sistema {
    function leer(){
        $this ->conectar();
        $sql="select * from rol";
        $stmt =$this->db->prepare($sql);
        $stmt ->execute();
        $roles=$stmt->fetchAll(PDO::FETCH_ASSOC);
        return $roles;

    }
    function leerUno($id_rol){
        $this ->conectar();
        $sql="select * from rol where id_rol = :id_rol";
        $stmt =$this->db->prepare($sql);
        $stmt-> bindParam(":id_rol",$id_rol,PDO::PARAM_INT);
        $stmt ->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);

    }
    function crear($data){
        $this->conectar();
        $sql="INSERT INTO rol(rol) VALUES (:rol)";
        $stmt =$this->db->prepare($sql);
        $stmt->bindParam(':rol',$data['rol'],PDO::PARAM_STR);
        $resultado= $stmt->execute();
        $cantidad=$stmt->rowCount();
        return $cantidad;

    }
    function actualizar($id_rol,$data){
        $this->conectar();
        $sql="UPDATE rol SET rol=:rol WHERE id_rol=:id_rol";
        $stmt=$this->db->prepare($sql);
        $stmt->bindParam(':rol',$data['rol'],PDO::PARAM_STR);
        $stmt->bindParam(':id_rol',$id_rol,PDO::PARAM_INT);
        $resultado=$stmt->execute();
        $cantidad=$stmt->rowCount();
        return $cantidad;

    }
    function borrar($id_rol){
        $this->conectar();
        $sql="DELETE FROM rol WHERE id_rol=:id_rol";
        $stmt =$this->db->prepare($sql);
        $stmt->bindParam(':id_rol',$id_rol,PDO::PARAM_INT);
        $stmt->execute();
        $cantidad=$stmt->rowCount();
        return $cantidad;
    }

};