<?php
// empieza la sesión y conecta a la base de datos
session_start();
include('conexion.php');
// Verifica si el usuario está logueado y si no lo está, redirige al login
if (!isset($_SESSION['Usuario'])) {
    header("Location: login.php");
    exit();
}
// Verifica si el usuario aún existe en la base de datos
$user_check = $_SESSION['Usuario'];
$check_user = $conexion->query("SELECT id FROM usuarios WHERE Usuario = '$user_check'");
// Si el usuario no existe, destruye la sesión y redirige al login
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
// Calcula la temporada actual basada en el mes y año para mostrar los animes en emisión
$mes = date("n");
$year = date("Y");

if ($mes >= 1 && $mes <= 3) {
    $temporada_auto = "Winter";
} elseif ($mes >= 4 && $mes <= 6) {
    $temporada_auto = "Spring";
} elseif ($mes >= 7 && $mes <= 9) {
    $temporada_auto = "Summer";
} else {
    $temporada_auto = "Fall";
}
// Consulta para obtener los animes en emisión de la temporada actual y limita los resultados a 24
$stmt = $conexion->prepare("SELECT id, titulo, imagen_url FROM animes WHERE temporada_nombre = ? AND temporada_ano = ? LIMIT 24");
$stmt->bind_param("si", $temporada_auto, $year);
$stmt->execute();
$resEmision = $stmt->get_result();
// Almacena los resultados en un array 
$animesEmision = [];
if ($resEmision && $resEmision->num_rows > 0) {
    while($row = $resEmision->fetch_assoc()) {
        $animesEmision[] = $row;
    }
}
// Divide los animes en emisión en grupos de 4 para el carrusel
$chunksEmision = array_chunk($animesEmision, 4);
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
    <title>Inicio</title>
