<?php
require __DIR__ . '/includes/layout.php';

// Página de prueba: imágenes y videos de ejemplo de distintos negocios.
$videos = []; // en esta copia (repositorio público) el video se prueba en la clase
$imagenes = [
    'Plato del restaurante' => 'restaurante-plato-medallones.webp',
    'Bebidas' => 'restaurante-bebidas-jugos-variados.webp',
    'Salón de estética' => 'estetica-salon.webp',
    'Gimnasio' => 'gimnasio-local.webp',
];

cabecera('Galería de prueba', 'multimedia.php');
?>
<h1>Galería de prueba</h1>
<p>Para comprobar que las imágenes se ven y que los videos se reproducen con sonido.</p>

<?php if ($videos): ?>
<h2>Videos</h2>
<div class="rejilla">
    <?php foreach ($videos as $titulo => $archivo): ?>
        <article class="tarjeta">
            <h3><?= e($titulo) ?></h3>
            <video class="reproductor vertical" controls playsinline preload="metadata"
                   src="assets/media/galeria/<?= e($archivo) ?>#t=0.1"></video>
        </article>
    <?php endforeach; ?>
</div>

<?php endif; ?>

<h2>Imágenes</h2>
<div class="galeria">
    <?php foreach ($imagenes as $titulo => $archivo): ?>
        <figure>
            <a href="assets/media/galeria/<?= e($archivo) ?>" target="_blank" rel="noopener">
                <img src="assets/media/galeria/<?= e($archivo) ?>" alt="<?= e($titulo) ?>" loading="lazy">
            </a>
            <figcaption><?= e($titulo) ?></figcaption>
        </figure>
    <?php endforeach; ?>
</div>
<script>
// Al reproducir un video se pausan los demás, para que no suenen a la vez.
document.addEventListener('play', function (ev) {
    document.querySelectorAll('video').forEach(function (v) { if (v !== ev.target) v.pause(); });
}, true);
</script>
<?php pie(); ?>
