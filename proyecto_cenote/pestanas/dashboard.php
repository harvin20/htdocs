<?php
if(!isset($_SESSION['usuario_admin'])) { 
    exit("<p class='parrafo' style='padding:20px;'>Acceso denegado. Por favor inicia sesión.</p>"); 
}
?>
<section id="dashboard" class="contenido-pestana">
    <h2 class="titulo-seccion">Panel de Control Administrativo</h2>
    <p class="texto-destacado">Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['usuario_admin']); ?></strong>.</p>

    <?php if (isset($_GET['editar_clave'])): 
        $clave_a_editar = $_GET['editar_clave'];
        $buscar_info = $conexion->prepare("SELECT * FROM contenidos_sitio WHERE clave = ?");
        $buscar_info->execute([$clave_a_editar]);
        $registro_editable = $buscar_info->fetch(PDO::FETCH_ASSOC);
        if ($registro_editable):
    ?>
        <div class="tarjeta-informativa" style="border: 2px solid teal; background-color: #f2f9f9; margin-bottom: 25px;">
            <h3>✏️ Modificar Campo: <span style="color: teal;"><?php echo htmlspecialchars($registro_editable['clave']); ?></span></h3>
            <form action="index.php#dashboard" method="POST" style="margin-top: 15px;">
                <input type="hidden" name="clave_contenido" value="<?php echo htmlspecialchars($registro_editable['clave']); ?>">
                <div class="grupo-entrada">
                    <label>Contenido del Campo / Texto visible en el Sitio:</label>
                    <textarea name="nuevo_contenido" class="campo-texto" rows="4" required><?php echo htmlspecialchars($registro_editable['contenido']); ?></textarea>
                </div>
                <div style="display: flex; gap: 10px; margin-top: 10px;">
                    <button type="submit" name="guardar_cambio_texto" class="boton-ingresar" style="background-color: teal; width: auto; padding: 10px 20px;">Guardar Cambios</button>
                    <a href="index.php#dashboard" class="boton-pestana boton-salir" style="text-decoration: none; text-align: center; line-height: 20px;">Cancelar</a>
                </div>
            </form>
        </div>
    <?php endif; endif; ?>

    <div class="bloque-dashboard-modulos">
        <?php include 'pestanas/dashboard_textos.php'; ?>
        <hr style="margin: 30px 0; border: 0; border-top: 2px dashed #ccc;">
        <?php include 'pestanas/dashboard_clientes.php'; ?>
    </div>
</section>