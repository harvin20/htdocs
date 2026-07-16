<section id="login" class="contenido-pestana">
    <div class="contenedor-formulario-login">
        <div class="formulario-acceso">
            <h3 class="titulo-login">Acceso al Sistema</h3>
            <p class="subtitulo-login">Área administrativa del Cenote</p>
            <form action="procesar_login.php" method="POST">
                <div class="grupo-entrada">
                    <label for="usuario" class="etiqueta-campo">Usuario</label>
                    <input type="text" name="usuario" id="usuario" class="campo-texto" placeholder="Ej. admin_chenyuc" required>
                </div>
                <div class="grupo-entrada">
                    <label for="contrasena" class="etiqueta-campo">Contraseña</label>
                    <input type="password" name="contrasena" id="contrasena" class="campo-texto" placeholder="••••••••" required>
                </div>
                <button type="submit" class="boton-ingresar">Iniciar Sesión</button>
            </form>
            <div class="pie-login">
                <small>Próximamente se agregarán más módulos administrativos aquí.</small>
            </div>
        </div>
    </div>
</section>