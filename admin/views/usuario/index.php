<h1>Usuarios</h1>
<a href="usuario.php?accion=crear" class="btn btn-success">Nuevo</a>
<table class="table">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Correo</th>
            <th scope="col">Contrasena</th>
        </tr>
    </thead>
    <tbody>

        <?php
        foreach ($usuarios as $usuario): ?>
            <tr>
                <th scope="row"><?php echo $usuario['id_usuario']; ?></th>
                <td><?php echo $usuario['correo']; ?></td>
                <td><?php echo $usuario['contrasena']; ?></td>
                <td>
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <a href="usuario.php?accion=actualizar&id=<?php echo $usuario['id_usuario']; ?>" class="btn btn-warning">Editar</a>
                        <a href="usuario.php?accion=borrar&id=<?php echo $usuario['id_usuario']; ?>" class="btn btn-danger">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>