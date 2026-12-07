<?php
session_start();

if (!isset($_SESSION['Usuario'])) {
    header("Location: login.php");
    exit();
}

include('conexion.php');

$animes_por_pagina = 40;

$pagina_actual = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($pagina_actual < 1) { $pagina_actual = 1; }
$offset = ($pagina_actual - 1) * $animes_por_pagina;

if (!isset($_SESSION['ID'])) {
    $nombre_user = $_SESSION['Usuario'];
    $res_id = $conexion->query("SELECT id FROM usuarios WHERE usuario = '$nombre_user'");
    if ($res_id && $row = $res_id->fetch_assoc()) {
        $_SESSION['ID'] = $row['id'];
    }
}

$sql_top = "SELECT * FROM animes WHERE score > 0 ORDER BY score DESC, titulo ASC LIMIT $animes_por_pagina OFFSET $offset";
$resultados_top = $conexion->query($sql_top);

$seasons = [];
$sql_s = "SELECT DISTINCT temporada_nombre, temporada_ano FROM animes ORDER BY temporada_ano DESC";
$res_s = $conexion->query($sql_s);

$sql_total = "SELECT COUNT(*) as total FROM animes WHERE score > 0";
$resultado_total = $conexion->query($sql_total);
$fila_total = $resultado_total->fetch_assoc();
$total_animes = $fila_total['total'];

$total_paginas = ceil($total_animes / $animes_por_pagina);
?>

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos/estilos.css">
    <title>Top Animes - Mejor Calificados</title>
</head>
<body>
    <div class="top-container container mt-4">
        
        <h1 class="text-white text-center mb-5">Top Animes por Puntuación</h1>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 justify-content-start mb-5">
            <?php 
                if ($resultados_top && $resultados_top->num_rows > 0): 
                    $ranking = $offset;
                    while ($anime = $resultados_top->fetch_assoc()): 
                        $ranking++;
                    $es_favorito = false;
                    if (isset($_SESSION['ID'])) {
                        $id_user = $_SESSION['ID'];
                        $id_ani = $anime['id'];
                        $check_fav = $conexion->query("SELECT id FROM favoritos WHERE id_usuario = $id_user AND id_anime = $id_ani");
                        if ($check_fav && $check_fav->num_rows > 0) $es_favorito = true;
                    }
                ?>
                    <div class="col">
                <div class="card card-anime-dark bg-dark h-100 shadow border-0 card-anime">
                    <div class="img-wrapper position-relative">
                        
                        <div class="ranking-number">
                            <?php echo $ranking; ?>
                        </div>

                        <div class="favorito-btn mt-5 <?php echo $es_favorito ? 'active' : ''; ?>" data-id="<?php echo $anime['id']; ?>">
                            <i class="<?php echo $es_favorito ? 'fas' : 'far'; ?> fa-heart"></i>
                        </div>
                        
                        <img src="<?php echo $anime['imagen_url']; ?>" class="card-img-top" alt="...">
                        
                        <div class="score-badge position-absolute top-0 end-0 m-2 p-1 bg-warning rounded text-dark font-weight-bold">
                            ★ <?php echo number_format($anime['score'], 2); ?>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-white">
                            <?php echo htmlspecialchars($anime['titulo']); ?>
                        </h5>
                        <div class="mt-auto">
                            <a href="detalle.php?id=<?php echo $anime['id']; ?>" class="btn btn-primary text-white w-100">Ver detalles</a>
                        </div>
                    </div>
                </div>
            </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center"><p class="text-white">No hay animes calificados en la base de datos.</p></div>
            <?php endif; ?>
        </div>

        <div class="row mt-5 mb-5">
            <div class="col-12 d-flex justify-content-center">
                <div class="pagination-container d-flex gap-2">
                    
                    <?php if ($pagina_actual > 1): ?>
                        <a href="?page=<?php echo $pagina_actual - 1; ?>" class="btn-pagination">
                            <i class="fas fa-chevron-left"></i> Anteriores <?php echo $animes_por_pagina; ?>
                        </a>
                    <?php else: ?>
                        <span class="btn-pagination disabled">
                            <i class="fas fa-chevron-left"></i> Anteriores <?php echo $animes_por_pagina; ?>
                        </span>
                    <?php endif; ?>

                    <?php if ($pagina_actual < $total_paginas): ?>
                        <a href="?page=<?php echo $pagina_actual + 1; ?>" class="btn-pagination">
                            Siguientes <?php echo $animes_por_pagina; ?> <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php else: ?>
                        <span class="btn-pagination disabled">
                            Siguientes <?php echo $animes_por_pagina; ?> <i class="fas fa-chevron-right"></i>
                        </span>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div> 
    <?php include('footer.php'); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/pagina.js"></script>
</body>
</html>