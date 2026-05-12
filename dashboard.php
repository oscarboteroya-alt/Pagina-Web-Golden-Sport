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
   TOTAL PRODUCTOS
========================= */

$sqlProductos = "
SELECT COUNT(*) as total
FROM producto
";

$resProductos = mysqli_query($conexion, $sqlProductos);

$totalProductos =
mysqli_fetch_assoc($resProductos)['total'] ?? 0;

/* =========================
   PRODUCTOS EN USO
========================= */

$sqlUso = "
SELECT COUNT(*) as total
FROM alquiler
WHERE estado='Activo'
";

$resUso = mysqli_query($conexion, $sqlUso);

$totalUso =
mysqli_fetch_assoc($resUso)['total'] ?? 0;

/* =========================
   STOCK DISPONIBLE
========================= */

$sqlDisponibles = "
SELECT SUM(stock) as total
FROM producto
";

$resDisponibles = mysqli_query(
    $conexion,
    $sqlDisponibles
);

$totalDisponibles =
mysqli_fetch_assoc($resDisponibles)['total'] ?? 0;

/* =========================
   TOTAL TICKETS
========================= */

$sqlTickets = "
SELECT COUNT(*) as total
FROM ticket
";

$resTickets = mysqli_query(
    $conexion,
    $sqlTickets
);

$totalTickets =
mysqli_fetch_assoc($resTickets)['total'] ?? 0;

/* =========================
   TICKETS ABIERTOS
========================= */

$sqlAbiertos = "
SELECT COUNT(*) as total
FROM ticket
WHERE estado='ABIERTO'
";

$resAbiertos = mysqli_query(
    $conexion,
    $sqlAbiertos
);

$totalAbiertos =
mysqli_fetch_assoc($resAbiertos)['total'] ?? 0;

/* =========================
   TICKETS PROCESO
========================= */

$sqlProceso = "
SELECT COUNT(*) as total
FROM ticket
WHERE estado='EN PROCESO'
";

$resProceso = mysqli_query(
    $conexion,
    $sqlProceso
);

$totalProceso =
mysqli_fetch_assoc($resProceso)['total'] ?? 0;

/* =========================
   TICKETS RESUELTOS
========================= */

$sqlResueltos = "
SELECT COUNT(*) as total
FROM ticket
WHERE estado='CERRADO'
";

$resResueltos = mysqli_query(
    $conexion,
    $sqlResueltos
);

$totalResueltos =
mysqli_fetch_assoc($resResueltos)['total'] ?? 0;

/* =========================
   STOCK BAJO
========================= */

$sqlStock = "

SELECT nombre,
stock

FROM producto

WHERE stock <= 5

LIMIT 5

";

$resStock = mysqli_query(
    $conexion,
    $sqlStock
);

/* =========================
   TICKETS RECIENTES
========================= */

$sqlTicketsRecientes = "

SELECT tipo,
estado

FROM ticket

ORDER BY id_ticket DESC

LIMIT 5

";

$resTicketsRecientes = mysqli_query(
    $conexion,
    $sqlTicketsRecientes
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard - Golden Sport</title>

<link rel="stylesheet"
href="css/dashboard.css">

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

            <small>Administrador de tienda</small>

        </div>

        <img src="img/USER GOLDEN.png">

    </div>

</header>

<div class="container">

<aside id="sidebar" class="sidebar">

<ul>

<li class="active">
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

<li>
<a href="configuracionadmin.php">
<i class="fa-solid fa-gear"></i>
<span>Configuración</span>
</a>
</li>

</ul>

</aside>

<main class="main-content">

<h1>Dashboard</h1>

<p>
Monitoreo general del sistema
de inventario y alquileres.
</p>

<h2>Activos</h2>

<div class="cards">

<div class="card-inventario">

<h3>Total Activos</h3>

<p>
<?php echo $totalProductos; ?>
productos
</p>

<i class="fa-solid fa-boxes-stacked"></i>

</div>

<div class="card-venta">

<h3>En Uso</h3>

<p>
<?php echo $totalUso; ?>
productos
</p>

<i class="fa-solid fa-circle-check"></i>

</div>

<div class="card-alquilados">

<h3>Disponibles</h3>

<p>
<?php echo $totalDisponibles; ?>
productos
</p>

<i class="fa-regular fa-calendar"></i>

</div>

<div class="card-tickets">

<h3>Garantías</h3>

<p>
<?php echo $totalTickets; ?>
tickets
</p>

<i class="fa-solid fa-triangle-exclamation"></i>

</div>

</div>

<h4>Tickets</h4>

<div class="cards">

<div class="card-inventario">

<h3>Total Tickets</h3>

<p>
<?php echo $totalTickets; ?>
tickets
</p>

<i class="fa-solid fa-boxes-stacked"></i>

</div>

<div class="card-venta">

<h3>Abiertos</h3>

<p>
<?php echo $totalAbiertos; ?>
tickets
</p>

<i class="fa-solid fa-circle-check"></i>

</div>

<div class="card-alquilados">

<h3>En Progreso</h3>

<p>
<?php echo $totalProceso; ?>
tickets
</p>

<i class="fa-regular fa-calendar"></i>

</div>

<div class="card-tickets">

<h3>Resueltos</h3>

<p>
<?php echo $totalResueltos; ?>
tickets
</p>

<i class="fa-solid fa-triangle-exclamation"></i>

</div>

</div>

<section class="cards-large">

<div class="card-large">

<h3>Activos por Categoria</h3>

<small>Última semana</small>

<canvas id="graficaVentas"></canvas>

</div>

<div class="card-large">

<h3>Stock bajo</h3>

<?php while($stock = mysqli_fetch_assoc($resStock)){ ?>

<div class="stock-item">

<div class="stock-left">

<i class="fa-solid fa-box"></i>

<span>
<?php echo $stock['nombre']; ?>
</span>

</div>

<span class="rojo">

<?php
echo $stock['stock'];
?>

</span>

</div>

<?php } ?>

</div>

<div class="card-large">

<h3>Tickets Recientes</h3>

<?php while($ticket = mysqli_fetch_assoc($resTicketsRecientes)){ ?>

<div class="stock-item">

<i class="fa-solid fa-ticket"></i>

<span>
<?php echo $ticket['tipo']; ?>
</span>

</div>

<?php } ?>

</div>

</section>

</main>

</div>

<footer class="footer">
<small>BoteroSystem © 2026</small>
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

<script>

document.addEventListener(
"DOMContentLoaded",
function(){

const ctx =
document.getElementById(
'graficaVentas'
);

new Chart(ctx,{

type:'bar',

data:{

labels:[
'Balones',
'Guantes',
'Redes',
'Raquetas',
'Uniformes'
],

datasets:[{

label:'Cantidad',

data:[12,5,8,6,9],

borderWidth:1

}]

},

options:{
responsive:true
}

});

});

</script>

</body>
</html>