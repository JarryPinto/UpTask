<div class="contenedor olvide">
    
    <?php include_once __DIR__ . '/../templates/nombre-sitio.php'; ?>

    <div class="contenedor-sm">
        <p class="descripcion-pagina">Recuperar tu Password</p>

        <?php include_once __DIR__ . '/../templates/alertas.php'; ?>

        <form class="formulario" method="POST" action="/olvide" novalidate>
            <div class="campo">
                <label for="email">Email:</label>
                <input 
                    type="email"
                    id="email"
                    placeholder="Ingresa tu Email"
                    name="email"
                    autocomplete="off"
                />
            </div>

            <input type="submit" class="boton" value="Enviar Instrucciones">
        </form>

        <div class="acciones">
            <a href="/">¿Ya tienes cuenta? Iniciar Sesión</a>
            <a href="/crear">¿Aún no tienes cuenta? Obtener una</a>
        </div>
    </div> <!-- contenedor-sm -->
</div> <!-- contenedor -->