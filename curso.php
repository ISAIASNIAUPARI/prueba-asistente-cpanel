<?php
require __DIR__ . '/includes/layout.php';
$datos = require __DIR__ . '/includes/datos.php';

$clave = isset($_GET['c']) && is_string($_GET['c']) ? $_GET['c'] : '';
if (!array_key_exists($clave, $datos['cursos'])) {
    header('Location: cursos.php');
    exit;
}
$curso = $datos['cursos'][$clave];
$tab = ($_GET['tab'] ?? '') === 'tareas' ? 'tareas' : 'lecciones';

cabecera($curso['nombre'], 'cursos.php');
?>
<p><a href="cursos.php">← Mis cursos</a></p>
<h1><?= e($curso['nombre']) ?></h1>
<?php pestanas(['lecciones' => 'Lecciones', 'tareas' => 'Tareas'], $tab, 'curso.php?c=' . $clave . '&'); ?>

<?php if ($tab === 'lecciones'): ?>
    <?php if (isset($curso['video'])): ?>
        <article class="tarjeta fila">
            <span><strong>Módulo en video:</strong> <?= e($curso['video']['titulo']) ?> (<?= (int) $curso['video']['minutos'] ?> min)</span>
            <a class="boton" href="clase.php?c=<?= e($clave) ?>">Ver clase</a>
        </article>
    <?php endif; ?>
    <?php foreach ($curso['lecciones'] as $numero => $leccion): ?>
        <article class="tarjeta fila">
            <span><strong><?= $numero + 1 ?>.</strong> <?= e($leccion) ?></span>
            <form class="demo"><button class="boton secundario">Marcar como completada</button></form>
        </article>
    <?php endforeach; ?>
<?php else: ?>
    <article class="tarjeta">
        <h3><?= e($curso['tarea']) ?></h3>
        <p>Formatos permitidos: PDF, DOCX, XLSX o JPG, hasta 20 MB. La calificación aparece en el menú Notas en un máximo de 5 días hábiles.</p>
        <form class="demo">
            <label id="subir-archivo" class="boton secundario">Subir archivo<input type="file" hidden></label>
            <button id="enviar-tarea" class="boton">Enviar tarea</button>
        </form>
    </article>
<?php endif; ?>
<?php pie(); ?>
