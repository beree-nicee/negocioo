<h1>Actualizar municipio</h1>
<form action="municipio.php?accion=actualizar&id=<?php echo $id; ?>" method="POST">
    <label for="">Nombre del municipio</label>
    <input type="text" name="municipio" value="<?php echo $data['municipio'];?>">

    <label for="lang">Estado</label>

    <select name="id_estado" id="id_estado">
        <?php foreach($estados as $estado):
        $selected='';
        if($data["id_estado"]==$estado["id_estado"])
            $selected='selected';
        ?>
        <option value="<?php echo $estado['id_estado'];?>" <?php echo
        $selected; ?>>
            <?php echo $estado['estado'];?>
        </option>
    <?php endforeach;?>
    </select>

    <input type="submit" name="enviar" value="Guardar">
    
</form>