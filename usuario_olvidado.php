<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Play:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="estilos/login.css">
    <title>Usuario olvidado</title>
</head>
<body>
    <form class="login" method="POST" action="recordar_usuario.php">
        <p class="texto-usuario">Por favor, introduzca su correo electrónico.</p>
        <label for="">Correo electronico</label>
        <input type="email" name="correo" placeholder="Introduce tu correo" required>
        <div class="boton-usuario">
            <button type="submit">Recuperar usuario</button>
        </div>
        <div class="olvidar">
            <a href="olvide_clave.php">¿Olvidó su contraseña?</a>
        </div>
    </form>
</body>
</html>