<?php
session_start();
include("conexion.php");

/* =========================
   VALIDAR SESIÓN
========================= */

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

/* =========================
   GUARDAR ALQUILER
========================= */

if(isset($_POST['alquilar'])){

    $clientes = mysqli_real_escape_string(
        $conexion,
        $_POST['clientes']
    );

    $producto = mysqli_real_escape_string(
        $conexion,
        $_POST['producto']
    );

    $precio = mysqli_real_escape_string(
        $conexion,
        $_POST['precio']
    );

    /* =========================
       BUSCAR CLIENTE
    ========================= */

    $buscar_clientes = mysqli_query(
        $conexion,
        "
        SELECT id_clientes
        FROM clientes
        WHERE nombre='$clientes'
        "
    );

    if(mysqli_num_rows($buscar_clientes) == 0){

        echo "
        <script>
        alert('Clientes no encontrado');
        window.location='alquiler.php';
        </script>
        ";

        exit();
    }

    $datos_clientes =
    mysqli_fetch_assoc($buscar_clientes);

    $id_clientes =
    $datos_clientes['id_clientes'];

    /* =========================
       ID EMPLEADO
    ========================= */

    $id_empleado =
    $_SESSION['usuario']['id_usuario'];

    /* =========================
       INSERTAR ALQUILER
    ========================= */

    $sql = "

    INSERT INTO alquiler
    (
        id_clientess,
        id_empleado,
        fecha_inicio,
        fecha_fin,
        estado,
        total
    )

    VALUES
    (
        '$id_clientes',
        '$id_empleado',
        NOW(),
        DATE_ADD(NOW(), INTERVAL 5 DAY),
        'Activo',
        '$precio'
    )

    ";

    $guardar = mysqli_query(
        $conexion,
        $sql
    );

    if($guardar){

        echo "
        <script>
        alert('Alquiler registrado');
        window.location='alquiler.php';
        </script>
        ";

    }else{

        echo "
        <script>
        alert('Error al registrar');
        window.location='alquiler.php';
        </script>
        ";
    }
}

/* =========================
   LISTAR alquiler
========================= */

$alquiler = mysqli_query(
    $conexion,
    "

    SELECT
    a.id_alquiler,
    c.nombre AS cliente,
    a.fecha_inicio,
    a.fecha_fin,
    a.estado,
    a.total

    FROM alquiler a

    INNER JOIN cliente c
    ON a.id_cliente = c.id_cliente

    ORDER BY a.id_alquiler DESC

    "
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>alquiler - Golden Sport</title>

<link rel="stylesheet"
href="css/alquiler.css">

<script
src="https://kit.fontawesome.com/9d1a86738f.js"
crossorigin="anonymous">
</script>

</head>

<body>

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

        <a href="logout.php">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
        </a>

    </div>

    <div class="user">

        <div>

            <p>
                <b>
                <?php
                echo $_SESSION['usuario']['nombre'];
                ?>
                </b>
            </p>

            <small>
            Administrador de tienda
            </small>

        </div>

        <img src="img/USER GOLDEN.png">

    </div>

</header>

<div class="container">

<!-- SIDEBAR -->

<aside id="sidebar" class="sidebar">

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

<li class="active">
<a href="alquiler.php">
<i class="fa-solid fa-calendar"></i>
<span>alquiler</span>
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

<li>
<a href="configuracionadmin.php">
<i class="fa-solid fa-gear"></i>
<span>Configuración</span>
</a>
</li>

</ul>

</aside>

<!-- MAIN -->

<main class="main-content">

<h2>GESTIÓN DE alquiler</h2>

<p>
Alquila equipamiento y accesorios deportivos.
</p>

<div class="alquiler-container">

<!-- FORMULARIO -->

<div class="card-form">

<h3>NUEVO ALQUILER</h3>

<form method="POST">

<label>Producto</label>

<input
type="text"
name="producto"
required>

<label>Nombre del Cliente</label>

<input
type="text"
name="cliente"
required>

<div class="row">

<div>

<label>Precio</label>

<input
type="number"
name="precio"
placeholder="$"
required>

</div>

</div>

<button
type="submit"
name="alquilar"
class="btn-alquilar">

REGISTRAR ALQUILER

</button>

</form>

</div>

<!-- TABLA -->

<div class="card-tabla">

<h3>LISTA DE alquiler</h3>

<div class="tabla-header">

<span>ID</span>

<span>CLIENTE</span>

<span>INICIO</span>

<span>DEVOLUCIÓN</span>

<span>ESTADO</span>

<span>TOTAL</span>

</div>

<?php
while($fila = mysqli_fetch_assoc($alquiler)){
?>

<div class="fila">

<span>
#<?php echo $fila['id_alquiler']; ?>
</span>

<div class="cliente">

<i class="fa-regular fa-user"></i>

<?php echo $fila['cliente']; ?>

</div>

<span>
<?php echo $fila['fecha_inicio']; ?>
</span>

<div class="fecha">

<i class="fa-regular fa-calendar"></i>

<?php echo $fila['fecha_fin']; ?>

</div>

<span>
<?php echo $fila['estado']; ?>
</span>

<span>
$<?php echo $fila['total']; ?>
</span>

</div>

<?php } ?>

</div>

</div>

</main>

</div>

<footer class="footer">

<small>
BoteroSystem © 2026
</small>

</footer>

<script>

const btn =
document.getElementById("menu-toggle");

const sidebar =
document.getElementById("sidebar");

btn.addEventListener("click",()=>{

sidebar.classList.toggle("active");

});

</script>

</body>
</html>