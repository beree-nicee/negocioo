<div class="form-container">
    <h1><?php echo ($accion == 'actualizar') ? 'Modificar Empleado' : 'Crear Empleado'; ?></h1>
    <div class="photo-preview-container">
        <?php 
            // 1. Imagen por defecto
            $rutaImagen = "../images/default-avatar.jpg"; 

            // 2. Si estamos editando y hay un nombre de archivo en la BD
            if ($accion == 'actualizar' && !empty($data['fotografia'])) {
                // Construimos la ruta hacia la carpeta de uploads
                $rutaImagen = "../uploads/empleado/" . $data['fotografia'];
            }
        ?>
        <div class="circle-wrapper">
            <img src="<?php echo $rutaImagen; ?>" alt="Perfil" class="profile-circle">
        </div>
    </div>

    
    <form action="empleado.php?accion=<?php echo $accion; echo ($accion == 'actualizar') ? '&id=' . $id : ''; ?>" method="POST" enctype="multipart/form-data" class="grid-form">
        
        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?php echo (isset($data['nombre'])) ? $data['nombre'] : ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Primer Apellido</label>
            <input type="text" name="primer_apellido" value="<?php echo (isset($data['primer_apellido'])) ? $data['primer_apellido'] : ''; ?>" required>
        </div>

        <div class="form-group">
            <label>Segundo Apellido</label>
            <input type="text" name="segundo_apellido" value="<?php echo (isset($data['segundo_apellido'])) ? $data['segundo_apellido'] : ''; ?>" required>
        </div>

        <div class="form-group">
            <label>Fecha de Nacimiento</label>
            <input type="date" name="fecha_nacimiento" value="<?php echo (isset($data['fecha_nacimiento'])) ? $data['fecha_nacimiento'] : ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label>RFC</label>
            <input type="text" minlength="12" maxlength="13" pattern="^[A-Z&Ñ]{3,4}\d{6}[A-Z0-9]{3}$" placeholder="GODE561231GR8" name="rfc" value="<?php echo (isset($data['rfc'])) ? $data['rfc'] : ''; ?>" required style="text-transform: uppercase;">
        </div>

        <div class="form-group">
            <label>CURP</label>
            <input type="text" minlength="18" maxlength="18" pattern="^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]\d{1}$" placeholder="AAAA000000XXXXXX00" name="curp" value="<?php echo (isset($data['curp'])) ? $data['curp'] : ''; ?>" required style="text-transform: uppercase;">
        </div>
        
        <div class="form-group">
            <label>Municipio</label>
            <select name="id_municipio" required>
                <option value="">Seleccionar Municipio</option>
                <?php foreach ($municipios as $m): ?>
                    <option value="<?php echo $m['id_municipio']; ?>" <?php echo (isset($data['id_municipio']) && $data['id_municipio'] == $m['id_municipio']) ? 'selected' : ''; ?>>
                        <?php echo $m['municipio']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        
        <div class="form-group">
            <label>Correo Electrónico</label>
            <input type="email" name="correo" value="<?php echo (isset($data['correo'])) ? $data['correo'] : ''; ?>" required>
        </div>

        <div class="form-group">
            <label>
                Contraseña: 
                <?php echo ($accion == 'actualizar') ? '(Dejar vacío para conservar actual)' : ''; ?>
            </label>
            <input type="password" name="contrasena" value="<?php echo (isset($data['contrasena'])) ? $data['contrasena'] : ''; ?>" <?php echo ($accion == 'crear') ? 'required' : ''; ?>>
        </div>
        
        <div class="form-group">
            <label>Negocio</label>
            <select name="id_negocio" required>
                <option value="">-- Seleccionar Negocio --</option>
                <?php foreach ($negocios as $n): ?>
                    <option value="<?php echo $n['id_negocio']; ?>" <?php echo (isset($data['id_negocio']) && $data['id_negocio'] == $n['id_negocio']) ? 'selected' : ''; ?>>
                        <?php echo $n['negocio']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Fotografía</label>
            <input type="file" name="fotografia">
            
            <?php if($accion == 'actualizar' && !empty($data['fotografia'])): ?>
                <small style="color: var(--accent-color);">
                    Archivo actual: <strong><?php echo $data['fotografia']; ?></strong>
                </small>
            <?php endif; ?>

        </div>

        <div class="form-group full-width">
            <button type="submit" name="enviar" class="btn-submit">Guardar Empleado</button>
        </div>
    </form>
</div>



<style>
:root {
    --primary-color: #2c3e50;
    --accent-color: #3498db;
    --bg-color: #f4f7f6;
}

body {
    background-color: var(--bg-color);
    font-family: 'Segoe UI', sans-serif;
    padding: 20px;
}

.form-container {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

h1 {
    color: var(--primary-color);
    text-align: center;
    margin-bottom: 30px;
    font-weight: 300;
}

/* El sistema de rejilla */
.grid-form {
    display: grid;
    grid-template-columns: repeat(2, 1fr); /* Dos columnas */
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

/* Campos que ocupan todo el ancho (como el botón) */
.full-width {
    grid-column: span 2;
}

label {
    font-size: 0.85rem;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    margin-left: 2px;
}

input, select {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 1rem;
    outline: none;
    transition: border-color 0.3s, box-shadow 0.3s;
}

input:focus, select:focus {
    border-color: var(--accent-color);
    box-shadow: 0 0 8px rgba(52, 152, 219, 0.2);
}

.btn-submit {
    background-color: var(--accent-color);
    color: white;
    padding: 15px;
    border: none;
    border-radius: 6px;
    font-size: 1.1rem;
    cursor: pointer;
    transition: background 0.3s;
    margin-top: 20px;
}

.btn-submit:hover {
    background-color: #2980b9;
}

/* Responsivo: 1 columna en celulares */
@media (max-width: 600px) {
    .grid-form {
        grid-template-columns: 1fr;
    }
    .full-width {
        grid-column: span 1;
    }
}

/* Estilos para la foto circular arriba */
.photo-preview-container {
    display: flex;
    justify-content: center;
    margin-bottom: 30px;
}

.circle-wrapper {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    padding: 5px;
    background: white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);

}

.profile-circle {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    display: block;
}

/* Ajuste para el input de archivo original para que no se vea feo */
.form-group input[type="file"] {
    padding: 8px;
    background: #f9f9f9;
    font-size: 0.9rem;
}
</style>
