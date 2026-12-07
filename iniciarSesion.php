<?php
    session_start();
    include('conexion.php');

if (isset($_POST['Usuario']) && isset($_POST['Clave'])) {
    function validate($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $Usuario = validate($_POST['Usuario']);
    $Clave = validate($_POST['Clave']);

    if (empty($Usuario)){
        header("Location: login.php?error=El Usuario Es Requerido");
        exit();
        }elseif(empty($Clave)){
        header("Location: login.php?error=La Contraseña Es Requerida"); 
        exit();
        }else{

        $Sql = "SELECT * FROM usuarios WHERE Usuario = '$Usuario' AND Clave = '$Clave'";
        $result = mysqli_query($conexion, $Sql);

        if (mysqli_num_rows($result) === 1){
            $row = mysqli_fetch_assoc($result);
            if ($row['Usuario'] === $Usuario && $row['Clave'] === $Clave){
                $_SESSION['Usuario'] = $row['Usuario'];
                $_SESSION['ID']      = $row['id'];
                $_SESSION['Correo'] = $row['Correo'];
                $_SESSION['Foto']    = $row['foto_perfil'];
                if (isset($_POST['recordar'])) {

                    $token = bin2hex(random_bytes(32));
                    $expiry = date("Y-m-d H:i:s", time() + (86400 * 30)); 

                    $stmt = $conexion->prepare("UPDATE usuarios SET Recordar = ?, Vencimiento = ? WHERE id = ?");
                    $stmt->bind_param("ssi", $token, $expiry, $row['id']);
                    $stmt->execute();

                    setcookie(
                        "remember_token",
                        $token,
                        time() + (86400 * 30),
                        "/",
                        "",
                        false, 
                        true  
                    );
                }
                header("Location: inicio.php");
                exit();
            }else {
                header("Location: login.php?error=El usuario o la contraseña son incorrectos");
                exit();
            }
                
        }else {
                header("Location: login.php?error=El usuario o la contraseña son incorrectos");
                exit();
            }
    }
    
}else {
        header("Location: login.php");
        exit();
}