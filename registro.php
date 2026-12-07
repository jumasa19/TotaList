<?php

    session_start();

    include_once('conexion.php');
    if (isset($_POST['Correo']) && isset($_POST['Usuario']) && isset($_POST['Clave'])) {
        function validar($data){
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        $Correo = validar($_POST['Correo']);
        $Usuario = validar($_POST['Usuario']);
        $Clave = validar($_POST['Clave']);

        $datosUsuario = 'Correo=' . $Correo . '&Usuario=' . $Usuario;

        if (empty($Correo)) {
            header('location: registrarse.php?error=Por favor, introduzca su correo electronico&$datosUsuario.');
            exit();
        }elseif (empty($Usuario)) {
            header('location: registrarse.php?error=Por favor, introduzca su nombre de usuario&$datosUsuario.');
            exit();
        }elseif (empty($Clave)){
            header('location: registrarse.php?error=Por favor, introduzca su contraseña&$datosUsuario.');
            exit();
        }else {

            $sql = "SELECT * FROM usuarios WHERE Correo = '$Correo' OR Usuario = '$Usuario'";
            $result = $conexion->query($sql);

            if (mysqli_num_rows($result) > 0){

                $row = mysqli_fetch_assoc($result);

                if ($row['Correo'] == $Correo){
                    header('location: registrarse.php?error=Ya tienes una cuenta asociada a esta dirección de correo electrónico.');
                    exit();
                }

                if ($row['Usuario'] == $Usuario){
                    header('location: registrarse.php?error=El nombre de usuario ya existe, elija otro.');
                    exit();
                } 
            } else {
                $sql2 = "INSERT INTO usuarios(Correo, Usuario, Clave) VALUES('$Correo', '$Usuario', '$Clave')";
                $query2 = $conexion->query($sql2);

                if ($query2) {
                    header('location: login.php?success=Usuario creado con exito');
                    exit();
                } else {
                    header('location: registrarse.php?success=Ocurrio un error');
                    exit();
                }
            }
        }
    } else {
        header('location: login.php');
        exit();
    }