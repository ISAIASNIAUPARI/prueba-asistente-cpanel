<?php
require __DIR__ . '/includes/layout.php';
cabecera('Ingresar', 'ingresar.php');
?>
<div class="tarjeta formulario">
    <h1>Ingresar</h1>
    <p class="aviso-demo">Demostración: no escribas datos reales.</p>
    <form class="demo">
        <label>Correo<input type="email" autocomplete="off" placeholder="estudiante@ejemplo.com"></label>
        <label>Contraseña<input type="password" autocomplete="off"></label>
        <button class="boton">Ingresar</button>
    </form>
    <p><a id="olvide" href="recuperar.php">¿Olvidaste tu contraseña?</a></p>
</div>
<?php pie(); ?>
