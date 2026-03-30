<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>
<body>
    <header>
        <img src="../images/logo.png" alt="">
    </header>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Bussiness Company</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Inicio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php">Link</a>
        </li>
        
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Catalogo
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="estado.php">Estados</a></li>
            <li><a class="dropdown-item" href="municipio.php">Municipio</a></li>
            <li><a class="dropdown-item" href="negocio.php">Negocio</a></li>
            <li><a class="dropdown-item" href="usuario.php">Usuario</a></li>
            <li><a class="dropdown-item" href="empleado.php">Empleado</a></li>
            <li><a class="dropdown-item" href="rol.php">Rol</a></li>
            
          </ul>
        </li>
      </ul>
      <li class="nav-item">
          <a class="nav-link" href="login.php?accion=logout">Logout</a>
        </li>
    </div>
  </div>
</nav>

</body>

</html>