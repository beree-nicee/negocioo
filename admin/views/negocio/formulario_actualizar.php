<h1>Actualizar Negocio</h1>
<form action="negocio.php?accion=actualizar&id=<?php echo $id; ?>" method="POST">
    <label for="">Nombre del negocio</label>
    <input type="text" name="negocio" value="<?php echo $data['negocio'];?>">

    <label for="lang">Municipio</label>

    <select name="id_municipio" id="id_municipio">
        <?php foreach($municipios as $municipio):
        $selected='';
        if($data["id_municipio"]==$municipio["id_municipio"])
            $selected='selected';
        ?>
        <option value="<?php echo $municipio['id_municipio'];?>" <?php echo
        $selected; ?>>
            <?php echo $municipio['municipio'];?>
        </option>
    <?php endforeach;?>
    </select>

    <input type="submit" name="enviar" value="Guardar">
    
</form>