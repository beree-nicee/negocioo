<h1>Actualizar Rol</h1>
<form action="rol.php?accion=actualizar&id=<?php echo $id; ?>" method="POST">
    <label for="">Nombre del Rol</label>
    <input type="text" name="rol" value="<?php echo $data['rol'];?>">
    <input type="submit" name="enviar" value="Guardar">
</form>