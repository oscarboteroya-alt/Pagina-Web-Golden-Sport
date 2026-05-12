<?php
session_start();
include("conexion.php");

/* =========================
   VALIDAR FORMULARIO
========================= */

if(isset($_POST['ingresar'])){

    $correo = mysqli_real_escape_string(
        $conexion,
        $_POST['correo']
    );

    $password = mysqli_real_escape_string(
        $conexion,
        $_POST['password']
    );

    /* =========================
       CONSULTAR USUARIO
    ========================= */

    $sql = "

    SELECT *

    FROM empleado

    WHERE correo='$correo'
    AND password='$password'

    ";

    $resultado = mysqli_query(
        $conexion,
        $sql
    );

    /* =========================
       VALIDAR LOGIN
    ========================= */

    if(mysqli_num_rows($resultado) > 0){

        $usuario = mysqli_fetch_assoc(
            $resultado
        );

        $_SESSION['usuario'] = $usuario;

        /* =========================
           REDIRECCIÓN SEGÚN ROL
        ========================= */

        if($usuario['rol'] == "admin"){

            header("Location: dashboard.php");

        }else if($usuario['rol'] == "vendedor"){

            header("Location: dashboardvendedor.php");

        }else{

            header("Location: userinicio.php");

        }

        exit();

    }else{

        echo "

        <script>

        alert('Correo o contraseña incorrectos');

        window.location='index.php';

        </script>

        ";

    }

}else{

    header("Location: index.php");

}
?>