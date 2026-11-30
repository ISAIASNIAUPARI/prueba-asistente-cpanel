<?php
require __DIR__ . '/includes/layout.php';
cabecera('Recuperar contraseña', 'ingresar.php');
?>
<div class="tarjeta formulario">
    <h1>Recuperar contraseña</h1>
    <p>Escribe el correo con el que te inscribiste. Recibirás un enlace válido por 30 minutos para crear una contraseña nueva de al menos 8 caracteres.</p>
    <p class="aviso-demo">Demostración: no escribas datos reales.</p>
    <form class="demo">
        <label>Correo<input type="email" autocomplete="off" placeholder="estudiante@ejemplo.com"></label>
        <button class="boton">Enviar enlace</button>
    </form>
    <p><a href="ingresar.php">← Volver a Ingresar</a></p>
</div>
<?php pie(); ?>
