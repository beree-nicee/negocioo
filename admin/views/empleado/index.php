<h1>Empleados</h1>
<a href="empleado.php?accion=crear" class="btn btn-success">Nuevo</a>
<a href="reportes/empleado.php" class="btn btn-primary" target="_blank">Generar Reporte</a>
<table class="table">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Fotografia:</th>
            <th scope="col">Nombre</th>
            <th scope="col">Primer Apellido</th>
            <th scope="col">Segundo Apellido</th>
            <th scope="col">Fecha de Nacimiento</th>
            <th scope="col">RFC</th>
            <th scope="col">CURP</th>
            <th scope="col">Municipio</th>
            <th scope="col">id_usuario</th>
            <th scope="col">Correo:</th>
            <th scope="col">Negocio:</th>

            
      
        </tr>
    </thead>
    <tbody>

        <?php
        foreach ($empleados as $empleado): ?>
            <tr>
                <th scope="row"><?php echo $empleado['id_empleado']; ?></th>
                <td>
                    <?php if (!empty($empleado['fotografia'])): ?>
                        <img src="../uploads/empleado/<?php echo $empleado['fotografia']; ?>" 
                            alt="Foto"
                            class="rounded-circle" 
                            style="width: 50px; height: 50px; object-fit: cover; border: 1px solid #ddd;">
                    <?php else: ?>
                        <img src="../images/default-avatar.jpg" 
                            alt="Sin foto" 
                            class="rounded-circle" 
                            style="width: 50px; height: 50px; opacity: 0.5; border: 1px solid #eee;">
                    <?php endif; ?>
                </td>
                </td>
                <td><?php echo $empleado['nombre']; ?></td>
                <td><?php echo $empleado['primer_apellido']; ?></td>
                <td><?php echo $empleado['segundo_apellido']; ?></td>
                <td><?php echo $empleado['fecha_nacimiento']; ?></td>
                <td><?php echo $empleado['rfc']; ?></td>
                <td><?php echo $empleado['curp']; ?></td>
                <td><?php echo $empleado['municipio']; ?></td>
                <td><?php echo $empleado['id_usuario']; ?></td>
                <td><?php echo $empleado["correo"]; ?></td>
                <td><?php echo $empleado["negocio"]; ?></td>


                <td>
                    <?php if ($app->validarPermiso("Empleado_editar")): ?>
                        <a href="empleado.php?accion=actualizar&id=<?php echo $empleado['id_empleado']; ?>" class="btn btn-warning">Editar</a>
                    <?php endif; ?>
                </td>
                
                <td>
                    <?php if ($app->validarPermiso("Empleado_eliminar")): ?>
                        <a href="empleado.php?accion=borrar&id=<?php echo $empleado['id_empleado']; ?>" class="btn btn-danger">Eliminar</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


