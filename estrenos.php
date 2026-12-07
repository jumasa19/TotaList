<?php
session_start();
include('conexion.php');
include('header.php'); 

// Supuesto: La columna 'estado' tiene el valor 'Proximamente' para los estrenos.
// Ordenamos por los añadidos más recientemente.
$query_estrenos = "
    SELECT * FROM animes 
    WHERE estado = 'Proximamente' 
    OR temporada_ano > NOW() 
    ORDER BY id DESC"; 

$resultado = mysqli_query($conexion, $query_estrenos);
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
    <title>Estrenos</title>
</head>
<body>
    <div class="container my-5">
    <h2 class="text-white border-bottom border-info pb-2 mb-4">
        <i class="fa-solid fa-calendar-days me-2 text-info"></i>Próximos Estrenos & Nuevas Temporadas
    </h2>

    <div class="row">
        <?php if (mysqli_num_rows($resultado) > 0): ?>
            <?php while($anime = mysqli_fetch_assoc($resultado)): ?>
                <div class="col-md-3 mb-4">
                    <div class="card bg-dark text-white h-100 border-secondary anime-card">
                        <div class="favorito-btn <?php echo $es_favorito ? 'active' : ''; ?>" data-id="<?php echo $anime['id']; ?>">
                            <i class="<?php echo $es_favorito ? 'fas' : 'far'; ?> fa-heart"></i>
                        </div>
                        <div class="anime-img-container">
                            <img src="<?= $anime['imagen_url'] ?>" class="card-img-top" alt="<?= $anime['titulo'] ?>" style="height: 350px; object-fit: cover;">
                            
                            <div class="anime-overlay d-flex flex-column justify-content-end p-3">
                                <h5 class="fw-bold text-info mb-1"><?= $anime['titulo'] ?></h5>
                                <p class="small mb-2 text-light" style="font-size: 0.8rem;">
                                    <?= substr($anime['sinopsis'], 0, 100) ?>...
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-info text-dark">Próximamente</span>
                                    <a href="detalle.php?id=<?= $anime['id'] ?>" class="btn btn-outline-info btn-sm fw-bold">Ver Detalles</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center text-secondary py-5 bg-dark rounded border border-secondary">
                <i class="fa-solid fa-clock fa-3x mb-3 text-info"></i>
                <p class="fs-5">¡Vaya! Parece que no hay estrenos programados por el momento.</p>
                <p class="small">Vuelve a intentarlo más tarde o explora nuestro <a href="top.php" class="text-info">Top de Animes</a>.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include('footer.php');?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/pagina.js"></script>
</body>
</html>
