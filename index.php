<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"

content="width=device-width,
user-scalable=no,
initial-scale=1.0,
maximum-scale=1.0,
minimum-scale=1.0">

<meta http-equiv="X-UA-Compatible"
content="IE=edge">

<title>GOLDEN SPORT</title>

<meta name="description"
content="Sistema de tickets para inventario">

<meta name="keywords"
content="Sistema, Tickets, Inventario">

<meta name="author"
content="Oscar Botero">

<link rel="shortcut icon"
href="img/icon.png">

<link rel="stylesheet"
href="css/default.css">

<link rel="stylesheet"
href="css/mediaquerys.css">

<script src="https://kit.fontawesome.com/9d1a86738f.js"
crossorigin="anonymous"></script>

</head>

<body>

<header>

<img
class="logo"
src="img/GOLDEN_SPORT-removebg-preview.png"
alt="Inicio">

</header>

<main class="main">

<form

action="guardar.php"

method="POST"

class="form-login"

id="loginForm">

<img

class="logoLOGIN"

src="img/RAYO-removebg-preview.png"

alt="Logo de Golden Sport">

<h1>INICIA SESIÓN</h1>

<p>
Ingresa tus datos para acceder
</p>

<input

type="email"

class="input-login"

name="correo"

placeholder="Correo electrónico"

maxlength="50"

minlength="5"

required>

<input

type="password"

class="input-login"

name="password"

placeholder="Contraseña"

maxlength="25"

minlength="8"

required>

<div class="remember">

<input
type="checkbox"

id="remember"

name="remember">

<label for="remember">
Mantener la sesión iniciada
</label>

</div>

<button

type="submit"

name="ingresar"

class="btn-enviar">

INICIA SESIÓN

</button>

<div class="ExtraLinks">

<a href="recuperarcontra.php">

¿Olvidaste tu contraseña?

</a>

<p>

¿No tienes cuenta?

<a href="registrarse.php">

Regístrate

</a>

</p>

</div>

</form>

</main>

<footer>

<small>
BoteroSystem &copy; 2026
</small>

</footer>

</body>
</html>