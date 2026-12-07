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
    }
}
?>

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Play:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="estilos/estilos.css">
    <title>contacto</title>
</head>
<body>
     <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-10 bg-dark text-white rounded shadow-lg p-0 overflow-hidden" style="border: 1px solid #333;">
                <div class="row g-0">
                    <div class="col-lg-4 bg-primary p-5 d-flex flex-column justify-content-center">
                        <h2 class="fw-bold mb-4">¡Contáctanos!</h2>
                        <p class="mb-4">¿Tienes alguna duda sobre TotaList o quieres sugerir un anime? Estamos aquí para escucharte.</p>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-envelope me-3"></i>
                            <span>soporte@totalist.com</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fab fa-discord me-3"></i>
                            <span>Comunidad Discord</span>
                        </div>
                    </div>

                    <div class="col-lg-8 p-5">
                        <form id="form-contacto">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control bg-secondary text-white border-0" value="<?php echo $_SESSION['Usuario']; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Correo Electrónico</label>
                                    <input type="email" name="email" class="form-control bg-secondary text-white border-0" value="<?php echo $_SESSION['Correo'] ?? ''; ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Asunto</label>
                                <select name="asunto" class="form-select bg-secondary text-white border-0">
                                    <option value="Soporte">Soporte Técnico</option>
                                    <option value="Sugerencia">Sugerencia de Anime</option>
                                    <option value="Error">Reportar un Error</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mensaje</label>
                                <textarea name="mensaje" class="form-control bg-secondary text-white border-0" rows="5" placeholder="Escribe tu mensaje aquí..." required></textarea>
                            </div>
                            <button type="submit" id="btn-enviar-contacto" class="btn btn-primary w-100 fw-bold py-2 text-white">
                                Enviar Mensaje <i class="fas fa-paper-plane ms-2 text-white"></i>
                            </button>
                        </form>
                        <div id="contacto-response" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/pagina.js"></script>
</body>
</html>