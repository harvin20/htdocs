<?php
// pestanas/galeria.php
// Este archivo es incluido por index.php, por lo que hereda la conexión a la BD y la sesión.
?>
<section id="galeria" class="contenido-pestana">
    <h2 class="titulo-seccion">Galería Fotográfica</h2>
    <p class="parrafo">Disfruta de las mejores capturas de las aguas cristalinas y la naturaleza del Cenote Chen Yuc.</p>

    <?php if (isset($_SESSION['usuario_admin'])): ?>
        <div class="tarjeta-informativa" style="background-color: #f2f9f9; border: 2px solid teal; padding: 20px; border-radius: 8px; margin: 25px 0;">
            <h3 style="color: teal; margin-top: 0;">📸 Panel de Gestión: Subir Nueva Foto a la Galería</h3>
            
            <form action="index.php#galeria" method="POST" enctype="multipart/form-data" style="margin-top: 15px;">
                <div class="grupo-entrada" style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Seleccionar Archivo de Imagen:</label>
                    <input type="file" name="archivo_imagen" required>
                </div>
                
                <div class="grupo-entrada" style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Descripción en Español:</label>
                    <input type="text" name="descripcion_es" class="campo-texto" placeholder="Ej: Vista desde la plataforma de salto" required style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>

                <div class="grupo-entrada" style="margin-bottom: 15px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Descripción en Inglés (Optional):</label>
                    <input type="text" name="descripcion_en" class="campo-texto" placeholder="Ej: View from the jumping platform" required style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>

                <button type="submit" name="registrar_galeria" class="boton-ingresar" style="background-color: teal; width: auto; padding: 10px 20px;">
                    🚀 Subir e Importar Foto
                </button>
            </form>
        </div>
    <?php endif; ?>

    <div class="cuadrícula-galeria" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 25px;">
        <?php
        $galeria_query = $conexion->query("SELECT * FROM galeria ORDER BY id DESC");
        if ($galeria_query->rowCount() > 0):
            while ($foto = $galeria_query->fetch(PDO::FETCH_ASSOC)): 
        ?>
                <div class="tarjeta-foto" style="background: #fff; padding: 12px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); display: flex; flex-direction: column; justify-content: space-between; border: 1px solid #eee;">
                    <div>
                        <img src="<?php echo htmlspecialchars($foto['ruta_imagen']); ?>" alt="Cenote" style="width: 100%; height: 200px; object-fit: cover; border-radius: 6px;">
                        <p style="margin-top: 8px; font-size: 13px; color: #555; line-height: 1.4; font-family: sans-serif;">
                            <strong>ES:</strong> <?php echo htmlspecialchars($foto['descripcion_es']); ?><br>
                            <strong>EN:</strong> <?php echo htmlspecialchars($foto['descripcion_en']); ?>
                        </p>
                    </div>

                    <?php if (isset($_SESSION['usuario_admin'])): ?>
                        <div style="margin-top: 12px; border-top: 1px dashed #ddd; padding-top: 10px; text-align: right;">
                            <a href="index.php?eliminar_foto=<?php echo $foto['id']; ?>" 
                               onclick="return confirm('¿Estás seguro de que deseas eliminar esta fotografía de forma permanente?');"
                               style="background-color: #dc3545; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 12px; display: inline-block;">
                               🗑️ Eliminar Imagen
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
        <?php 
            endwhile; 
        else: 
        ?>
            <p class="parrafo" style="grid-column: 1/-1; text-align: center; color: gray; padding: 40px 0;">No hay imágenes cargadas en la galería actualmente.</p>
        <?php endif; ?>
    </div>
</section>