<?php
// Consulta interna para los mensajes de los visitantes
$resultado_mensajes = $conexion->query("SELECT * FROM mensajes_contacto ORDER BY fecha_envio DESC");
?>
<div class="tarjeta-informativa" style="overflow-x: auto;">
    <h3>2. 📨 Bandeja de Entrada: Información de Clientes (Contacto)</h3>
    <p class="parrafo" style="font-size: 13px; color: gray;">Listado de clientes que enviaron sus datos para solicitar informes especiales.</p>
    
    <table class="tabla-precios" style="margin-top: 15px; font-size: 14px;">
        <thead>
            <tr>
                <th>Nombre del Cliente</th>
                <th>Medios de Contacto</th>
                <th>Mensaje / Solicitud Especial</th>
                <th>Fecha de Envío</th>
                <th style="text-align: center;">Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($resultado_mensajes->rowCount() > 0): 
                    while($cliente = $resultado_mensajes->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($cliente['nombre']); ?></strong></td>
                        <td>
                            📧 <?php echo htmlspecialchars($cliente['correo']); ?><br>
                            📞 <?php echo htmlspecialchars($cliente['telefono']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($cliente['mensaje']); ?></td>
                        <td style="font-size: 12px; color: gray;"><?php echo $cliente['fecha_envio']; ?></td>
                        <td style="text-align: center;">
                            <a href="index.php?eliminar_mensaje=<?php echo $cliente['id']; ?>#dashboard" class="boton-salir" style="padding: 6px 12px; font-size: 12px; text-decoration: none; border-radius: 4px; display: inline-block;" onclick="return confirm('¿Eliminar permanentemente este mensaje?');">Eliminar</a>
                        </td>
                    </tr>
            <?php   endwhile; 
                  else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: gray; padding: 20px;">No se han recibido solicitudes o mensajes de clientes todavía.</td>
                    </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>