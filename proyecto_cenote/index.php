<?php
ob_start(); // Previene el error "headers already sent" guardando la salida en búfer
session_start();
include 'conexion.php';

// Cargar todos los textos dinámicos del sitio en un array global
$textos = [];
$consulta_textos = $conexion->query("SELECT clave, contenido FROM contenidos_sitio");
while ($fila = $consulta_textos->fetch(PDO::FETCH_ASSOC)) {
    $textos[$fila['clave']] = $fila['contenido'];
}

// ========================================================
// BLOQUE DE PROCESAMIENTO GLOBAL (ANTES DE CUALQUIER HTML)
// ========================================================

// 1. Procesador del formulario de contacto público
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enviar_contacto'])) {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $mensaje = $_POST['mensaje'];

    $insertar_mensaje = $conexion->prepare("INSERT INTO mensajes_contacto (nombre, correo, telefono, mensaje) VALUES (?, ?, ?, ?)");
    $insertar_mensaje->execute([$nombre, $correo, $telefono, $mensaje]);
    
    header("Location: index.php#guia");
    exit();
}

// 2. Actualizar textos desde la tabla del Dashboard
if (isset($_POST['guardar_cambio_texto']) && isset($_SESSION['usuario_admin'])) {
    $clave_update = $_POST['clave_contenido'];
    $nuevo_contenido = $_POST['nuevo_contenido'];
    
    $consulta_update = $conexion->prepare("UPDATE contenidos_sitio SET contenido = ? WHERE clave = ?");
    $consulta_update->execute([$nuevo_contenido, $clave_update]);
    
    header("Location: index.php#dashboard");
    exit();
}

// 3. Subir imagen real desde el Dashboard a la Galería Dinámica
if (isset($_POST['registrar_galeria']) && isset($_SESSION['usuario_admin'])) {
    $desc_es = $_POST['descripcion_es'];
    $desc_en = $_POST['descripcion_en'];
    
    if (isset($_FILES['archivo_imagen']) && $_FILES['archivo_imagen']['error'] == 0) {
        $nombre_archivo = time() . "_" . basename($_FILES['archivo_imagen']['name']);
        $ruta_destino = "imagenes/" . $nombre_archivo;
        
        if (move_uploaded_file($_FILES['archivo_imagen']['tmp_name'], $ruta_destino)) {
            $insercion = $conexion->prepare("INSERT INTO galeria (ruta_imagen, descripcion_es, descripcion_en) VALUES (?, ?, ?)");
            $insercion->execute([$ruta_destino, $desc_es, $desc_en]);
        }
    }
    header("Location: index.php#dashboard");
    exit();
}

// 3.5 Cambiar la imagen fija de presentación de la pestaña Inicio (Corrige la foto rota)
if (isset($_POST['cambiar_imagen_inicio']) && isset($_SESSION['usuario_admin'])) {
    if (isset($_FILES['archivo_portada']) && $_FILES['archivo_portada']['error'] == 0) {
        
        $ruta_destino = "imagenes/cenote_principal.jpg";
        
        if (!file_exists('imagenes')) {
            mkdir('imagenes', 0777, true);
        }
        
        // Mueve la foto reemplazando la rota anterior
        move_uploaded_file($_FILES['archivo_portada']['tmp_name'], $ruta_destino);
    }
    header("Location: index.php#dashboard");
    exit();
}

// 4. Eliminar mensaje desde el Dashboard
if (isset($_GET['eliminar_mensaje']) && isset($_SESSION['usuario_admin'])) {
    $id_eliminar = $_GET['eliminar_mensaje'];
    $eliminacion = $conexion->prepare("DELETE FROM mensajes_contacto WHERE id = ?");
    $eliminacion->execute([$id_eliminar]);
    
    header("Location: index.php#dashboard");
    exit();
}

// 5. Eliminar foto desde el Dashboard
if (isset($_GET['eliminar_foto']) && isset($_SESSION['usuario_admin'])) {
    $id_foto = $_GET['eliminar_foto'];
    
    $buscar_ruta = $conexion->prepare("SELECT ruta_imagen FROM galeria WHERE id = ?");
    $buscar_ruta->execute([$id_foto]);
    $foto_data = $buscar_ruta->fetch(PDO::FETCH_ASSOC);
    
    if ($foto_data && file_exists($foto_data['ruta_imagen'])) {
        unlink($foto_data['ruta_imagen']); 
    }

    $borrar_foto = $conexion->prepare("DELETE FROM galeria WHERE id = ?");
    $borrar_foto->execute([$id_foto]);
    
    header("Location: index.php#dashboard");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cenote Chen Yuc - Sitio Oficial</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

    <header class="encabezado">
        <nav class="barra-navegacion">
            <div class="logotipo">Cenote Chen Yuc</div>
            <div class="pestanas">
                <a href="#inicio" class="boton-pestana activo">Inicio e Historia</a>
                <a href="#galeria" class="boton-pestana">Galería</a> 
                <a href="#servicios" class="boton-pestana">Servicios y Precios</a>
                <a href="#guia" class="boton-pestana">Guía y Transporte</a>
                <a href="#reglamento" class="boton-pestana">Reglamento Ecológico</a>
                <?php if(isset($_SESSION['usuario_admin'])): ?>
                    <a href="#dashboard" class="boton-pestana">Dashboard</a>
                    <a href="salir.php" class="boton-pestana boton-salir">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="#login" class="boton-pestana">Login</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <div class="contenedor-principal">
        <main class="area-contenido">
            <?php 
                include 'pestanas/inicio.php'; 
                include 'pestanas/galeria.php'; 
                include 'pestanas/servicios.php'; 
                include 'pestanas/guia.php'; 
                include 'pestanas/reglamento.php'; 
                
                if(isset($_SESSION['usuario_admin'])) {
                    include 'pestanas/dashboard.php';
                } else {
                    include 'pestanas/login.php'; 
                }
            ?>
        </main>
    </div>

    <div class="redes-sociales-flotantes">
        <a href="https://facebook.com" target="_blank"><img src="imagenes/Facebook_Logo_(2019).png" alt="Facebook"></a>
        <a href="https://instagram.com" target="_blank"><img src="imagenes/instagram.jpg" alt="Instagram"></a>
    </div>

    <script>
        const botones = document.querySelectorAll('.boton-pestana');
        const contenidos = document.querySelectorAll('.contenido-pestana');

        function activarPestana(hash) {
            if(!hash || hash === 'salir.php' || hash === '#') return;
            
            const botonActivo = document.querySelector(`.boton-pestana[href="${hash}"]`);
            const contenidoActivo = document.querySelector(hash);

            if(botonActivo && contenidoActivo) {
                botones.forEach(b => b.classList.remove('activo'));
                contenidos.forEach(c => c.classList.remove('activo'));

                botonActivo.classList.add('activo');
                contenidoActivo.classList.add('activo');
            }
        }

        botones.forEach((boton) => {
            boton.addEventListener('click', (e) => {
                const destino = boton.getAttribute('href');
                if(destino === 'salir.php') return;
                
                e.preventDefault();
                window.location.hash = destino;
                activarPestana(destino);
            });
        });

        window.addEventListener('load', () => {
            if(window.location.hash) {
                activarPestana(window.location.hash);
            } else {
                activarPestana('#inicio');
            }
        });
    </script>
</body>
</html>
<?php 
ob_end_flush(); 
?>