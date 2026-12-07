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
    <title>Login</title>
</head>
<body>
    <form action="IniciarSesion.php" class="login" method="POST">
        <h1>Iniciar Sesion</h1>
        <h2>Iniciar sesion con</h2>

        <div class="google d-flex justify-content-center">
            <button class="google-btn"><a href="google-login.php"><i class="fa-brands fa-google"></i>Google</a></button>
        </div>

        <div class="separador">
            <span></span>
            <p>O</p>
            <span></span>
        </div>

        <?php
            if(isset($_GET['error'])) {
            ?>
            <p class="error">
                <?php
                    echo($_GET['error'])
                ?>
            </p>
            <?php
            }
        ?>

        <i class="fa-solid fa-user"></i>
        <label for="">Usuario</label>
        <input type="text" name="Usuario" placeholder="Nombre de usuario">

        <div class="password">
            <i class="fa-solid fa-unlock"></i>
            <label for="">Contraseña</label>
        </div>
        <div class="input-password">
            <input type="password" name="Clave" id="clave" placeholder="Contraseña">
            <i class="fa-solid fa-eye mostrar" id="mostrarClave"></i>
        </div>

        <div class="boton-login mt-3">
            <button type="submit">Iniciar Sesion</button>
        </div>
        <div class="olvidar">
            <a href="usuario_olvidado.php">¿Olvidó su nombre de usuario?</a>
            |
            <a href="olvide_clave.php">¿Olvidó su contraseña?</a>
        </div>

        <div class="boton-registro">
            <a href="Registrarse.php">Registrarse</a>
        </div>
    </form>
<script src="js/mostrarPassword.js"></script>
</body>
</html>