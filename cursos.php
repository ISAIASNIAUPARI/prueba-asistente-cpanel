<?php
require __DIR__ . '/includes/layout.php';
$datos = require __DIR__ . '/includes/datos.php';
cabecera('Mis cursos', 'cursos.php');
?>
<h1>Mis cursos</h1>
<p>Abre un curso para ver sus lecciones y entregar tus tareas.</p>
<div class="rejilla">
    <?php foreach ($datos['cursos'] as $clave => $curso): ?>
        <article class="tarjeta">
            <h3><?= e($curso['nombre']) ?></h3>
            <div class="avance"><span style="width: <?= (int) $curso['avance'] ?>%"></span></div>
            <small><?= (int) $curso['avance'] ?>% completado · <?= count($curso['lecciones']) ?> lecciones</small>
            <p><a id="abrir-<?= e($clave) ?>" class="boton" href="curso.php?c=<?= e($clave) ?>">Abrir curso</a></p>
        </article>
    <?php endforeach; ?>
</div>
<?php pie(); ?>
