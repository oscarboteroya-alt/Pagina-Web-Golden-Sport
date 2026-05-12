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
   GUARDAR VENDEDOR
========================= */

if(isset($_POST['guardar_vendedor'])){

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

    $rol = "vendedor";

    $sql = "INSERT INTO empleado
    (nombre, correo, password, rol)

    VALUES

    ('$nombre','$correo','$password','$rol')";

    mysqli_query($conexion,$sql);

    header("Location: configuracionadmin.php");
    exit();
}

/* =========================
   ELIMINAR VENDEDOR
========================= */

if(isset($_GET['eliminar'])){

    $id = $_GET['eliminar'];

    mysqli_query(
        $conexion,
        "DELETE FROM empleado
        WHERE id_empleado='$id'"
    );

    header("Location: configuracionadmin.php");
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

    $sql = "UPDATE usuario SET

    nombre='$nombre',
    correo='$correo',
    password='$password'

    WHERE id_usuario='$id_usuario'";

    mysqli_query($conexion,$sql);

    $_SESSION['usuario']['nombre'] = $nombre;
    $_SESSION['usuario']['correo'] = $correo;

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

    mysqli_query(
        $conexion,
        "UPDATE usuario SET
        password='$nueva'
        WHERE id_usuario='$id_usuario'"
    );

    header("Location: configuracionadmin.php");
    exit();
}

/* =========================
   CONSULTAR VENDEDORES
========================= */

$vendedores = mysqli_query(
    $conexion,
    "SELECT * FROM empleado
    WHERE rol='vendedor'"
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Configuración - Golden Sport</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link rel="stylesheet"
href="css/configuracionadmin.css">

<script src="https://kit.fontawesome.com/9d1a86738f.js"
crossorigin="anonymous"></script>

</head>

<body>

<!-- HEADER -->

<header class="header">

<div class="menu">

<button id="menu-toggle">
<i class="fa-solid fa-bars"></i>
</button>

<div class="logo">
<img src="img/GOLDEN_SPORT-removebg-preview.png">
</div>

</div>

<div class="search">

<input type="text" placeholder="Buscar...">

<i class="fa-solid fa-magnifying-glass"></i>

</div>

<div class="icons">

<button>
<i class="fa-regular fa-bell"></i>
</button>

<button onclick="logout()">
<i class="fa-solid fa-arrow-right-from-bracket"></i>
</button>

</div>

<div class="user">

<div>

<p>
<b>
<?php echo $_SESSION['usuario']['nombre']; ?>
</b>
</p>

<small>Administrador de tienda</small>

</div>

<img src="img/USER GOLDEN.png">

</div>

</header>

<div class="container">

<!-- SIDEBAR -->

<aside class="sidebar" id="sidebar">

<ul>

<li>
<a href="dashboard.php">
<i class="fa-solid fa-house"></i>
<span>Dashboard</span>
</a>
</li>

<li>
<a href="inventario.php">
<i class="fa-solid fa-box"></i>
<span>Inventario</span>
</a>
</li>

<li>
<a href="alquileres.php">
<i class="fa-solid fa-calendar"></i>
<span>Alquileres</span>
</a>
</li>

<li>
<a href="reportesadmin.php">
<i class="fa-solid fa-chart-line"></i>
<span>Reportes</span>
</a>
</li>

<li>
<a href="tickets.php">
<i class="fa-solid fa-ticket"></i>
<span>Tickets</span>
</a>
</li>

<li>
<a href="clientes.php">
<i class="fa-solid fa-users"></i>
<span>Clientes</span>
</a>
</li>

<li class="active">
<a href="configuracionadmin.php">
<i class="fa-solid fa-gear"></i>
<span>Configuración</span>
</a>
</li>

</ul>

</aside>

<!-- MAIN -->

<main class="main">

<h1>CONFIGURACIÓN</h1>

<p>
Administra las preferencias del sistema.
</p>

<div class="config-container">

<!-- MENU -->

<div class="config-menu">

<ul>

<li data-seccion="cuenta" class="activo">
Cuenta
</li>

<li data-seccion="vendedores">
Vendedores
</li>

<li data-seccion="seguridad">
Seguridad
</li>

</ul>

</div>

<!-- CONTENIDO -->

<div class="config-content">

<!-- CUENTA -->

<div id="cuenta" class="seccion">

<h2>ADMINISTRAR CUENTA</h2>

<div class="perfil-card">

<img src="img/USER GOLDEN.png">

<div class="perfil-form">

<form method="POST">

<label>Nombre</label>

<input
type="text"
name="nombre"

value="<?php
echo $_SESSION['usuario']['nombre'];
?>"

required>

<label>Correo</label>

<input
type="email"
name="correo"

value="<?php
echo $_SESSION['usuario']['correo'];
?>"

required>

<label>Contraseña</label>

<input
type="password"
name="password"
required>

<button
class="btn-verde"
name="guardar_cuenta">

Guardar cambios

</button>

</form>

</div>

</div>

</div>

<!-- VENDEDORES -->

<div id="vendedores"
class="seccion oculto">

<h2>GESTIÓN DE VENDEDORES</h2>

<button
class="btn-verde"
onclick="abrirFormulario()">

+ Designar vendedor

</button>

<table class="tabla">

<tr>

<th>Nombre</th>
<th>Correo</th>
<th>Rol</th>
<th>Acción</th>

</tr>

<tbody>

<?php while($v = mysqli_fetch_assoc($vendedores)){ ?>

<tr>

<td>
<?php echo $v['nombre']; ?>
</td>

<td>
<?php echo $v['correo']; ?>
</td>

<td>
<?php echo $v['rol']; ?>
</td>

<td>

<a href="configuracionadmin.php?eliminar=<?php echo $v['id_empleado']; ?>"

onclick="return confirm(
'¿Eliminar vendedor?'
)"

class="btn-rojo">

Eliminar

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<!-- FORM -->

<div id="formVendedor"
class="formulario oculto">

<h3>Nuevo vendedor</h3>

<form method="POST">

<input
type="text"
name="nombre"
placeholder="Nombre"
required>

<input
type="email"
name="correo"
placeholder="Correo"
required>

<input
type="password"
name="password"
placeholder="Contraseña"
required>

<button
class="btn-verde"
name="guardar_vendedor">

Guardar

</button>

</form>

</div>

</div>

<!-- SEGURIDAD -->

<div id="seguridad"
class="seccion oculto">

<h2>SEGURIDAD</h2>

<form method="POST">

<label>Nueva contraseña</label>

<input
type="password"
name="nueva_password"
required>

<button
class="btn-verde"
name="cambiar_password">

Actualizar contraseña

</button>

</form>

</div>

</div>

</div>

</main>

</div>

<footer class="footer">
<small>BoteroSystem © 2026</small>
</footer>

<script>

/* SIDEBAR */

document.getElementById("menu-toggle")
.addEventListener("click", ()=>{

document.getElementById("sidebar")
.classList.toggle("active");

});

/* LOGOUT */

function logout(){

window.location.href="logout.php";

}

/* SECCIONES */

const items =
document.querySelectorAll(".config-menu li");

const secciones =
document.querySelectorAll(".seccion");

items.forEach(item=>{

item.addEventListener("click", ()=>{

secciones.forEach(sec=>{

sec.classList.add("oculto");

});

items.forEach(i=>{

i.classList.remove("activo");

});

document
.getElementById(item.dataset.seccion)
.classList.remove("oculto");

item.classList.add("activo");

});

});

/* FORMULARIO */

function abrirFormulario(){

document.getElementById("formVendedor")
.classList.toggle("oculto");

}

</script>

</body>
</html>