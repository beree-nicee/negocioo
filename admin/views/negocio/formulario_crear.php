<h1>Nuevo Negocio</h1>
<form action="negocio.php?accion=crear" method="POST">
    <label for="">Nombre del negocio</label>
    <input type="text" name="negocio" required>
    <label for="lang">Municipio</label>
    <select name="id_municipio">
        <?php foreach($municipios as $municipio):
            ?>
        <option value="<?php echo $municipio['id_municipio']?>"><?php echo $municipio['municipio'] ?></option>
        <?php endforeach;?>
    </select>
    <input type="submit" name="enviar" value="Guardar">
</form>




