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
   CONSULTAS REPORTES
========================= */

// TOTAL PRODUCTOS
$totalProductos = mysqli_fetch_assoc(
mysqli_query($conexion,"
SELECT COUNT(*) AS total
FROM producto
"))['total'] ?? 0;

// PRODUCTOS CON STOCK BAJO
$productosVendidos = mysqli_fetch_assoc(
mysqli_query($conexion,"
SELECT COUNT(*) AS total
FROM producto
WHERE stock_disponible <= 5
"))['total'] ?? 0;

// ALQUILERES ACTIVOS
$alquileresActivos = mysqli_fetch_assoc(
mysqli_query($conexion,"
SELECT COUNT(*) AS total
FROM alquiler
WHERE estado='Activo'
"))['total'] ?? 0;

// CRECIMIENTO
$crecimiento = mysqli_fetch_assoc(
mysqli_query($conexion,"
SELECT COUNT(*) AS total
FROM alquiler
"))['total'] ?? 0;

/* =========================
   DATOS GRÁFICA
========================= */

$dias = [

    "Monday" => 0,
    "Tuesday" => 0,
    "Wednesday" => 0,
    "Thursday" => 0,
    "Friday" => 0,
    "Saturday" => 0,
    "Sunday" => 0

];

$queryGrafica = mysqli_query($conexion,"
SELECT
DAYNAME(fecha_inicio) as dia,
COUNT(*) as total
FROM alquiler
WHERE fecha_inicio >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY DAY(fecha_inicio)
");

while($fila = mysqli_fetch_assoc($queryGrafica)){

    $dias[$fila['dia']] = $fila['total'];

}

$datosGrafica = [

    $dias['Monday'],
    $dias['Tuesday'],
    $dias['Wednesday'],
    $dias['Thursday'],
    $dias['Friday'],
    $dias['Saturday'],
    $dias['Sunday']

];

/* =========================
   STOCK BAJO
========================= */

$stockBajo = mysqli_query($conexion,"
SELECT nombre, stock_disponible
FROM producto
WHERE stock_disponible <= 5
LIMIT 3
");

/* =========================
   TICKETS RECIENTES
========================= */

$tickets = mysqli_query($conexion,"
SELECT titulo, estado
FROM ticket
ORDER BY id_ticket DESC
LIMIT 3
");

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Reportes - Golden Sport</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link rel="stylesheet"
href="css/reportesadmin.css">

<script src="https://kit.fontawesome.com/9d1a86738f.js"
crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<header class="header">

<div class="menu">

<button id="menu-toggle">
<i class="fa-solid fa-bars"></i>
</button>

</div>

<div class="logo">
<img src="img/GOLDEN_SPORT-removebg-preview.png">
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

<li>
<a href="alquileres.php">
<i class="fa-solid fa-calendar"></i>
<span>Alquileres</span>
</a>
</li>

<li class="active">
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

<h1>Reportes de rendimiento</h1>

<p>
Análisis detallado de ventas y alquileres del periodo actual.
</p>

<!-- CARDS -->

<div class="cards">

<div class="card-inventario">

<h3>Ventas totales</h3>

<p>
<?php echo $totalProductos; ?> productos
</p>

<i class="fa-solid fa-boxes-stacked"></i>

</div>

<div class="card-venta">

<h3>Productos vendidos</h3>

<p>
<?php echo $productosVendidos; ?> productos
</p>

<i class="fa-solid fa-circle-check"></i>

</div>

<div class="card-alquilados">

<h3>Alquileres activos</h3>

<p>
<?php echo $alquileresActivos; ?> productos
</p>

<i class="fa-regular fa-calendar"></i>

</div>

<div class="card-crecimiento">

<h3>Crecimiento</h3>

<p>
<?php echo $crecimiento; ?>
</p>

<i class="fa-solid fa-arrow-trend-up"></i>

</div>

</div>

<!-- CARDS LARGE -->

<section class="cards-large">

<!-- GRÁFICA -->

<div class="card-large">

<h3>Actividad de alquileres</h3>

<small>Última semana</small>

<canvas id="graficaVentas"></canvas>

</div>

<!-- STOCK -->

<div class="card-large">

<h3>Stock bajo</h3>

<?php while($row = mysqli_fetch_assoc($stockBajo)){ ?>

<div class="stock-item">

<i class="fa-solid fa-box"></i>

<span>
<?php echo $row['nombre']; ?>
</span>

<span class="rojo">
<?php echo $row['stock_disponible']; ?>
</span>

</div>

<?php } ?>

</div>

<!-- TICKETS -->

<div class="card-large">

<h3>Tickets</h3>

<?php while($ticket = mysqli_fetch_assoc($tickets)){ ?>

<div class="stock-item">

<?php if($ticket['estado'] == 'Urgente'){ ?>

<i class="fa-solid fa-triangle-exclamation rojo"></i>

<?php } else if($ticket['estado'] == 'Proceso'){ ?>

<i class="fa-solid fa-triangle-exclamation amarillo"></i>

<?php } else { ?>

<i class="fa-solid fa-circle-check verde"></i>

<?php } ?>

<span>
<?php echo $ticket['titulo']; ?>
</span>

</div>

<?php } ?>

</div>

</section>

</main>

</div>

<!-- FOOTER -->

<footer class="footer">

<small>BoteroSystem &copy; 2026</small>

</footer>

<script>

/* LOGOUT */

function logout(){

window.location.href="logout.php";

}

/* SIDEBAR */

const btn =
document.getElementById("menu-toggle");

const sidebar =
document.getElementById("sidebar");

btn.addEventListener("click",()=>{

sidebar.classList.toggle("active");

});

/* GRÁFICA */

const ctx =
document.getElementById('graficaVentas');

new Chart(ctx,{

type:'line',

data:{

labels:[
'Lun',
'Mar',
'Mie',
'Jue',
'Vie',
'Sab',
'Dom'
],

datasets:[{

label:'Alquileres',

data:
<?php echo json_encode($datosGrafica); ?>,

borderColor:'#4a6cf7',

backgroundColor:
'rgba(74,108,247,0.1)',

tension:0.4,

fill:true

}]

},

options:{

responsive:true,

plugins:{
legend:{
display:false
}
}

}

});

</script>

</body>
</html>