<?php
session_start();
include("conexion.php");

/* =========================
   VALIDAR SESIÓN
========================= */

if(!isset($_SESSION['usuario'])){
    header("Location: index.php");
    exit();
}

/* =========================
   FUNCIÓN NOTIFICACIÓN
========================= */

function guardarNotificacion(
    $conexion,
    $mensaje,
    $tipo
){

    $mensaje = mysqli_real_escape_string(
        $conexion,
        $mensaje
    );

    $tipo = mysqli_real_escape_string(
        $conexion,
        $tipo
    );

    mysqli_query($conexion, "

    INSERT INTO notificaciones
    (mensaje, tipo, fecha)

    VALUES

    ('$mensaje','$tipo',NOW())

    ");
}

/* =========================
   AGREGAR PRODUCTO
========================= */

if(isset($_POST['guardar_producto'])){

    $nombre = mysqli_real_escape_string(
        $conexion,
        $_POST['nombre']
    );

    $categoria = mysqli_real_escape_string(
        $conexion,
        $_POST['categoria']
    );

    $precio = mysqli_real_escape_string(
        $conexion,
        $_POST['precio']
    );

    $stock = mysqli_real_escape_string(
        $conexion,
        $_POST['stock']
    );

    $sql = "

    INSERT INTO producto
    (nombre,categoria,precio,stock)

    VALUES

    ('$nombre','$categoria','$precio','$stock')

    ";

    mysqli_query($conexion, $sql);

    /* NOTIFICACIÓN */

    guardarNotificacion(
        $conexion,
        "Se agregó un nuevo producto: $nombre",
        "producto"
    );

    header("Location: inventario.php");
    exit();
}

/* =========================
   ELIMINAR PRODUCTO
========================= */

if(isset($_GET['eliminar'])){

    $id = $_GET['eliminar'];

    /* CONSULTAR PRODUCTO */

    $buscar = mysqli_query(
        $conexion,
        "SELECT nombre
        FROM producto
        WHERE id_producto='$id'"
    );

    $data = mysqli_fetch_assoc($buscar);

    $nombreProducto = $data['nombre'];

    /* ELIMINAR */

    mysqli_query(
        $conexion,
        "DELETE FROM producto
        WHERE id_producto='$id'"
    );

    /* NOTIFICACIÓN */

    guardarNotificacion(
        $conexion,
        "Se eliminó el producto: $nombreProducto",
        "eliminar"
    );

    header("Location: inventario.php");
    exit();
}

/* =========================
   ACTUALIZAR CUENTA
========================= */

if(isset($_POST['guardar_cuenta'])){

    $id_usuario =
    $_SESSION['usuario']['id_usuario'];

    $nombre = mysqli_real_escape_string(
        $conexion,
        $_POST['nombre']
    );

    $correo = mysqli_real_escape_string(
        $conexion,
        $_POST['correo']
    );

    $password = mysqli_real_escape_string(
        $conexion,
        $_POST['password']
    );

    $sql = "

    UPDATE usuario SET

    nombre='$nombre',
    correo='$correo',
    password='$password'

    WHERE id_usuario='$id_usuario'

    ";

    mysqli_query($conexion, $sql);

    $_SESSION['usuario']['nombre'] = $nombre;
    $_SESSION['usuario']['correo'] = $correo;

    /* NOTIFICACIÓN */

    guardarNotificacion(
        $conexion,
        "Se actualizó la cuenta del administrador",
        "cuenta"
    );

    header("Location: configuracionadmin.php");
    exit();
}

/* =========================
   CAMBIAR PASSWORD
========================= */

if(isset($_POST['cambiar_password'])){

    $id_usuario =
    $_SESSION['usuario']['id_usuario'];

    $nueva = mysqli_real_escape_string(
        $conexion,
        $_POST['nueva_password']
    );

    mysqli_query($conexion, "

    UPDATE usuario SET

    password='$nueva'

    WHERE id_usuario='$id_usuario'

    ");

    /* NOTIFICACIÓN */

    guardarNotificacion(
        $conexion,
        "Se cambió la contraseña del administrador",
        "seguridad"
    );

    header("Location: configuracionadmin.php");
    exit();
}

/* =========================
   CONSULTAR NOTIFICACIONES
========================= */

$notificaciones = mysqli_query(
    $conexion,
    "SELECT * FROM notificaciones
    ORDER BY id_notificacion DESC"
);
?>