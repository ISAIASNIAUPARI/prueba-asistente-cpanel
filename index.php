<?php
require __DIR__ . '/includes/layout.php';
$datos = require __DIR__ . '/includes/datos.php';
cabecera('Inicio', 'index.php');
?>
<section class="portada">
    <h1>Hola, <?= e($datos['estudiante']['nombre']) ?></h1>
    <p>Este es tu espacio de estudio. Entra a tus cursos o revisa tus notas.</p>
    <p>
        <a class="boton" href="cursos.php">Ir a mis cursos</a>
        <a class="boton secundario" href="notas.php">Ver mis notas</a>
    </p>
</section>

<h2>Avisos</h2>
<?php foreach ($datos['avisos'] as $aviso): ?>
    <article class="tarjeta">
        <h3><?= e($aviso['titulo']) ?></h3>
        <p><?= e($aviso['texto']) ?></p>
    </article>
<?php endforeach; ?>
<?php pie(); ?>
