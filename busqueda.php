<?php
session_start();

if (!isset($_SESSION['Usuario'])) {
    header("Location: login.php");
    exit();
}

include('conexion.php');

$user_check = $_SESSION['Usuario'];
$check_user = $conexion->query("SELECT id FROM usuarios WHERE Usuario = '$user_check'");

if ($check_user->num_rows === 0) {
    session_unset();
    session_destroy();
    setcookie("remember_token", "", time() - 3600, "/"); 
    header("Location: login.php?error=Tu cuenta ya no existe");
    exit();
} else {
    $row_u = $check_user->fetch_assoc();
    $_SESSION['ID'] = $row_u['id'];
}


if (!isset($_SESSION['ID'])) {
    $nombre_user = $_SESSION['Usuario'];
    $res_id = $conexion->query("SELECT id FROM usuarios WHERE usuario = '$nombre_user'");
    if ($res_id && $row = $res_id->fetch_assoc()) {
        $_SESSION['ID'] = $row['id'];
    }
}

if (!isset($_SESSION['Usuario']) && isset($_COOKIE['Recordar'])) {
    $token = $_COOKIE['Recordar'];
    $stmt = $conexion->prepare("SELECT Id, Usuario, Correo FROM usuarios WHERE Recordar = ? AND Vencimiento > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $_SESSION['Usuario'] = $row['Usuario'];
        $_SESSION['Correo'] = $row['Correo'];
        $_SESSION['Foto']    = $row['foto_perfil'];
    }
}

$busqueda = isset($_GET['query']) ? trim($_GET['query']) : '';
$temporada = isset($_GET['temporada']) ? $_GET['temporada'] : '';
$year_get = isset($_GET['year']) ? $_GET['year'] : '';
$genero_get = isset($_GET['genero']) ? $_GET['genero'] : '';

$resultados = null;

if ($busqueda != '') {
    if ($busqueda == 'trending') {
        $mes = date("n");
        $year = date("Y");
        $temp_actual = ($mes <= 3) ? "Winter" : (($mes <= 6) ? "Spring" : (($mes <= 9) ? "Summer" : "Fall"));

        $stmt = $conexion->prepare("SELECT * FROM animes WHERE temporada_nombre = ? AND temporada_ano = ? ORDER BY score DESC LIMIT 24");
        $stmt->bind_param("si", $temp_actual, $year);
    } elseif (strlen($busqueda) == 1) {
        $stmt = $conexion->prepare("SELECT * FROM animes WHERE titulo LIKE ? ORDER BY titulo ASC");
        $termino = $busqueda . "%";
        $stmt->bind_param("s", $termino);
    } else {
        $stmt = $conexion->prepare("SELECT * FROM animes WHERE titulo LIKE ? OR titulo_ingles LIKE ?");
        $termino = "%" . $busqueda . "%";
        $stmt->bind_param("ss", $termino, $termino);
    }
} 

elseif ($temporada == "actual") {
    $mes = date("n");
    $year = date("Y");
    $temp_actual = ($mes <= 3) ? "Winter" : (($mes <= 6) ? "Spring" : (($mes <= 9) ? "Summer" : "Fall"));

    $stmt = $conexion->prepare("SELECT * FROM animes WHERE temporada_nombre = ? AND temporada_ano = ? ORDER BY titulo ASC");
    $stmt->bind_param("si", $temp_actual, $year);
}

elseif ($temporada != '' && $year_get != '') {
    $stmt = $conexion->prepare("SELECT * FROM animes WHERE temporada_nombre = ? AND temporada_ano = ? ORDER BY titulo ASC");
    $stmt->bind_param("si", $temporada, $year_get);
}

