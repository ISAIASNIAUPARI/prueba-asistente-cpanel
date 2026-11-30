<?php
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

/** Pestañas de una sección: [clave => nombre]. */
function pestanas(array $opciones, string $actual, string $base): void
{
    echo '<div class="pestanas">';
    foreach ($opciones as $clave => $nombre) {
        $clase = $clave === $actual ? ' class="activo" aria-current="page"' : '';
        echo '<a id="tab-' . e($clave) . '" href="' . e($base . 'tab=' . $clave) . '"' . $clase . '>' . e($nombre) . '</a>';
    }
    echo '</div>';
}

function cabecera(string $titulo, string $activo): void
{
    $menu = [
        'index.php'  => 'Inicio',
        'cursos.php' => 'Mis cursos',
        'notas.php'  => 'Notas',
        'perfil.php' => 'Mi perfil',
    ];
    ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> · Aula Demo</title>
    <link rel="stylesheet" href="assets/estilos.css?v=3">
</head>
<body>
<header class="barra">
    <a class="marca" href="index.php">Aula Demo · Git</a>
    <nav>
        <?php foreach ($menu as $archivo => $nombre): ?>
            <a id="menu-<?= e(basename($archivo, '.php')) ?>" href="<?= e($archivo) ?>"<?= $archivo === $activo ? ' class="activo" aria-current="page"' : '' ?>><?= e($nombre) ?></a>
        <?php endforeach; ?>
        <a id="btn-ingresar" class="ingresar" href="ingresar.php">Ingresar</a>
    </nav>
</header>
<main>
    <?php
}

function pie(): void
{
    ?>
</main>
<footer>Sitio de prueba · datos ficticios · <a href="soporte.php">Soporte</a></footer>
<script src="assets/demo.js?v=3" defer></script>
<script src="assets/chat.js?v=5" defer
        data-endpoint="api/asistente.php"
        data-media="assets/ayuda/"
        data-sitio="https://brisaesteticaintegral.com/"
        data-nombre="Nova · Asistente del aula"
        data-saludo="¡Hola! Soy Nova 👋 Pregúntame dónde encontrar algo en el aula."></script>
</body>
</html>
    <?php
}
