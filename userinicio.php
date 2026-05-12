<?php
session_start();
include("conexion.php");

// VALIDAR SESIÓN
if(
!isset($_SESSION['usuario']) ||
$_SESSION['usuario']['rol'] != 'user'
){
    header("Location: index.php");
    exit();
}

/* =========================
   CONSULTAS
========================= */

// TOTAL PRODUCTOS
$totalProductos = mysqli_fetch_assoc(
mysqli_query($conexion,"
SELECT COUNT(*) AS total
FROM producto
"))['total'];

// DISPONIBLES
$totalDisponibles = mysqli_fetch_assoc(
mysqli_query($conexion,"
SELECT COUNT(*) AS total
FROM producto
WHERE stock_disponible > 0
"))['total'];

// ALQUILADOS
$totalAlquilados = mysqli_fetch_assoc(
mysqli_query($conexion,"
SELECT COUNT(*) AS total
FROM alquiler
WHERE estado='Activo'
"))['total'];

// TICKETS
$totalTickets = mysqli_fetch_assoc(
mysqli_query($conexion,"
SELECT COUNT(*) AS total
FROM ticket
"))['total'];

/* =========================
   DATOS GRÁFICA
========================= */

$datosGrafica = [];

$queryGrafica = mysqli_query($conexion,"
SELECT DAY(fecha_inicio) as dia,
COUNT(*) as total
FROM alquiler
GROUP BY DAY(fecha_inicio)
ORDER BY dia ASC
LIMIT 7
");

while($fila = mysqli_fetch_assoc($queryGrafica)){
    $datosGrafica[] = $fila['total'];
}

/* =========================
   STOCK BAJO
========================= */

$resStock = mysqli_query($conexion,"
SELECT nombre, stock_disponible
FROM producto
WHERE stock_disponible <= 5
LIMIT 3
");

/* =========================
   TICKETS RECIENTES
========================= */

$resTicketLista = mysqli_query($conexion,"
SELECT tipo AS titulo
FROM ticket
ORDER BY id_ticket DESC
LIMIT 3
");

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Inicio Usuario - Golden Sport</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link rel="stylesheet"
href="css/userinicio.css">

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

<small>Usuario</small>

</div>

<img src="img/USER GOLDEN.png">

</div>

</header>

<div class="container">

<!-- SIDEBAR -->

<aside id="sidebar" class="sidebar">

<ul>

<li class="active">
<a href="userinicio.php">
<i class="fa-solid fa-house"></i>
<span>Inicio</span>
</a>
</li>

<li>
<a href="productosCatalogo.php">
<i class="fa-solid fa-box"></i>
<span>Productos</span>
</a>
</li>

<li>
<a href="alquileruser.php">
<i class="fa-solid fa-calendar"></i>
<span>Alquiler</span>
</a>
</li>

<li>
<a href="historialuser.php">
<i class="fa-solid fa-clock-rotate-left"></i>
<span>Historial</span>
</a>
</li>

<li>
<a href="configuracionuser.php">
<i class="fa-solid fa-gear"></i>
<span>Configuración</span>
</a>
</li>

</ul>

</aside>

<!-- MAIN -->

<main class="main-content">

<h1>Bienvenido</h1>

<p>
Gestiona tus alquileres y actividad fácilmente.
</p>

<!-- CARDS -->

<div class="cards">

<div class="card">

<h3>Productos</h3>

<p>
<?php echo $totalProductos; ?>
</p>

<i class="fa-solid fa-box"></i>

</div>

<div class="card">

<h3>Disponibles</h3>

<p>
<?php echo $totalDisponibles; ?>
</p>

<i class="fa-solid fa-circle-check"></i>

</div>

<div class="card">

<h3>Alquilados</h3>

<p>
<?php echo $totalAlquilados; ?>
</p>

<i class="fa-solid fa-calendar"></i>

</div>

<div class="card">

<h3>Tickets</h3>

<p>
<?php echo $totalTickets; ?>
</p>

<i class="fa-solid fa-ticket"></i>

</div>

</div>

<!-- CARDS LARGE -->

<section class="cards-large">

<!-- GRÁFICA -->

<div class="card-large">

<h3>Actividad de alquileres</h3>

<small>Últimos 7 días</small>

<canvas id="graficaVentas"></canvas>

</div>

<!-- STOCK -->

<div class="card-large">

<h3>Stock bajo</h3>

<?php while($stock = mysqli_fetch_assoc($resStock)) { ?>

<div class="item">

<span>
<?php echo $stock['nombre']; ?>
</span>

<span class="rojo">
<?php echo $stock['stock_disponible']; ?>
</span>

</div>

<?php } ?>

</div>

<!-- TICKETS -->

<div class="card-large">

<h3>Tickets recientes</h3>

<?php while($ticket = mysqli_fetch_assoc($resTicketLista)) { ?>

<div class="item">

✔
<?php echo $ticket['titulo']; ?>

</div>

<?php } ?>

</div>

</section>

</main>

</div>

<!-- FOOTER -->

<footer class="footer">

<small>
BoteroSystem © 2026
</small>

</footer>

<script>

// LOGOUT

function logout(){

window.location.href="logout.php";

}

// SIDEBAR

const btn =
document.getElementById("menu-toggle");

const sidebar =
document.getElementById("sidebar");

btn.addEventListener("click",()=>{

sidebar.classList.toggle("active");

});

// GRÁFICA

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
},

scales:{
y:{
beginAtZero:true
}
}

}

});

</script>

</body>
</html>