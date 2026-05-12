<?php
session_start();
include("conexion.php");

// VALIDAR SESIÓN
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

// VALIDAR ROL USER
if ($_SESSION['usuario']['rol'] != "user") {
    header("Location: dashboard.php");
    exit();
}

/* =========================
   GUARDAR TICKET
========================= */

if(isset($_POST['guardar_ticket'])){

    // NOMBRE PRODUCTO
    $nombre_producto = mysqli_real_escape_string(
        $conexion,
        $_POST['producto']
    );

    // NOMBRE EMPLEADO
    $nombre_empleado = $_SESSION['usuario']['nombre'];

    /* =========================
       BUSCAR PRODUCTO
    ========================= */

    $buscarProducto = mysqli_query($conexion,"
    SELECT id_producto
    FROM producto
    WHERE nombre = '$nombre_producto'
    ");

    if(mysqli_num_rows($buscarProducto) == 0){

        die("Producto no encontrado");
    }

    $productoData = mysqli_fetch_assoc($buscarProducto);

    $id_producto = $productoData['id_producto'];

    /* =========================
       BUSCAR EMPLEADO
    ========================= */

    $buscarEmpleado = mysqli_query($conexion,"
    SELECT id_usuario
    FROM usuario
    WHERE nombre = '$nombre_empleado'
    ");

    if(mysqli_num_rows($buscarEmpleado) == 0){

        die("Empleado no encontrado");
    }

    $empleadoData = mysqli_fetch_assoc($buscarEmpleado);

    $id_empleado = $empleadoData['id_usuario'];

    /* =========================
       DATOS TICKET
    ========================= */

    $tipo = "Compra";

    $descripcion = mysqli_real_escape_string(
        $conexion,
        $_POST['descripcion']
    );

    $estado = "Pendiente";

    $prioridad = "Media";

    /* =========================
       INSERTAR
    ========================= */

    $sql = "INSERT INTO ticket
    (id_producto, id_empleado, tipo, descripcion, estado, fecha, prioridad)

    VALUES

    ('$id_producto', '$id_empleado', '$tipo',
    '$descripcion', '$estado', NOW(), '$prioridad')";

    if(!mysqli_query($conexion, $sql)){

        die("Error ticket: " . mysqli_error($conexion));
    }

    echo "
    <script>
        alert('Compra registrada correctamente');
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Producto Detalle - Golden Sport</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="css/productodetalle.css">

<script src="https://kit.fontawesome.com/9d1a86738f.js"></script>

</head>

<body>

<header class="header">

<div class="menu">

<button id="menu-toggle">
<i class="fa-solid fa-bars"></i>
</button>

<div class="logo">
<img src="img/logo_dashboard.png">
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
<p><b><?php echo $_SESSION['usuario']['nombre']; ?></b></p>
<small>Usuario</small>
</div>

<img src="img/avatar.png">

</div>

</header>

<div class="container">

<!-- SIDEBAR -->

<aside id="sidebar" class="sidebar">

<ul>

<li>
<a href="userinicio.php">
<i class="fa-solid fa-house"></i>
<span>Inicio</span>
</a>
</li>

<li>
<a href="producto.php">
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

<div class="detalle-producto">

<div class="img-container">

<img id="imgProducto" src="">

</div>

<div class="info-producto">

<h2 id="nombre"></h2>

<p id="precio" class="precio"></p>

<p id="descripcion"></p>

<div class="acciones">

<button class="btn comprar" onclick="abrirModal()">
Comprar
</button>

<button class="btn carrito" onclick="carrito()">
Carrito
</button>

<button class="btn alquilar" onclick="alquilar()">
Alquilar
</button>

</div>

</div>

</div>

</main>

</div>

<!-- MODAL -->

<div id="modalCompra" class="modal" style="display:none;">

<div class="modal-content">

<h3>Datos de compra</h3>

<p>
<b>Producto:</b>
<span id="modalProducto"></span>
</p>

<p>
<b>Precio:</b>
$<span id="precioUnitario"></span>
</p>

<label>Cantidad</label>

<input type="number" id="cantidad" min="1" value="1">

<p class="total">
Total: $<span id="totalCompra">0</span>
</p>

<label>Nombre</label>

<input type="text" id="nombreTarjeta">

<label>Tarjeta</label>

<input type="text" id="tarjeta">

<label>Fecha</label>

<input type="month" id="fecha">

<label>CVV</label>

<input type="text" id="cvv" maxlength="3">

<div class="modal-botones">

<button class="btn comprar" onclick="confirmarCompra()">
Confirmar
</button>

<button class="btn cancelar" onclick="cerrarModal()">
Cancelar
</button>

</div>

</div>

</div>

<!-- FORMULARIO OCULTO -->

<form id="formTicket" method="POST" style="display:none;">

<input type="hidden" name="producto" id="producto_hidden">

<input type="hidden" name="descripcion" id="descripcion_hidden">

<input type="hidden" name="guardar_ticket" value="1">

</form>

<footer class="footer">
<small>Mariajose © 2026</small>
</footer>

<script>

// PRODUCTOS
const productos = [

{
id:1,
nombre:"Balón Adidas",
precio:50000,
img:"img/balonadidas.png",
descripcion:"Balón profesional"
},

{
id:2,
nombre:"Guantes Nike",
precio:30000,
img:"img/guantes.png",
descripcion:"Guantes resistentes"
},

{
id:3,
nombre:"Red de fútbol",
precio:80000,
img:"img/red.png",
descripcion:"Red profesional"
}

];

// OBTENER ID

const params = new URLSearchParams(window.location.search);

let id = params.get("id");

// VALIDAR

if(!id){
    window.location.href = "productosCatalogo.php";
}

// BUSCAR

let producto = productos.find(p => p.id == id);

// SI NO EXISTE

if(!producto){

    alert("Producto no encontrado");

    window.location.href = "productosCatalogo.php";
}

// MOSTRAR

document.getElementById("imgProducto").src = producto.img;

document.getElementById("nombre").textContent = producto.nombre;

document.getElementById("precio").textContent =
"$" + producto.precio.toLocaleString();

document.getElementById("descripcion").textContent =
producto.descripcion;

// MODAL

function abrirModal(){

    document.getElementById("modalCompra").style.display = "flex";

    document.getElementById("modalProducto").textContent =
    producto.nombre;

    document.getElementById("precioUnitario").textContent =
    producto.precio.toLocaleString();

    calcularTotal();
}

function cerrarModal(){

    document.getElementById("modalCompra").style.display = "none";
}

// TOTAL

function calcularTotal(){

    let cantidad =
    parseInt(document.getElementById("cantidad").value) || 1;

    if(cantidad < 1){

        cantidad = 1;

        document.getElementById("cantidad").value = 1;
    }

    let total = producto.precio * cantidad;

    document.getElementById("totalCompra").textContent =
    total.toLocaleString();
}

document.getElementById("cantidad")
.addEventListener("input", calcularTotal);

// VALIDAR

function validar(){

    let nombre =
    document.getElementById("nombreTarjeta").value.trim();

    let tarjeta =
    document.getElementById("tarjeta").value.trim();

    let fecha =
    document.getElementById("fecha").value;

    let cvv =
    document.getElementById("cvv").value.trim();

    if(!nombre || !tarjeta || !fecha || !cvv){

        alert("Completa todos los campos");

        return false;
    }

    return true;
}

// COMPRA

function confirmarCompra(){

    if(!validar()) return;

    // PRODUCTO POR NOMBRE
    document.getElementById("producto_hidden").value =
    producto.nombre;

    // DESCRIPCIÓN
    document.getElementById("descripcion_hidden").value =
    "Compra del producto " + producto.nombre;

    // ENVIAR
    document.getElementById("formTicket").submit();
}

// OTROS

function carrito(){
    alert("Agregado al carrito");
}

function alquilar(){
    window.location.href = "alquileruser.php?id=" + producto.id;
}

// LOGOUT

function logout(){
    window.location.href="logout.php";
}

// SIDEBAR

document.getElementById("menu-toggle")
.addEventListener("click",()=>{

    document.getElementById("sidebar")
    .classList.toggle("active");

});

</script>

</body>
</html>