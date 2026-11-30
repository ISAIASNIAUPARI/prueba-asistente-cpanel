<?php
require __DIR__ . '/includes/layout.php';
$datos = require __DIR__ . '/includes/datos.php';
$tab = ($_GET['tab'] ?? '') === 'seguridad' ? 'seguridad' : 'datos';
cabecera('Mi perfil', 'perfil.php');
?>
<h1>Mi perfil</h1>
<?php pestanas(['datos' => 'Mis datos', 'seguridad' => 'Seguridad'], $tab, 'perfil.php?'); ?>

<div class="tarjeta formulario">
<?php if ($tab === 'datos'): ?>
    <form class="demo">
        <label>Nombre completo<input type="text" value="<?= e($datos['estudiante']['nombre']) ?>"></label>
        <label>Correo (no se puede cambiar)<input type="email" value="<?= e($datos['estudiante']['correo']) ?>" readonly></label>
        <label id="cambiar-foto" class="boton secundario">Cambiar foto<input type="file" hidden></label>
        <button id="guardar-datos" class="boton">Guardar cambios</button>
    </form>
<?php else: ?>
    <form class="demo">
        <label>Contraseña actual<input type="password" autocomplete="off"></label>
        <label>Nueva contraseña (mínimo 8 caracteres)<input type="password" autocomplete="new-password"></label>
        <button id="cambiar-clave" class="boton">Cambiar contraseña</button>
    </form>
<?php endif; ?>
</div>
<?php pie(); ?>
