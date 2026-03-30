<h1>Negocios</h1>
<a href="negocio.php?accion=crear" class="btn btn-success">Nuevo</a>
<table class="table">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Nombre</th>
            <th scope="col">Opciones</th>
        </tr>
    </thead>
    <tbody>

        <?php
        foreach ($negocios as $negocio): ?>
            <tr>
                <th scope="row"><?php echo $negocio['id_negocio']; ?></th>
                <td><?php echo $negocio['negocio']; ?></td>
                <td><?php echo $negocio['municipio']; ?></td>
                <td>
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <a href="negocio.php?accion=actualizar&id=<?php echo $negocio['id_negocio']; ?>" class="btn btn-warning">Editar</a>
                        <a href="negocio.php?accion=borrar&id=<?php echo $negocio['id_negocio']; ?>" class="btn btn-danger">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>