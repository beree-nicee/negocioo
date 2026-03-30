<h1>Actualizar Usuario</h1>
<form action="usuario.php?accion=actualizar&id=<?php echo $id; ?>" method="POST">
    <label for="">Correo del Usuario</label>
    <input type="text" name="correo" value="<?php echo $data['correo'];?>">
    <input type="text" name="contrasena" value="<?php echo $data['contrasena'];?>">
    <input type="submit" name="enviar" value="Guardar">
</form>

