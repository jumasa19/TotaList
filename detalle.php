<?php
session_start();
include('conexion.php');

if(isset($_GET['id'])) {
    $id_anime = intval($_GET['id']);

    $stmt = $conexion->prepare("SELECT * FROM animes WHERE id= ?");
    $stmt->bind_param("i", $id_anime);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $anime = $resultado->fetch_assoc();

        $es_favorito = false;
        if(isset($_SESSION['ID'])) {
            $id_user = $_SESSION['ID'];
            $check_fav = $conexion->query("SELECT id FROM favoritos WHERE id_usuario = $id_user AND id_anime = $id_anime");
            $check = $conexion->query("SELECT estado FROM listas_usuarios WHERE id_usuario = $id_user AND id_anime = $id_anime");
            $en_lista = ($check->num_rows > 0) ? $check->fetch_assoc() : null;
            if($check_fav && $check_fav->num_rows > 0) {
                $es_favorito = true;
            }
        }

        $stmt_gen = $conexion->prepare("SELECT g.nombre FROM generos g JOIN anime_generos ag on g.id = ag.genero_id WHERE ag.anime_id = ?");
        $stmt_gen->bind_param("i", $id_anime);
        $stmt_gen->execute();
        $res_gen = $stmt_gen->get_result();
        $generos = [];
        while($row = $res_gen->fetch_assoc()) { $generos[] = $row['nombre']; }

        $stmt_est = $conexion->prepare("SELECT e.nombre FROM estudios e JOIN anime_estudios ae ON e.id = ae.estudio_id WHERE ae.anime_id = ?");
        $stmt_est->bind_param("i", $id_anime);
        $stmt_est->execute();
        $res_est = $stmt_est->get_result();
        $estudios = [];
        while($row = $res_est->fetch_assoc()) { $estudios[] = $row['nombre']; }
    } else {
        die("El anime no se encuentra en la base de datos.");
    }
} else {
    header("Location: inicio.php");
    exit();
}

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


function traducirTemporada($temporada) {
    $estaciones = [
        'winter' => 'Invierno',
        'spring' => 'Primavera',
        'summer' => 'Verano',
        'fall'   => 'Otoño'
    ];
    return $estaciones[$temporada] ?? $temporada;
}

function traducirTipo($tipo) {
    $tipos = [
        'TV' => 'Serie de TV',
        'Movie' => 'Película',
        'OVA' => 'OVA',
        'ONA' => 'ONA',
        'Special' => 'Especial',
        'Music' => 'Video Musical'
    ];
    return $tipos[$tipo] ?? $tipo;
}

function traducirGenero($genero) {
   $mapeo = [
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

    'Ecchi' => 'Ecchi',
    'Erotica' => 'Erótica',
    'Hentai' => 'Hentai',

    'Adult Cast' => 'Reparto adulto',
    'Anthropomorphic' => 'Antropomórfico',
    'CGDCT' => 'Chicas lindas haciendo cosas lindas',
    'Childcare' => 'Cuidado infantil',
    'Combat Sports' => 'Deportes de combate',
    'Crossdressing' => 'Travestismo',
    'Delinquents' => 'Delincuentes',
    'Detective' => 'Detectives',
    'Educational' => 'Educativo',
    'Gag Humor' => 'Humor absurdo',
    'Gore' => 'Gore',
    'Harem' => 'Harem',
    'High Stakes Game' => 'Juegos de alto riesgo',
    'Historical' => 'Histórico',
    'Idols (Female)' => 'Ídolos femeninos',
    'Idols (Male)' => 'Ídolos masculinos',
    'Isekai' => 'Isekai',
    'Iyashikei' => 'Iyashikei',
    'Love Polygon' => 'Polígono amoroso',
    'Love Status Quo' => 'Relación sin cambios',
    'Magical Sex Shift' => 'Cambio mágico de sexo',
    'Mahou Shoujo' => 'Chicas mágicas',
    'Martial Arts' => 'Artes marciales',
    'Mecha' => 'Mechas',
    'Medical' => 'Médico',
    'Military' => 'Militar',
    'Music' => 'Música',
    'Mythology' => 'Mitología',
    'Organized Crime' => 'Crimen organizado',
    'Otaku Culture' => 'Cultura otaku',
    'Parody' => 'Parodia',
    'Performing Arts' => 'Artes escénicas',
    'Pets' => 'Mascotas',
    'Psychological' => 'Psicológico',
    'Racing' => 'Carreras',
    'Reincarnation' => 'Reencarnación',
    'Reverse Harem' => 'Harem inverso',
    'Samurai' => 'Samuráis',
    'School' => 'Escolar',
    'Showbiz' => 'Mundo del espectáculo',
    'Space' => 'Espacio',
    'Strategy Game' => 'Juegos de estrategia',
    'Super Power' => 'Superpoderes',
    'Survival' => 'Supervivencia',
    'Team Sports' => 'Deportes en equipo',
    'Time Travel' => 'Viajes en el tiempo',
    'Urban Fantasy' => 'Fantasía urbana',
    'Vampire' => 'Vampiros',
    'Video Game' => 'Videojuegos',
    'Villainess' => 'Villana',
    'Visual Arts' => 'Artes visuales',
    'Workplace' => 'Ambiente laboral',

    'Josei' => 'Josei',
    'Kids' => 'Infantil',
    'Seinen' => 'Seinen',
    'Shoujo' => 'Shoujo',
    'Shounen' => 'Shounen'
];
    return $mapeo[$genero] ?? $genero;
}
?>

