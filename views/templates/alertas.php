<?php
    foreach($alertas as $key => $alerta): //Para acceder al arreglo de alertas, con la llave de error que la renombramos alerta
        foreach ($alerta as $mensaje): //Ya estando dentro de las alertas de error accedemos a cada posicion
?>

            <div class="alerta <?php echo $key; ?>">
                <?php echo $mensaje; ?>
            </div>

<?php
        endforeach;
    endforeach;
?>