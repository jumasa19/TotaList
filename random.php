<?php
session_start();
include('conexion.php');

$query_random = "SELECT id FROM animes ORDER BY RAND() LIMIT 1";
$resultado = mysqli_query($conexion, $query_random);

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $anime = mysqli_fetch_assoc($resultado);
    $id_aleatorio = $anime['id'];

    header("Location: detalle.php?id=" . $id_aleatorio);
    exit(); 
} else {
    header("Location: inicio.php?error=no_animes");
    exit();
}
?>