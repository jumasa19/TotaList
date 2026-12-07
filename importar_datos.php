<?php
set_time_limit(600); 
include('conexion.php'); 

$options = array(
    'http' => array(
        'user_agent' => 'Mozilla/5.0',
        'timeout' => 60 
    )
);
$context = stream_context_create($options);

$year = 2026;
$season = 'fall';

echo "<h2>Iniciando importación para: $season $year</h2>";

function traducirTexto($texto, $conexion) {
    if (empty($texto)) return "Sin sinopsis disponible.";
    global $context; 
    $url = "https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=es&dt=t&q=" . urlencode($texto);
    $res = @file_get_contents($url, false, $context);
    if ($res === FALSE) return $conexion->real_escape_string($texto);
    $datos = json_decode($res, true);
    $textoTraducido = "";
    if (isset($datos[0])) {
        foreach ($datos[0] as $parte) {
            $textoTraducido .= $parte[0];
        }
    }
    return $conexion->real_escape_string($textoTraducido);
}

function traducirEstado($estado) {
    $mapeo = [
        'Finished Airing' => 'Finalizado',
        'Currently Airing' => 'En emisión',
        'Not yet aired' => 'Próximamente',
        'On Hiatus' => 'En pausa'
    ];
    return $mapeo[$estado] ?? $estado;
}

$url = "https://api.jikan.moe/v4/seasons/$year/$season";
$response = false;
$intentos = 0;
$max_intentos = 3;

while ($response === FALSE && $intentos < $max_intentos) {
    $intentos++;
    $response = @file_get_contents($url, false, $context);
    if ($response === FALSE) {
        echo "⚠️ Intento $intentos fallido. Reintentando...<br>";
        sleep(5); 
    }
}

if ($response === FALSE) {
    die("<h2 style='color:red;'>❌ Error: El servidor de Jikan no responde.</h2>");
}

$data = json_decode($response, true);

if (isset($data['data'])) {
    foreach ($data['data'] as $anime) {
        $id = $anime['mal_id'];
        $titulo = $conexion->real_escape_string($anime['title']);
        $titulo_en = $conexion->real_escape_string($anime['title_english'] ?? '');
        $tipo = $anime['type'];
        $episodios = $anime['episodes'] ?? 0;
        $estado = traducirEstado($anime['status']);
        $imagen = $anime['images']['jpg']['large_image_url'];
        $score = $anime['score'] ?? 0;
        
        $raw_synopsis = $anime['synopsis'] ?? ''; 
        $sinopsis_es = traducirTexto($raw_synopsis, $conexion);

        $sql = "INSERT INTO animes (id, titulo, titulo_ingles, tipo, episodios, estado, imagen_url, score, temporada_ano, temporada_nombre, sinopsis) 
                VALUES ($id, '$titulo', '$titulo_en', '$tipo', $episodios, '$estado', '$imagen', $score, $year, '$season', '$sinopsis_es')
                ON DUPLICATE KEY UPDATE 
                    score = $score, 
                    estado = '$estado', 
                    sinopsis = '$sinopsis_es'";

        $conexion->query($sql);
        echo "✅ Procesando: $titulo... ";

        $generos_combinados = array_merge(
            $anime['genres'] ?? [],
            $anime['themes'] ?? [],
            $anime['demographics'] ?? []
        );
        $todos_los_generos = array_merge($anime['genres'] ?? [], $anime['themes'] ?? [], $anime['demographics'] ?? []);

        if (!empty($generos_combinados)) {
            foreach ($generos_combinados as $gen) {

                $nombre_gen = $conexion->real_escape_string($gen['name']);

                $conexion->query("INSERT IGNORE INTO generos (nombre) VALUES ('$nombre_gen')");

                $res = $conexion->query("SELECT id FROM generos WHERE nombre='$nombre_gen' LIMIT 1");

                if ($res && $res->num_rows > 0) {
                    $row = $res->fetch_assoc();
                    $genero_id = $row['id'];

                    $conexion->query("INSERT IGNORE INTO anime_generos (anime_id, genero_id) VALUES ($id, $genero_id)");
                }
            }
        }

        if (!empty($anime['studios'])) {
            foreach ($anime['studios'] as $est) {

                $nombre_est = $conexion->real_escape_string($est['name']);

                $conexion->query("INSERT IGNORE INTO estudios (nombre) VALUES ('$nombre_est')");

                $res = $conexion->query("SELECT id FROM estudios WHERE nombre='$nombre_est' LIMIT 1");

                if ($res && $res->num_rows > 0) {
                    $row = $res->fetch_assoc();
                    $estudio_id = $row['id'];

                    $conexion->query("INSERT IGNORE INTO anime_estudios (anime_id, estudio_id) VALUES ($id, $estudio_id)");
                }
            }
        }

        echo "⭐ Géneros y Estudios vinculados.<br>";

        sleep(1);
    }
}

echo "<h2>¡Proceso finalizado con éxito!</h2>";
?>