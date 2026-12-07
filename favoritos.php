<?php
session_start();
include('conexion.php');

if (!isset($_SESSION['Usuario'])) {
    header("Location: login.php");
    exit();
}

include('header.php');

$usuario_id = $_SESSION['ID'];

$sql = "SELECT a.* FROM favoritos f JOIN animes a ON f.id_anime = a.id WHERE f.id_usuario = $usuario_id ORDER BY f.fecha_agregado DESC";
$res_favs = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Play:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos/estilos.css">
    <title>Document</title>
</head>
<body>
    <div class="container mt-5 px-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white"><i class="fa-solid fa-heart text-danger me-2"></i>Mi Lista de Favoritos</h2>
            <span class="badge bg-secondary m-3"><?php echo $res_favs->num_rows; ?> Animes</span>
        </div>

        <div class="fila row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 pb-5">
            <?php if ($res_favs && $res_favs->num_rows > 0): ?>
                <?php while($anime = $res_favs->fetch_assoc()): ?>
                    <div class="col columna" id="fav-card-<?php echo $anime['id']; ?>">
                        <div class="anime-fav-container">
                            <div class="favorito-btn active" data-id="<?php echo $anime['id']; ?>">
                                <i class="fas fa-heart text-danger"></i>
                            </div>
                            
                            <a href="detalle.php?id=<?php echo $anime['id']; ?>" class="anime-fav-link">
                                <img src="<?php echo $anime['imagen_url']; ?>" class="img-fluid" alt="<?php echo $anime['titulo']; ?>">
                                
                                <div class="anime-fav-overlay">
                                    <div class="anime-fav-title">
                                        <?php echo htmlspecialchars($anime['titulo']); ?>
                                        <br>
                                        <small class="text-info">Haga clic para ver detalles</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 py-5 text-center empty-fav-container">
                    <div class="empty-fav-content">
                        <i class="fa-solid fa-folder-open fa-5x text-white-50 mb-4 d-block"></i>
                        <h4 class="text-white mb-3">Aún no has guardado ningún anime en tus favoritos.</h4>
                        <a href="busqueda.php" class="btn btn-primary btn-lg px-4">
                            Ir a buscar animes
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php include('footer.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="js/pagina.js"></script>
</body>
</html>