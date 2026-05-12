<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Golden Sport</title>
    <link rel="stylesheet" href="css/mediaquerys.css">
    <link rel="stylesheet" href="css/default.css">

    <!-- Icono -->
    <link rel="shortcut icon" href="img/icon.png">
</head>

<body>
    <header>
        <img class="logo" src="img/GOLDEN_SPORT-removebg-preview.png" alt="Inicio">
    </header>
    <!-- LOGO -->

    <main>
        <div class="card">

            <form action="#" method="POST" class="form-login" id="registerForm">
                <img class="logoLOGIN" src="img/RAYO-removebg-preview.png" alt="Logo de Golden Sport">
                <h1>REGÍSTRATE</h1>
                <p>Ingresa tus datos para crear tu cuenta</p>

                <!-- NOMBRE -->
                <input class="input-login"type="text" placeholder="Nombre completo" maxlength="50" minlength="2" title="Introduce tu nombre completo" required>
                <!-- SOLO EMAIL Y CONTRASEÑA -->
                <input class="input-login"type="email" name="email" placeholder="Correo electrónico" maxlength="50" minlength="5" title="Introduce tu correo electrónico" pattern="[a-zA-Z0-9]+([.][a-zA-Z0-9_]+)@[a-zA-Z0-9]+([.][a-zA-Z0-9_]+)[.][a-zA-Z]{1,5}" required>
                <input class="input-login"type="password" placeholder="Contraseña" maxlength="25" minlength="8" title="Introduce tu contraseña" pattern="{8,25}" required>

                <!-- CONFIRMAR CONTRASEÑA -->
                <input class="input-login"type="password" placeholder="Confirmar contraseña" maxlength="25" minlength="8" title="Introduce tu contraseña" pattern="{8,25}" required>

                <!-- BOTÓN -->
                <input class="btn-enviar" type="submit" value="ENVIAR">

                <!-- LINKS -->
                <div class="ExtraLinks">
                    <p>¿Ya tienes cuenta? <a href="index.php">Inicia sesión</a></p>
                </div>

            </form>

        </div>
    </main>

<!-- FOOTER -->
    <footer>
        <small>BoteroSystem &copy; 2026 </small> 
    </footer>
</body>
</html>