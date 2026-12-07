<?php
session_start();
include('conexion.php');

if (!isset($_SESSION['ID'])) {
    echo "login_required";
    exit();
}

ob_clean(); 
$id_usuario = $_SESSION['ID'];

if (!isset($_POST['id_anime']) || empty($_POST['id_anime'])) {
    echo "error_no_id"; 
    exit();
}

$id_anime = intval($_POST['id_anime']);

$check = $conexion->prepare("SELECT id FROM favoritos WHERE id_usuario = ? AND id_anime = ?");
$check->bind_param("ii", $id_usuario, $id_anime);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    $del = $conexion->prepare("DELETE FROM favoritos WHERE id_usuario = ? AND id_anime = ?");
    $del->bind_param("ii", $id_usuario, $id_anime);
    $del->execute();
    echo "eliminado";
} else {
    $ins = $conexion->prepare("INSERT INTO favoritos (id_usuario, id_anime) VALUES (?, ?)");
    $ins->bind_param("ii", $id_usuario, $id_anime);
    $ins->execute();
    echo "agregado";
}
?>