</head>
<body>
    <div class="cuerpo">
        <div class="container">
            <div class="titulo mt-5">
                <h3>Animes en emision</h3>
                <!-- // Carrusel de animes en emisión -->
                <div id="carruselEmisionBootstrap" class="carousel slide" data-bs-ride="false" data-bs-interval="false">
                    <div class="carousel-inner">
                        <?php if (!empty($chunksEmision)): ?>
                            <?php foreach ($chunksEmision as $index => $grupo): ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <div class="d-flex justify-content-center gap-3">
                                        <?php foreach($grupo as $anime): ?>
                                            <div class="tarjeta card">
                                                <a href="detalle.php?id=<?php echo $anime['id']; ?>" class="card-link">
                                                    <img src="<?php echo $anime['imagen_url']; ?>" class="card-img-top rounded" alt="<?php echo htmlspecialchars($anime['titulo'], ENT_QUOTES, 'UTF-8'); ?>" onerror="this.remove(); this.parentElement.classList.add('sin-imagen');">
                                                    <p class="card-text"><?php echo $anime['titulo']; ?></p>
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button class="carousel-control-prev prev" type="button" data-bs-target="#carruselEmisionBootstrap" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next next" type="button" data-bs-target="#carruselEmisionBootstrap" data-bs-slide="next">
                        <span class="carousel-control-next-icon next-icon" aria-hidden="true"></span>
                    </button>
                </div>
            </div>

            <div class="titulo mt-5">
                <h3>Los tráilers de anime más populares</h3>
                <!-- // Carrusel de trailers de anime -->
                <div id="carruselTrailers" class="carousel slide" data-bs-ride="false" data-bs-interval="false">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="d-flex justify-content-center gap-3 px-5">
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/KKzmOh4SuBc">
                                    <img src="imagenes/snk.jpg" class="card-img-top rounded" alt="Shingeki">
                                    </a>
                                    <a href="detalle.php?id=16498"><p class="text-center mt-2">Shingeki no Kyojin</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/NlJZ-YgAt-c">
                                    <img src="imagenes/dn.jpg" class="card-img-top rounded" alt="Death Note">
                                    </a>
                                    <a href="detalle.php?id=1535"><p class="text-center mt-2">Death Note</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/--IcmZkvL0Q">
                                    <img src="imagenes/fma.jpg" class="card-img-top rounded" alt="FMA">
                                    </a>
                                    <a href="detalle.php?id=5114"><p class="text-center mt-2">Fullmetal Alchemist: Brotherhood</p></a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex justify-content-center gap-3 px-5">
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/j6coxXGu6mM">
                                    <img src="imagenes/kimetsu.jpg" class="card-img-top rounded" alt="Kimetsu">
                                    </a>
                                    <a href="detalle.php?id=38000"><p class="text-center mt-2">Kimetsu no Yaiba</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/gUXg7QYn_lg">
                                    <img src="imagenes/kaisen.jpg" class="card-img-top rounded" alt="Jujutsu">
                                    </a>
                                    <a href="detalle.php?id=40748"><p class="text-center mt-2">Jujutsu Kaisen</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/OdQrlp3uYQM">
                                    <img src="imagenes/solo_leveling.jpg" class="card-img-top rounded" alt="Solo Leveling">
                                    </a>
                                    <a href="detalle.php?id=58567"><p class="text-center mt-2">Solo Leveling</p></a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex justify-content-center gap-3 px-5">
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/6ohYYtxfDCg">
                                    <img src="imagenes/sao.jpg" class="card-img-top rounded" alt="Sword Art Online">
                                    </a>
                                    <a href="detalle.php?id=11757"><p class="text-center mt-2">Sword Art Online</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/-tviZNY6CSw">
                                    <img src="imagenes/one_piece.jpg" class="card-img-top rounded" alt="One Piece">
                                    </a>
                                    <a href="detalle.php?id=21"><p class="text-center mt-2">One Piece</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/27OZc-ku6is">
                                    <img src="imagenes/sg.jpg" class="card-img-top rounded" alt="Steins Gate">
                                    </a>
                                    <a href="detalle.php?id=9253"><p class="text-center mt-2">Steins Gate</p></a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex justify-content-center gap-3 px-5">
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/RBBrZ3d2sJE">
                                    <img src="imagenes/yn.jpg" class="card-img-top rounded" alt="Kimi no Na wa">
                                    </a>
                                    <a href="detalle.php?id=32281"><p class="text-center mt-2">Kimi no Na wa</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/e8IthrzLP94">
                                    <img src="imagenes/snk2.jpg" class="card-img-top rounded" alt="Shingeki no Kyojin Season 2">
                                    </a>
                                    <a href="detalle.php?id=25777"><p class="text-center mt-2">Shingeki no Kyojin Season 2</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/6Bdb1V0Io_g">
                                    <img src="imagenes/opm.jpg" class="card-img-top rounded" alt="One Punch Man">
                                    </a>
                                    <a href="detalle.php?id=30276"><p class="text-center mt-2">One Punch Man</p></a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex justify-content-center gap-3 px-5">
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/o0L1YC9YgxM">
                                    <img src="imagenes/bnh.jpg" class="card-img-top rounded" alt="Boku no Hero Academia">
                                    </a>
                                    <a href="detalle.php?id=31964"><p class="text-center mt-2">Boku no Hero Academia</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/yBTW-O_BiB0">
                                    <img src="imagenes/hxh.jpg" class="card-img-top rounded" alt="Hunter x Hunter (2011">
                                    </a>
                                    <a href="detalle.php?id=11061"><p class="text-center mt-2">Hunter x Hunter (2011)</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/vGuQeQsoRgU">
                                    <img src="imagenes/tg.jpg" class="card-img-top rounded" alt="Tokyo Ghoul">
                                    </a>
                                    <a href="detalle.php?id=22319"><p class="text-center mt-2">Tokyo Ghoul</p></a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex justify-content-center gap-3 px-5">
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/1dy2zPPrKD0">
                                    <img src="imagenes/ns.jpg" class="card-img-top rounded" alt="Naruto: Shippuuden">
                                    </a>
                                    <a href="detalle.php?id=1735"><p class="text-center mt-2">Naruto: Shippuuden</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/0rBiwqTqHEU">
                                    <img src="imagenes/bnh2.jpg" class="card-img-top rounded" alt="Boku no Hero Academia 2nd Season">
                                    </a>
                                    <a href="detalle.php?id=33486"><p class="text-center mt-2">Boku no Hero Academia 2nd Season</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/jxC541WgvnE">
                                    <img src="imagenes/snk3.jpg" class="card-img-top rounded" alt="Shingeki no Kyojin Season 3">
                                    </a>
                                    <a href="detalle.php?id=35760"><p class="text-center mt-2">Shingeki no Kyojin Season 3</p></a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex justify-content-center gap-3 px-5">
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/NbElewFH464">
                                    <img src="imagenes/knk.jpg" class="card-img-top rounded" alt="Koe no Katachi">
                                    </a>
                                    <a href="detalle.php?id=28851"><p class="text-center mt-2">Koe no Katachi</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/s9PZFZgAqeM">
                                    <img src="imagenes/snk3.2.jpg" class="card-img-top rounded" alt="Shingeki no Kyojin Season 3 Part 2">
                                    </a>
                                    <a href="detalle.php?id=38524"><p class="text-center mt-2">Shingeki no Kyojin Season 3 Part 2</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/TqMCYf1FibU">
                                    <img src="imagenes/ngnl.jpg" class="card-img-top rounded" alt="No Game No Life">
                                    </a>
                                    <a href="detalle.php?id=19815"><p class="text-center mt-2">No Game No Life</p></a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex justify-content-center gap-3 px-5">
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/Sk39zsayK_0">
                                    <img src="imagenes/swknu.jpg" class="card-img-top rounded" alt="Shigatsu wa Kimi no Uso">
                                    </a>
                                    <a href="detalle.php?id=23273"><p class="text-center mt-2">Shigatsu wa Kimi no Uso</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/_gWE61ujBQw">
                                    <img src="imagenes/bnh3.jpg" class="card-img-top rounded" alt="Boku no Hero Academia 3rd Season">
                                    </a>
                                    <a href="detalle.php?id=36456"><p class="text-center mt-2">Boku no Hero Academia 3rd Season</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/ya570uUgQNc">
                                    <img src="imagenes/Toradora.jpg" class="card-img-top rounded" alt="Toradora!">
                                    </a>
                                    <a href="detalle.php?id=4224"><p class="text-center mt-2">Toradora!</p></a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex justify-content-center gap-3 px-5">
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/KjSZ7X-kvi0">
                                    <img src="imagenes/Noragami.jpg" class="card-img-top rounded" alt="Noragami">
                                    </a>
                                    <a href="detalle.php?id=20507"><p class="text-center mt-2">Noragami</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/F8g3TuKsQHs">
                                    <img src="imagenes/mp100.jpg" class="card-img-top rounded" alt="Mob Psycho 100">
                                    </a>
                                    <a href="detalle.php?id=32182"><p class="text-center mt-2">Mob Psycho 100</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/GF5tqAD2ucg">
                                    <img src="imagenes/bdgim.jpg" class="card-img-top rounded" alt="Boku dake ga Inai Machi">
                                    </a>
                                    <a href="detalle.php?id=31043"><p class="text-center mt-2">Boku dake ga Inai Machi</p></a>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="d-flex justify-content-center gap-3 px-5">
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/nUE0OyXWMuo">
                                    <img src="imagenes/snkfinal.jpg" class="card-img-top rounded" alt="Shingeki no Kyojin: The Final Season">
                                    </a>
                                    <a href="detalle.php?id=40028"><p class="text-center mt-2">Shingeki no Kyojin: The Final Season</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/HOB4GZ1S1Wo">
                                    <img src="imagenes/agk.jpg" class="card-img-top rounded" alt="Akame ga Kill!">
                                    </a>
                                    <a href="detalle.php?id=22199"><p class="text-center mt-2">Akame ga Kill!</p></a>
                                </div>
                                <div class="tarjeta2 card shadow-sm">
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#videoModal" data-video-url="https://www.youtube.com/embed/eu4Qy8fIvNk">
                                    <img src="imagenes/as.jpg" class="card-img-top rounded" alt="Ansatsu Kyoushitsu">
                                    </a>
                                    <a href="detalle.php?id=24833"><p class="text-center mt-2">Ansatsu Kyoushitsu</p></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev custom-arrow prev2" type="button" data-bs-target="#carruselTrailers" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next custom-arrow next2" type="button" data-bs-target="#carruselTrailers" data-bs-slide="next">
                        <span class="carousel-control-next-icon next-icon" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- // Modal para mostrar los videos de los trailers -->
    <div class="modal fade" id="videoModal" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content bg-transparent border-0">
                    <button type="button" class="btn-cerrar-custom" data-bs-dismiss="modal"><i class="fa-solid fa-circle-xmark"></i></button>
                    <div class="modal-body p-0">
                        <div class="ratio ratio-16x9">
                            <iframe id="videoIframe" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <div id="cookie-banner" class="cookie-banner" style="display: none;">
        <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between py-3">
            <div class="cookie-text mb-3 mb-md-0">
                <i class="fa-solid fa-cookie-bite text-warning me-2"></i>
                Utilizamos cookies para mejorar tu experiencia en <strong>TotaList</strong>. 
                Al continuar, aceptas nuestra política de cookies.
            </div>
            <div class="cookie-buttons">
                <button id="btn-rechazar-cookies" class="btn btn-sm btn-outline-light me-2 text-white">Rechazar</button>
                <button id="btn-aceptar-cookies" class="btn btn-sm btn-primary px-4 text-white">Aceptar</button>
            </div>
        </div>
    </div>

    <?php include('footer.php'); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/pagina.js"></script>
</body>
</html>