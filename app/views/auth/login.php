<section class="acceso">
    <div class="acceso-tarjeta">
        <a class="marca" href="<?= e(url('home')) ?>">
            <img class="marca-logo" src="<?= e(asset('img/logo.png')) ?>" alt="Escuela Juridica">
            <span class="marca-texto"><strong>Matricula EJ Asistida</strong><small>Acceso administrativo</small></span>
        </a>

        <h1>Iniciar sesion</h1>
        <p class="texto-apoyo">Area exclusiva del personal de la Escuela Juridica.</p>

        <form class="formulario" method="post" action="<?= e(url('login')) ?>">
            <?= csrf_campo() ?>
            <div class="campo">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" required autocomplete="username" autofocus>
            </div>
            <div class="campo">
                <label for="password">Contrasena</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <button class="boton boton-primario boton-ancho" type="submit">Ingresar</button>
        </form>

        <p class="nota">
            Los estudiantes no necesitan iniciar sesion: pueden matricularse y consultar su estado
            con el <a href="<?= e(url('seguimiento')) ?>">codigo de matricula</a>.
        </p>
        <p style="margin-top: 14px; text-align: center;">
            <a class="enlace-fuerte" href="<?= e(url('home')) ?>">&larr; Volver a la pagina de inicio</a>
        </p>
    </div>
</section>
