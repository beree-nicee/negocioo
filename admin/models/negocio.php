<?php
require_once(__DIR__."/../sistema.class.php");

class Negocio extends Sistema {

    function leer(){
        $this->conectar();
        $sql = "SELECT n.*, m.municipio, e.estado
                FROM negocio n
                INNER JOIN municipio m ON n.id_municipio = m.id_municipio
                INNER JOIN estado e ON m.id_estado = e.id_estado";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function leerUno($id_negocio){
        $this ->conectar();
        $sql="select * from negocio where id_negocio = :id_negocio";
        $stmt =$this->db->prepare($sql);
        $stmt-> bindParam(":id_negocio",$id_negocio,PDO::PARAM_INT);
        $stmt ->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);

    }

    function crear($data){
        $this->conectar();
        $sql = "INSERT INTO negocio (negocio, id_municipio)
                VALUES (:negocio, :id_municipio)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':negocio', $data['negocio'], PDO::PARAM_STR);
        $stmt->bindParam(':id_municipio', $data['id_municipio'], PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->rowCount();
    }
    function actualizar($id, $data){
        $this->conectar();
        $sql = "UPDATE negocio SET negocio = :negocio,id_municipio = :id_municipio WHERE id_negocio = :id_negocio";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':negocio', $data['negocio'], PDO::PARAM_STR);
        $stmt->bindParam(':id_municipio', $data['id_municipio'], PDO::PARAM_INT);
        $stmt->bindParam(':id_negocio', $id, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->rowCount();
    }
    /*
    function actualizar($id,$data){
        $this->conectar();
        $sql="UPDATE municipio SET municipio=:municipio WHERE id_municipio=:id_municipio";
        $stmt=$this->db->prepare($sql);
        $stmt->bindParam(':municipio',$data['municipio'],PDO::PARAM_STR);
        $stmt->bindParam(':id_municipio',$id_municipio,PDO::PARAM_INT);
        $resultado=$stmt->execute();
        $cantidad=$stmt->rowCount();
        return $cantidad;

    }*/
    function borrar($id_negocio){
        $this->conectar();
        $sql="DELETE FROM negocio WHERE id_negocio=:id_negocio";
        $stmt =$this->db->prepare($sql);
        $stmt->bindParam(':id_negocio',$id_negocio,PDO::PARAM_INT);
        $stmt->execute();
        $cantidad=$stmt->rowCount();
        return $cantidad;
    }


    function graficar(){
        $this->conectar();
        $sql = "SELECT n.negocio, COUNT(e.id_empleado) AS cantidad
                FROM negocio n
                JOIN empleado e ON n.id_negocio = e.id_negocio
                GROUP BY n.id_negocio";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    

}