<?php
    require 'includes/funciones.php';

    $nombre = 'header';
    incluirTemplate($nombre);
?>
    <main class="contenedor seccion">
        <h2>Casas y Depas en Venta</h2>
        <?php
            $limite = 10;
            require 'includes/templates/anuncios.php';
        ?>    
    </main>

<?php
    include 'includes/templates/footer.php';
?>