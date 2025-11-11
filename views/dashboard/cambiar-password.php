<?php include_once __DIR__ . '/header-dashboard.php'; ?>

<div class="contenedor-sm">
    <?php include_once __DIR__ . '/../templates/alertas.php';?>

    <a href="/perfil" class="enlace">Volver</a>

    <form class="formulario" method="POST" action="/cambiar-password">
        
        <div class="campo">
            <label for="password_actual">Password Actual:</label>
            <input 
                type="password" 
                id="password_actual" 
                name="password_actual"
                placeholder="Password Actual"
            />
        </div>

        <div class="campo">
            <label for="password_nuevo">Password Nuevo:</label>
            <input 
                type="password" 
                id="password_nuevo"
                name="password_nuevo"
                placeholder="Ingresa tu nuevo password"
            />
        </div>

        <input type="submit" value="Guardar Cambios"/>

    </form>
</div>

<?php include_once __DIR__ . '/footer-dashboard.php'; ?>