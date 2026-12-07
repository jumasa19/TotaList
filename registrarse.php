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
    <title>Registrarse</title>
</head>
<body>
    <form action="registro.php" class="login" method="POST">
        <h1>Registrarse</h1>
        <h2>Registrarse con</h2>

        <div class="google d-flex justify-content-center">
            <button class="google-btn"><a href="google-login.php"><i class="fa-brands fa-google"></i>Google</a></button>
        </div>

        <div class="separador">
            <span></span>
            <p>O</p>
            <span></span>
        </div>

        <?php
            if (isset($_GET['error'])) {
            ?>
            <p class="error">
                <?php
                echo $_GET['error']
                ?>
            </p>
            <?php
            }   
        ?>  

        <?php
            if (isset($_GET['success'])) {
            ?>
            <p class="success">
                <?php
                echo $_GET['success']
                ?>
            </p>
            <?php
            }   
        ?>  

         <i class="fa-solid fa-envelope"></i>
        <label for="">Correo electronico</label>
        <input type="text" name="Correo" placeholder="Correo electronico">

        <i class="fa-solid fa-user"></i>
        <label for="">Nombre de usuario</label>
        <input type="text" name="Usuario" placeholder="Nombre de usuario">

        <div class="password">
            <i class="fa-solid fa-unlock"></i>
            <label for="">Contraseña</label>
        </div>

        <div class="input-password">
            <input type="password" name="Clave" id="clave" placeholder="Contraseña">
            <i class="fa-solid fa-eye mostrar" id="mostrarClave"></i>
        </div>
        
        <div class="boton-crear-cuenta">
            <button type="submit">Crear cuenta</button>
        </div>

        <p class="cuenta">¿Ya tienes una cuenta?</p>
        <div class="boton-iniciar-sesion">
            <a href="login.php">Iniciar sesión</a>
        </div>
    </form>
<script src="js/mostrarPassword.js"></script>
</body>
</html>