<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos/estilos.css">
    <title>Detalle</title>
</head>
<body class="detalles">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4 text-center">
                <img src="<?php echo $anime['imagen_url']; ?>" class="img-fluid rounded shadow-lg" alt="<?php echo $anime['titulo']; ?>">

                <div class="mt-3">
                    <span class="badge badge-score mb-3"><i class="fa-solid fa-star text-warning"></i><?php echo $anime['score']; ?></span>

                    <?php if (isset($_SESSION['ID'])):  ?>
                        <button id="btn-favorito" class="btn w-100 btn-fav text-white <?php echo $es_favorito ? 'active' : ''; ?>" data-id="<?php echo $anime['id']; ?>">   
                            <i class="<?php echo $es_favorito ? 'fas' : 'far'; ?> fa-heart me-2"></i>
                            <span id="texto-fav">
                                <?php echo $es_favorito ? 'En tus favoritos' : 'Añadir a favoritos'; ?>
                            </span>
                        </button>
                    <?php endif; ?>
                    <?php if ($en_lista): ?>
                        <button type="button" class="btn btn-info w-100 mt-2 text-white" data-bs-toggle="modal" data-bs-target="#modalLista">
                            <i class="fa-solid fa-check text-white"></i> En tu lista: <?= $en_lista['estado'] ?> (Editar)
                        </button>
                     <?php else: ?>
                        <button type="button" class="btn btn-success w-100 mt-2 text-white" data-bs-toggle="modal" data-bs-target="#modalLista">
                            <i class="fa-solid fa-plus text-white"></i> Añadir a la lista
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-8">
                <h1 class="display-4 fw-bold"><?php echo $anime['titulo']; ?></h1>
                <h4 class="text-secondary italic"><?php echo $anime['titulo_ingles']; ?></h4>

                <div class="mt-4">
                    <p><strong>Tipo:</strong> <?php echo traducirTipo($anime['tipo']); ?></p>
                    <p><strong>Episodios:</strong> <?php echo $anime['episodios']; ?></p>
                    <p><strong>Estado:</strong> <?php echo $anime['estado']; ?></p>
                    <p><strong>Temporada:</strong> <?php echo traducirTemporada($anime['temporada_nombre']) . " " . $anime['temporada_ano']; ?></p>
                    <p><strong>Estudio(s):</strong> <?php echo !empty($estudios) ? implode(", ", $estudios) : 'No disponible'; ?></p>
                    <p><strong>Géneros:</strong> 
                        <?php 
                        if (!empty($generos)) {
                            foreach ($generos as $gen) {
                                $nombreTraducido = traducirGenero($gen); 
                                echo '<span class="badge rounded-pill bg-primary me-1">' . $nombreTraducido . '</span>';
                            }
                        } else { echo '<span class="text-white">No disponible</span>'; }
                        ?>
                    </p>

                    <hr class="border-secondary">

                    <h3>Sinopsis</h3>
                    <p class="sinopsis"><?php echo nl2br($anime['sinopsis']); ?></p>

                    <div class="botones_detalles d-flex row">
                        <a href="busqueda.php" class="btn btn-outline-light mt-4">
                            <i class="fa-solid fa-arrow-left"></i> Búsqueda
                        </a>

                        <a href="inicio.php" class="btn btn-outline-light mt-4">
                            <i class="fa-solid fa-arrow-left"></i> Inicio
                        </a>

                        <a href="recomendados.php" class="btn btn-outline-light mt-4">
                            <i class="fa-solid fa-arrow-left"></i> Recomendados
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalLista" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title">Mi Lista: <?php echo $anime['titulo']; ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="guardar_en_lista.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_anime" value="<?php echo $id_anime; ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Estado</label>
                                <select name="estado" id="selectEstado" class="form-select bg-secondary text-white border-0" data-total="<?php echo $anime['episodios']; ?>">
                                    <option value="Plan para ver">Plan para ver</option>
                                    <option value="Viendo">Viendo</option>
                                    <option value="Visto">Completado</option>
                                    <option value="Pausado">En pausa</option>
                                    <option value="Abandonado">Abandonado</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tu nota (1-10)</label>
                                <select name="puntuacion" class="form-select bg-secondary text-white border-0">
                                    <option value="0">Sin nota</option>
                                    <?php for($i=10; $i>=1; $i--) echo "<option value='$i'>$i</option>"; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Episodios vistos</label>
                            <div class="input-group">
                                <input type="number" name="progreso" id="inputProgreso" 
                                    class="form-control bg-secondary text-white border-0" 
                                    value="0" min="0" 
                                    max="<?php echo $anime['episodios']; ?>">
                                <span class="input-group-text bg-dark text-secondary border-0">
                                    / <?php echo $anime['episodios']; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="submit" class="btn btn-primary w-100 text-white">Guardar en mi lista</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php include('footer.php'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/pagina.js"></script>
</body>
</html>

