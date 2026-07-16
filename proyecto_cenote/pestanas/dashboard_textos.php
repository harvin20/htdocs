<?php
// pestanas/dashboard_textos.php
if(!isset($_SESSION['usuario_admin'])) { exit; }
?>

<div class="tarjeta-informativa" style="margin-top: 20px;">
    <h3>📝 1. Control de Textos e Información del Sitio</h3>
    <p class="parrafo" style="font-size: 14px; color: #666; margin-bottom: 15px;">
        Aquí puedes modificar cualquier bloque de texto o título que se muestra en las pestañas públicas de la web.
    </p>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px; font-size: 14px; text-align: left;">
        <thead>
            <tr style="background-color: teal; color: white;">
                <th style="padding: 10px; border: 1px solid #ddd;">Sección / Clave</th>
                <th style="padding: 10px; border: 1px solid #ddd;">Texto Actual</th>
                <th style="padding: 10px; border: 1px solid #ddd; text-align: center;">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Consultar todos los registros de la tabla contenidos_sitio
            $query_textos = $conexion->query("SELECT * FROM contenidos_sitio ORDER BY clave ASC");
            if($query_textos->rowCount() > 0):
                while($reg = $query_textos->fetch(PDO::FETCH_ASSOC)):
            ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding: 10px; font-weight: bold; color: teal; border: 1px solid #ddd;">
                        <?php echo htmlspecialchars($reg['clave']); ?>
                    </td>
                    <td style="padding: 10px; border: 1px solid #ddd; max-width: 400px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        <?php echo htmlspecialchars($reg['contenido']); ?>
                    </td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">
                        <a href="index.php?editar_clave=<?php echo urlencode($reg['clave']); ?>#dashboard" 
                           style="background-color: #28a745; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px;">
                           ✏️ Editar
                        </a>
                    </td>
                </tr>
            <?php 
                endwhile;
            else:
            ?>
                <tr>
                    <td colspan="3" style="padding: 15px; text-align: center; color: gray;">No hay registros en la tabla 'contenidos_sitio'.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <hr style="border: 0; border-top: 1px solid #eee; margin: 25px 0;">

    <h3>🖼️ 2. Actualizar Imagen de Portada (Inicio)</h3>
    <p class="parrafo" style="font-size: 14px; color: #666; margin-bottom: 15px;">
        Sube un archivo para reemplazar la imagen principal que se muestra en la pestaña de bienvenida.
    </p>
    
    <form action="index.php#dashboard" method="POST" enctype="multipart/form-data" style="background: #fdfdfd; padding: 15px; border: 1px solid #e0e0e0; border-radius: 6px;">
        <div class="grupo-entrada" style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Seleccionar nueva foto de Portada:</label>
            <input type="file" name="archivo_portada" required>
        </div>
        <button type="submit" name="cambiar_imagen_inicio" class="boton-ingresar" style="width: auto; padding: 10px 20px; background-color: #007bff;">
            🔄 Cambiar Imagen de Inicio
        </button>
    </form>
</div>