elseif ($genero_get != '') {
    $stmt = $conexion->prepare("SELECT a.* FROM animes a 
                                INNER JOIN anime_generos ag ON a.id = ag.anime_id 
                                INNER JOIN generos g ON ag.genero_id = g.id 
                                WHERE g.nombre LIKE ? ORDER BY a.titulo ASC");
    $stmt->bind_param("s", $genero_get);
}

if (isset($stmt)) {
    $stmt->execute();
    $resultados = $stmt->get_result();
}

$categorias_generos = [
    'Generos' => 
    [
        'Action' => 'Acción',
        'Adventure' => 'Aventura',
        'Avant Garde' => 'Vanguardia',
        'Award Winning' => 'Ganador del Premio',
        'Boys Love' => 'Amor entre chicos',
        'Comedy' => 'Comedia',
        'Drama' => 'Drama',
        'Fantasy' => 'Fantasía',
        'Girls Love' => 'Amor entre chicas',
        'Gourmet' => 'Gourmet',
        'Horror' => 'Terror',
        'Mystery' => 'Misterio',
        'Sci-Fi' => 'Ciencia Ficción',
        'Suspense' => 'Suspense',
        'Slice of Life' => 'Recuentos de la vida',
        'Supernatural' => 'Sobrenatural',
        'Romance' => 'Romance',
        'Sports' => 'Deportes',
    ],
    'Generos Explicitos' => 
    [
        'Ecchi' => 'Ecchi', 'Erotica' => 'Erótica', 'Hentai' => 'Hentai'
    ],
    'Temas' => 
    [
        'Adult Cast' => 'Reparto adulto', 'Anthropomorphic' => 'Antropomórfico', 'CGDCT' => 'Chicas lindas haciendo cosas lindas',
        'Childcare' => 'Cuidado infantil', 'Combat Sports' => 'Deportes de combate', 'Crossdressing' => 'Travestismo',
        'Delinquents' => 'Delincuentes', 'Detective' => 'Detectives', 'Educational' => 'Educativo',
        'Gag Humor' => 'Humor absurdo', 'Gore' => 'Gore', 'Harem' => 'Harem',
        'High Stakes Game' => 'Juegos de alto riesgo', 'Historical' => 'Histórico', 'Idols (Female)' => 'Ídolos femeninos',
        'Idols (Male)' => 'Ídolos masculinos', 'Isekai' => 'Isekai', 'Iyashikei' => 'Iyashikei',
        'Love Polygon' => 'Polígono amoroso', 'Love Status Quo' => 'Relación sin cambios', 'Magical Sex Shift' => 'Cambio mágico de sexo',
        'Mahou Shoujo' => 'Chicas mágicas', 'Martial Arts' => 'Artes marciales', 'Mecha' => 'Mechas',
        'Medical' => 'Médico', 'Military' => 'Militar', 'Music' => 'Música',
        'Mythology' => 'Mitología', 'Organized Crime' => 'Crimen organizado', 'Otaku Culture' => 'Cultura otaku',
        'Parody' => 'Parodia', 'Performing Arts' => 'Artes escénicas', 'Pets' => 'Mascotas',
        'Psychological' => 'Psicológico', 'Racing' => 'Carreras', 'Reincarnation' => 'Reencarnación',
        'Reverse Harem' => 'Harem inverso', 'Samurai' => 'Samuráis', 'School' => 'Escolar',
        'Showbiz' => 'Mundo del espectáculo', 'Space' => 'Espacio', 'Strategy Game' => 'Juegos de estrategia',
        'Super Power' => 'Superpoderes', 'Survival' => 'Supervivencia', 'Team Sports' => 'Deportes en equipo',
        'Time Travel' => 'Viajes en el tiempo', 'Urban Fantasy' => 'Fantasía urbana', 'Vampire' => 'Vampiros',
        'Video Game' => 'Videojuegos', 'Villainess' => 'Villana', 'Visual Arts' => 'Artes visuales', 'Workplace' => 'Ambiente laboral'
    ],
    'Demografias' => 
    [
        'Josei' => 'Josei', 'Kids' => 'Infantil', 'Seinen' => 'Seinen', 'Shoujo' => 'Shoujo', 'Shounen' => 'Shounen'
    ]
];

?>

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Play:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos/estilos.css">
    <title>Busqueda</title>
</head>
<body>
    <div class="search-container">
        <div class="search-navigation d-flex flex-wrap justify-content-center mb-3">
            <span class="nav-separator">#</span>
            <?php 
            foreach(range('A', 'Z') as $letra) {
                echo '<a href="busqueda.php?query='.$letra.'" class="nav-letter">'.$letra.'</a>';
            }
            ?>
        </div>

        <form action="busqueda.php" method="GET" class="main-search-form pb-4">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="Buscar Anime..." autocomplete="off">
                <button type="submit" class="btn-search">
                    <i class="fas fa-search"></i> 
                </button>
            </div>
        </form>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 justify-content-start">
            <?php 
            if ($resultados && $resultados->num_rows > 0): 
                while ($anime = $resultados->fetch_assoc()): 
                    $es_favorito = false;
                    if (isset($_SESSION['ID'])) {
                        $id_user = $_SESSION['ID'];
                        $id_ani = $anime['id'];
                        $check_fav = $conexion->query("SELECT id FROM favoritos WHERE id_usuario = $id_user AND id_anime = $id_ani");
                        if ($check_fav && $check_fav->num_rows > 0) {
                            $es_favorito = true;
                        }
                    }
                ?>
                    <div class="col">
                        <div class="card card-anime-dark bg-dark h-100 shadow border-0 card-anime">
                            <div class="img-wrapper position-relative">
                                <div class="favorito-btn <?php echo $es_favorito ? 'active' : ''; ?>" data-id="<?php echo $anime['id']; ?>">
                                    <i class="<?php echo $es_favorito ? 'fas' : 'far'; ?> fa-heart"></i>
                                </div>
                                <img src="<?php echo $anime['imagen_url']; ?>" class="card-img-top" alt="...">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-white"><?php echo htmlspecialchars($anime['titulo']); ?></h5>
                                <div class="mt-auto">
                                    <a href="detalle.php?id=<?php echo $anime['id']; ?>" class="btn btn-primary text-white w-100">Ver detalles</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>

            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-white">No hay resultados para mostrar.</p>
                </div>
            <?php endif; ?> 
        </div> 
        <div class="col-12 mt-5">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary pb-2">
                <h3 class="text-white m-0" style="font-family: 'Play', sans-serif; font-size: 1.5rem;">Temporadas Anime</h3>
                <button id="verMasTemporadas" class="btn-view-more">Ver más</button>
            </div>

            <div class="season-container">
                <div class="season-grid">
                    <?php
                    $traducciones = [
                        'summer' => 'Verano',
                        'spring' => 'Primavera',
                        'winter' => 'Invierno',
                        'fall'   => 'Otoño'
                    ];

                    $sql_seasons = "SELECT DISTINCT temporada_nombre, temporada_ano 
                                    FROM animes 
                                    ORDER BY temporada_ano DESC, 
                                    FIELD(temporada_nombre, 'Summer', 'Spring', 'Winter', 'Fall')";
                    $res_seasons = $conexion->query($sql_seasons);

                    $count = 0;
                    while($row = $res_seasons->fetch_assoc()):
                        $count++;
                        $extraClass = ($count > 24) ? 'extraSeason d-none' : '';
                        
                        $temp_ingles = $row['temporada_nombre'];
                        $year_nom = $row['temporada_ano'];

                        $temp_espanol = isset($traducciones[$temp_ingles]) ? $traducciones[$temp_ingles] : $temp_ingles;
                    ?>
                        <a class="season-link <?php echo $extraClass; ?>" href="busqueda.php?temporada=<?php echo $temp_ingles; ?>&year=<?php echo $year_nom; ?>">
                            <i class="fas fa-chevron-right"></i>
                            <?php echo $temp_espanol . " " . $year_nom; ?>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        <div class="col-12 mt-5">
            <?php foreach ($categorias_generos as $titulo_cat => $generos): ?>
                <div class="mb-5">
                    <div class="border-bottom border-secondary mb-3 pb-2">
                        <h3 class="text-white m-0" style="font-family: 'Play', sans-serif; font-size: 1.2rem; color: #ccc;">
                            <?php echo $titulo_cat; ?>
                        </h3>
                    </div>

                    <div class="season-container">
                        <div class="season-grid">
                            <?php 
                            foreach ($generos as $ingles => $espanol): 
                            ?>
                                <a class="season-link" href="busqueda.php?genero=<?php echo urlencode($ingles); ?>">
                                    <i class="fas fa-chevron-right"></i>
                                    <?php echo $espanol; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div> 
    <?php include('footer.php'); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/pagina.js"></script>
</body>
</html>