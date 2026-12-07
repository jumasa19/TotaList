<?php
$actual = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Play:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos/header.css"> 
</head>
<body>
    <header class="header text-center">
        <div class="contenedorPrincipal text-start m-3 row">
            <div class="col-1">
                <div class="logo">
                    <a href="inicio.php">
                        <img class="igris img-fluid" src="imagenes/igris.png" alt="Igris">
                    </a>
                </div>
            </div>

            <div class="col-8">
                <nav class="menu navbar navbar-expand-lg">
                    <div class="container-fluid d-flex flex-column align-items-start">
                        <button class="navbar-toggler mx-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a href="inicio.php">
                                        <button class="btn <?= $actual == 'inicio.php' ? 'active' : '' ?>">Inicio</button>
                                    </a>
                                </li>

                                <li class="nav-item dropdown dropdown">
                                    <button class="btn dropdown-toggle <?= ($actual == 'busqueda.php' || $actual == 'top.php') ? 'active' : '' ?>" data-bs-toggle="dropdown">Buscar</button>
                                    <ul class="lista dropdown-menu">
                                        <li>
                                            <div class="desplegable">
                                                <a class="dropdown-item <?= $actual == 'busqueda.php' ? 'active' : '' ?>" href="busqueda.php" >Busqueda Anime </a>
                                                <a class="dropdown-item <?= $actual == 'busqueda.php?temporada=actual' ? 'active' : '' ?>" href="busqueda.php?temporada=actual">Animes Temporada</a>
                                                <a class="dropdown-item <?= $actual == 'top.php' ? 'active' : '' ?>" href="top.php">Top animes</a>
                                            </div>
                                        </li>
                                    </ul>
                                </li>

                                <li class="nav-item dropdown dropdown">
                                    <button class="btn dropdown-toggle" data-bs-toggle="dropdown">Anime</button>
                                    <ul class="lista dropdown-menu">
                                        <li>
                                            <div class="desplegable2">
                                                <a class="dropdown-item" href="recomendados.php">Animes recomendados</a>
                                                <a class="dropdown-item" href="estrenos.php">Estrenos Anime</a>
                                                <a class="dropdown-item" href="random.php">Anime aleatorio</a>
                                            </div>
                                        </li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <a href="contacto.php">
                                        <button class="btn <?= $actual == 'contacto.php' ? 'active' : '' ?>">Contacto</button>
                                    </a>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="boton col-3 d-flex justify-content-end align-items-center">
                <?php if (isset($_SESSION['Usuario'])): ?>
                    <div class="dropdown">
                        <button class="btn btn-dark dropdown-toggle d-flex align-items-center" type="button" id="dropdownMenuUser" data-bs-toggle="dropdown" aria-expanded="false" style="background: transparent; border: none;">
                            <?php
                                 $mini_foto = 'imagenes/default.png'; 

                                 if (isset($_SESSION['Foto']) && !empty($_SESSION['Foto'])) {
                                    if ($_SESSION['Foto'] === 'default.png') {
                                        $mini_foto = 'imagenes/default.png'; 
                                    } else {
                                        $ruta_usuario = 'uploads/perfil/' . $_SESSION['Foto'];
                                        if(file_exists($ruta_usuario)) {
                                            $mini_foto = $ruta_usuario;
                                        } else {
                                            $mini_foto = 'imagenes/default.png';
                                        }
                                    }
                                 }
                            ?>
                            <img src="<?php echo $mini_foto; ?>" class="avatar-nav me-2" alt="Perfil">
                            <?php echo htmlspecialchars($_SESSION['Usuario']); ?>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow" aria-labelledby="dropdownMenuUser">
                            <li>
                                <a class="dropdown-item" href="perfil.php">
                                    <i class="fa-solid fa-user me-2 <?= $actual == 'perfil.php' ? 'active' : '' ?>"></i> Mi Perfil
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="favoritos.php">
                                     <i class="fa-solid fa-heart me-2 text-danger"></i> Mis Favoritos
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="lista.php">
                                    <i class="fa-solid fa-layer-group me-2"></i> Mi Lista
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider border-secondary">
                            </li>

                            <li>
                                <a class="dropdown-item text-danger" href="CerrarSesion.php">
                                    <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>
</body>
</html>