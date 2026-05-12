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
   GUARDAR PRODUCTO
========================= */
if(isset($_POST['guardar'])){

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

    $sql = "INSERT INTO producto
    (nombre, categoria, precio, stock)

    VALUES

    ('$nombre','$categoria','$precio','$stock')";

    mysqli_query($conexion, $sql);

    header("Location: inventario.php");
    exit();
}

/* =========================
   CONSULTAR PRODUCTOS
========================= */

$sqlProductos = "

SELECT *

FROM producto

ORDER BY id_producto DESC

";

$resultado = mysqli_query(
    $conexion,
    $sqlProductos
);

/* =========================
   RESÚMENES
========================= */

$sqlTotal = "
SELECT COUNT(*) as total
FROM producto
";

$resTotal = mysqli_query($conexion, $sqlTotal);

$totalProductos =
mysqli_fetch_assoc($resTotal)['total'] ?? 0;

$sqlStockBajo = "
SELECT COUNT(*) as total
FROM producto
WHERE stock <= 5
";

$resStockBajo = mysqli_query(
    $conexion,
    $sqlStockBajo
);

$stockBajo =
mysqli_fetch_assoc($resStockBajo)['total'] ?? 0;

$sqlSinStock = "
SELECT COUNT(*) as total
FROM producto
WHERE stock <= 0
";

$resSinStock = mysqli_query(
    $conexion,
    $sqlSinStock
);

$sinStock =
mysqli_fetch_assoc($resSinStock)['total'] ?? 0;

$sqlValor = "
SELECT SUM(precio * stock) as total
FROM producto
";

$resValor = mysqli_query(
    $conexion,
    $sqlValor
);

$valorTotal =
mysqli_fetch_assoc($resValor)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Inventario - Golden Sport</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link rel="stylesheet"
href="css/inventario.css">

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

<aside id="sidebar" class="sidebar">

<ul>

<li>

<a href="dashboard.php">

<i class="fa-solid fa-house"></i>

<span>Dashboard</span>

</a>

</li>

<li class="active">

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

<!-- MAIN -->

<main class="main-content">

<h2>GESTIÓN DE INVENTARIO</h2>

<p>
Monitorea y controla el stock
de tu tienda deportiva.
</p>

<button
class="btn-nuevo"
onclick="abrirModal()">

+ NUEVO PRODUCTO

</button>

<!-- FILTROS -->

<div class="filtros">

<button>Todos</button>

<button>Calzado</button>

<button>Ropa</button>

<button>Accesorios</button>

<button>Equipamiento</button>

</div>

<!-- TABLA -->

<div class="tabla-productos">

<div class="tabla-header">

<span>Producto</span>

<span>Categoría</span>

<span>Precio</span>

<span>Stock</span>

<span>Estado</span>

<span>Acciones</span>

</div>

<?php while($row = mysqli_fetch_assoc($resultado)) { ?>

<div class="producto">

<div class="producto-info">

<i class="fa-solid fa-box"></i>

<div>

<b>
<?php echo $row['nombre']; ?>
</b>

<small>

SKU:
<?php echo $row['id_producto']; ?>

</small>

</div>

</div>

<span class="categoria">

<?php echo $row['categoria']; ?>

</span>

<span>

$<?php echo number_format($row['precio']); ?>

</span>

<span class="stock">

<?php echo $row['stock']; ?>

</span>

<span class="estado disponible">

<?php
if($row['stock'] <= 0){
    echo "SIN STOCK";
}
else if($row['stock'] <= 5){
    echo "STOCK BAJO";
}
else{
    echo "DISPONIBLE";
}
?>

</span>

<div class="acciones">

<i class="fa-solid fa-pen"></i>

<a href="eliminar_producto.php?id=<?php echo $row['id_producto']; ?>">

<i class="fa-solid fa-trash"></i>

</a>

</div>

</div>

<?php } ?>

</div>

<!-- RESUMEN -->

<div class="resumen-stock">

<div class="card-resumen">

<h4>VALOR TOTAL STOCK</h4>

<p>

$<?php echo number_format($valorTotal); ?>

</p>

</div>

<div class="card-resumen">

<h4>TOTAL PRODUCTOS</h4>

<p>

<?php echo $totalProductos; ?>

</p>

</div>

<div class="card-resumen">

<h4>STOCK BAJO</h4>

<p>

<?php echo $stockBajo; ?>

</p>

</div>

<div class="card-resumen">

<h4>SIN STOCK</h4>

<p>

<?php echo $sinStock; ?>

</p>

</div>

</div>

</main>

</div>

<!-- MODAL -->

<div id="modal" class="modal">

<div class="modal-content">

<h3>Nuevo Producto</h3>

<form method="POST" action="inventario.php">

<input
name="nombre"
type="text"
placeholder="Nombre"
required>

<input
name="categoria"
type="text"
placeholder="Categoría"
required>

<input
name="precio"
type="number"
placeholder="Precio"
required>

<input
name="stock"
type="number"
placeholder="Stock"
required>

<button
type="submit"
name="guardar">

Guardar

</button>

<button
type="button"
onclick="cerrarModal()">

Cancelar

</button>

</form>

</div>

</div>

<!-- FOOTER -->

<footer class="footer">

<small>BoteroSystem © 2026</small>

</footer>

<!-- SCRIPTS -->

<script>

/* =========================
   SIDEBAR
========================= */

const btn =
document.getElementById("menu-toggle");

const sidebar =
document.getElementById("sidebar");

btn.addEventListener("click",()=>{

sidebar.classList.toggle("active");

});

/* =========================
   LOGOUT
========================= */

function logout(){

window.location.href="logout.php";

}

/* =========================
   MODAL
========================= */

function abrirModal(){

document.getElementById("modal")
.style.display = "block";

}

function cerrarModal(){

document.getElementById("modal")
.style.display = "none";

}

</script>

</body>
</html>