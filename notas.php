<?php
require __DIR__ . '/includes/layout.php';
$datos = require __DIR__ . '/includes/datos.php';
cabecera('Notas', 'notas.php');
?>
<h1>Mis notas</h1>
<p>Calificaciones sobre 10. El promedio se calcula automáticamente.</p>
<div id="tabla-notas" class="tarjeta tabla">
    <table>
        <thead>
            <tr><th>Curso</th><th>Tarea</th><th>Examen</th><th>Promedio</th></tr>
        </thead>
        <tbody>
            <?php foreach ($datos['cursos'] as $curso): ?>
                <tr>
                    <td><?= e($curso['nombre']) ?></td>
                    <td><?= number_format($curso['nota_tarea'], 1) ?></td>
                    <td><?= number_format($curso['nota_examen'], 1) ?></td>
                    <td><strong><?= number_format(($curso['nota_tarea'] + $curso['nota_examen']) / 2, 2) ?></strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<p><small>Las notas solo se pueden consultar. Si tienes un reclamo, escribe a <a href="soporte.php">soporte</a>.</small></p>
<?php pie(); ?>
