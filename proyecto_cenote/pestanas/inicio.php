<?php
// pestanas/inicio.php
// Este archivo es incluido por index.php, por lo que tiene acceso al array global $textos
?>
<section id="inicio" class="contenido-pestana activo">
    
    <!-- Título Dinámico de la Sección -->
    <h2 class="titulo-seccion" style="margin-bottom: 25px;">
        <?php echo htmlspecialchars($textos['titulo_inicio'] ?? 'Bienvenido a Chen Yuc ("El Cenote del Venado")'); ?>
    </h2>
    
    <!-- CONTENEDOR FLEXIBLE: Junta el texto y la imagen de forma horizontal -->
    <div class="bloque-presentacion" style="display: flex; gap: 30px; align-items: flex-start; flex-wrap: wrap;">
        
        <!-- Columna Izquierda: Texto Informativo -->
        <div class="columna-texto" style="flex: 1; min-width: 300px;">
            <p class="parrafo" style="line-height: 1.6; font-size: 16px; margin-top: 0; text-align: justify;">
                <?php echo nl2br(htmlspecialchars($textos['contenido_historia'] ?? 'Desciende a lo profundo del mundo maya en este cenote semi cerrado, con cavernas y formaciones que forman un pasadizo hasta las misteriosas aguas de este cenote, en las cuales podrás gozar de su frescura y su gran belleza en tonos azules.')); ?>
            </p>
        </div>

        <!-- Columna Derecha: Imagen de Portada más Chica -->
        <div class="columna-imagen" style="flex: 0 0 350px; min-width: 280px; text-align: center;">
            <img src="imagenes/cenote_principal.jpg" alt="Cenote Chen Yuc" 
                 style="width: 100%; height: auto; max-height: 650px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
        </div>

    </div>

</section>