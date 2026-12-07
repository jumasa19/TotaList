<?php
session_start();
include('conexion.php');

$client_id = "954153900416-sjr6h0rml3uqf76mte9ko0clvfsmdg5b.apps.googleusercontent.com";
$client_secret = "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";
$redirect_uri = "http://localhost/PHP/totaList/google-callback.php";

if (!isset($_GET['code'])) {
    header("Location: login.php?error=No_se_recibio_codigo");
    exit();
}

$code = $_GET['code'];

$token_url = "https://oauth2.googleapis.com/token";

$post_fields = [
    'code' => $code,
    'client_id' => $client_id,
    'client_secret' => $client_secret,
    'redirect_uri' => $redirect_uri,
    'grant_type' => 'authorization_code'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $token_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_fields));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$response_data = json_decode($response, true);
curl_close($ch);

if (!isset($response_data['access_token'])) {
    header("Location: login.php?error=Token_invalido");
    exit();
}

$access_token = $response_data['access_token'];

$user_info_url = "https://www.googleapis.com/oauth2/v2/userinfo";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $user_info_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $access_token
]);

$user_info_json = curl_exec($ch);
$user_data = json_decode($user_info_json, true);
curl_close($ch);

if (!isset($user_data['email'])) {
    header("Location: login.php?error=No_email");
    exit();
}

$email = $user_data['email'];
$nombre_google = $user_data['name'];

$stmt = $conexion->prepare("SELECT Id, Usuario, Correo FROM usuarios WHERE Correo = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $row = $result->fetch_assoc();

    $_SESSION['Id'] = $row['Id'];
    $_SESSION['Usuario'] = $row['Usuario'];
    $_SESSION['Correo'] = $row['Correo'];

} else {

    $baseUsuario = explode("@", $email)[0];
    $usuarioGenerado = preg_replace('/[^a-zA-Z0-9]/', '', $baseUsuario);

    $checkUser = $conexion->prepare("SELECT Id FROM usuarios WHERE Usuario = ?");
    $checkUser->bind_param("s", $usuarioGenerado);
    $checkUser->execute();
    $checkResult = $checkUser->get_result();

    if ($checkResult->num_rows > 0) {
        $usuarioGenerado .= rand(100, 999);
    }

    $claveRandom = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);

    $insert = $conexion->prepare("INSERT INTO usuarios (Correo, Usuario, Clave) VALUES (?, ?, ?)");
    $insert->bind_param("sss", $email, $usuarioGenerado, $claveRandom);
    $insert->execute();

    $_SESSION['Id'] = $insert->insert_id;
    $_SESSION['Usuario'] = $usuarioGenerado;
    $_SESSION['Correo'] = $email;
}

header("Location: inicio.php");
exit();