<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña - Golden Sport</title>

    <link rel="stylesheet" href="css/mediaquerys.css">
    <link rel="stylesheet" href="css/default.css">

    <link rel="shortcut icon" href="img/icon.png">
</head>

<body>
    <header>
        <img class="logo" src="img/GOLDEN_SPORT-removebg-preview.png" alt="Inicio">
    </header>

    <main>
        <div class="form-login">

            <form action="#" method="POST" class="form-login">
                <img class="logoLOGIN" src="img/RAYO-removebg-preview.png" alt="Logo de Golden Sport">
                <h1>RECUPERAR CONTRASEÑA</h1>
                <p>Ingresa tu correo para recuperar tu cuenta</p>

                <!-- SOLO EMAIL -->
                <input class="input-login"type="email" name="email" placeholder="Correo electrónico" maxlength="50" minlength="5" title="Introduce tu correo electrónico" pattern="[a-zA-Z0-9]+([.][a-zA-Z0-9_]+)@[a-zA-Z0-9]+([.][a-zA-Z0-9_]+)[.][a-zA-Z]{1,5}" required>

                <!-- BOTÓN -->
                <input class="btn-enviar" type="submit" value="ENVIAR">

                <!-- LINK -->
                <div class="ExtraLinks">
                    <p>¿Recordaste tu contraseña? <a href="index.html">Inicia sesión</a></p>
                </div>

            </form>

        </div>
    </main>

    <footer>
        <small>BoteroSystem &copy; 2026 </small> 
    </footer>

</body>
</html>