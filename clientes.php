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
   GUARDAR CLIENTE
========================= */

if(isset($_POST['guardar'])){

    $nombre = mysqli_real_escape_string(
        $conexion,
        $_POST['nombre']
    );

    $correo = mysqli_real_escape_string(
        $conexion,
        $_POST['correo']
    );

    $telefono = mysqli_real_escape_string(
        $conexion,
        $_POST['telefono']
    );

    $sql = "INSERT INTO clientes
    (nombre, correo, telefono)

    VALUES

    ('$nombre','$correo','$telefono')";

    mysqli_query($conexion, $sql);

    header("Location: clientes.php");
    exit();
}

/* =========================
   LISTAR CLIENTES
========================= */

$clientes = mysqli_query(
    $conexion,
    "SELECT * FROM clientes ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Clientes - Golden Sport</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="css/clientes.css">

<script src="https://kit.fontawesome.com/9d1a86738f.js" crossorigin="anonymous"></script>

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

            <li class="active">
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

        <h2>Gestión de Clientes</h2>

        <p>
            Administra la información de tus clientes en el sistema.
        </p>

        <div class="alquileres-container">

            <!-- FORM -->

            <div class="card-form">

                <h3>NUEVO CLIENTE</h3>

                <form method="POST">

                    <label>Nombre completo</label>

                    <input
                    type="text"
                    name="nombre"
                    required>

                    <label>Correo electrónico</label>

                    <input
                    type="email"
                    name="correo"
                    required>

                    <label>Número de teléfono</label>

                    <input
                    type="tel"
                    name="telefono"
                    required>

                    <button
                    type="submit"
                    name="guardar"
                    class="btn-alquilar">

                        REGISTRAR CLIENTE

                    </button>

                </form>

            </div>

            <!-- TABLA -->

            <div class="card-tabla">

                <h3>LISTA DE CLIENTES</h3>

                <div class="tabla-header">

                    <span>ID</span>
                    <span>CLIENTE</span>
                    <span>CORREO</span>
                    <span>TELÉFONO</span>

                </div>

                <?php while($c = mysqli_fetch_assoc($clientes)){ ?>

                <div class="fila">

                    <span>
                        <?php echo $c['id']; ?>
                    </span>

                    <div class="cliente">
                        <i class="fa-regular fa-user"></i>

                        <?php echo $c['nombre']; ?>
                    </div>

                    <span>
                        <?php echo $c['correo']; ?>
                    </span>

                    <span>
                        <?php echo $c['telefono']; ?>
                    </span>

                </div>

                <?php } ?>

            </div>

        </div>

    </main>

</div>

<!-- FOOTER -->

<footer class="footer">
    <small>BoteroSystem © 2026</small>
</footer>

<script>

/* LOGOUT */

function logout(){

    window.location.href="logout.php";

}

/* SIDEBAR */

const btn=document.getElementById("menu-toggle");

const sidebar=document.getElementById("sidebar");

btn.addEventListener("click",()=>{

    sidebar.classList.toggle("active");

});

</script>

</body>
</html>