<h1>Nuevo municipio</h1>
<form action="municipio.php?accion=crear" method="POST">
    <label for="">Nombre del municipio</label>
    <input type="text" name="municipio" required>
    <label for="lang">Estado</label>
    <select name="id_estado">
        <?php foreach($estados as $estado):
            ?>
        <option value="<?php echo $estado['id_estado']?>"><?php echo $estado['estado'] ?></option>
        <?php endforeach;?>
    </select>
    <input type="submit" name="enviar" value="Guardar">
</form>