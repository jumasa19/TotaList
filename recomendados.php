<?php
session_start();
include('conexion.php');
include('header.php');

if (!isset($_SESSION['ID'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['ID'];

$query_recom = "
    SELECT a.*, COUNT(ag.genero_id) as afinidad
    FROM animes a
    INNER JOIN anime_generos ag ON a.id = ag.anime_id
    WHERE ag.genero_id IN (
        SELECT ag2.genero_id 
        FROM favoritos f
        INNER JOIN anime_generos ag2 ON f.id_anime = ag2.anime_id
        WHERE f.id_usuario = '$user_id'
    )
    AND a.id NOT IN (SELECT id_anime FROM favoritos WHERE id_usuario = '$user_id')
    AND a.id NOT IN (SELECT id_anime FROM listas_usuarios WHERE id_usuario = '$user_id')
    
    GROUP BY a.id
    ORDER BY afinidad DESC, a.score DESC
    LIMIT 16";

$resultado = mysqli_query($conexion, $query_recom);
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
    <title>Recomendados</title>
</head>
<body>
    <div class="container my-5">
        <h2 class="text-white border-bottom border-warning pb-2 mb-4">
            <i class="fa-solid fa-wand-magic-sparkles me-2"></i>Recomendados para ti
        </h2>

        <div class="row">
            <?php if (mysqli_num_rows($resultado) > 0): ?>
                <?php while($anime = mysqli_fetch_assoc($resultado)): ?>
                    <div class="col-md-3 mb-4 recommendation-item">
                        <div class="card bg-dark text-white h-100 border-secondary anime-card">
                            <div class="favorito-btn <?php echo $es_favorito ? 'active' : ''; ?>" data-id="<?php echo $anime['id']; ?>">
                                <i class="<?php echo $es_favorito ? 'fas' : 'far'; ?> fa-heart"></i>
                            </div>
                            <div class="anime-img-container">
                                <img src="<?= $anime['imagen_url'] ?>" class="card-img-top" alt="<?= $anime['titulo'] ?>">
                                
                                <div class="anime-overlay d-flex flex-column justify-content-end p-3">
                                    <h5 class="fw-bold text-warning mb-1"><?= $anime['titulo'] ?></h5>
                                    <p class="small mb-2 text-light" style="font-size: 0.8rem;">
                                        <?= substr($anime['sinopsis'], 0, 100) ?>...
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="detalle.php?id=<?php echo $anime['id']; ?>" class="btn btn-warning btn-sm fw-bold">Ver Detalles</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center text-white py-5">
                    <i class="fa-solid fa-heart-crack fa-3x mb-3"></i>
                    <p>Aún no tenemos suficientes datos. ¡Añade animes a tus favoritos para que podamos recomendarte algo!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include('footer.php'); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/pagina.js"></script>
</body>
</html>