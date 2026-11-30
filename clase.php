<?php
require __DIR__ . '/includes/layout.php';
$datos = require __DIR__ . '/includes/datos.php';

$clave = isset($_GET['c']) && is_string($_GET['c']) ? $_GET['c'] : '';
if (!isset($datos['cursos'][$clave]['video'])) {
    header('Location: cursos.php');
    exit;
}
$curso = $datos['cursos'][$clave];
$video = $curso['video'];

cabecera($video['titulo'], 'cursos.php');
?>
<p><a href="curso.php?c=<?= e($clave) ?>">← <?= e($curso['nombre']) ?></a></p>
<h1><?= e($video['titulo']) ?></h1>
<p>Módulo en video · <?= (int) $video['minutos'] ?> minutos</p>
<div class="tarjeta">
    <video class="reproductor" controls playsinline preload="metadata" poster="<?= e($video['portada']) ?>"
           onerror="document.getElementById('fallo-video').hidden = false">
        <source src="<?= e($video['archivo']) ?>" type="video/mp4"
                onerror="document.getElementById('fallo-video').hidden = false">
        Tu navegador no puede reproducir este video.
    </video>
    <p id="fallo-video" class="error-video" hidden>No se pudo cargar el video. Recarga la página.</p>
</div>
<p><a href="multimedia.php">Ver la galería de prueba →</a></p>
<?php pie(); ?>
