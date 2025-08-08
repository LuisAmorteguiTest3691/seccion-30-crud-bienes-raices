<?php
    require '../includes/funciones.php';
    require '../includes/config/database.php';
  
    $db = conexionDB();

    if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {
        $id = $_POST['id'];
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ( $id ) {
            $queryNombreImagen = "SELECT imagen FROM propiedades WHERE id = '{$id}'";
            $consultaNombreImagen = mysqli_query($db, $queryNombreImagen);
            $resultadoNombreImagen = mysqli_fetch_assoc($consultaNombreImagen);
            
            unlink('../imagenes/' . $resultadoNombreImagen['imagen']);

            $queryEliminarPropiedad = "DELETE FROM propiedades WHERE id = '{$id}'";
            $eliminarPrpiedad = mysqli_query($db, $queryEliminarPropiedad);

            if ( $eliminarPrpiedad ) {
                header('Locarion: /admin?resultado=3');
            }
        }

        
    }

    $query = "SELECT * FROM propiedades";

    $propiedades = mysqli_query($db,$query);

    $mensajePropiedadCreada = $_GET['resultado'] ?? null;

    $nombre = 'header';
    incluirTemplate($nombre);
?>

    <main class="contenedor seccion">
        <h1>Principal</h1>
        <?php if ( $mensajePropiedadCreada === '1' ): ?>
            <p class="alerta exito">Propiedad Creada con Exito</p>
        <?php elseif ( $mensajePropiedadCreada === '2' ): ?>
            <p class="alerta exito">Propiedad Actualizada con Exito</p>
        <?php elseif ( $mensajePropiedadCreada === '3' ):?>
            <P class="alerta exito">Propiedad Eliminada con Exito</P>
        <?php endif; ?>
        <a href="/admin/propiedades/crear.php" class="boton boton-verde">Crear</a>

        <table class="propiedades">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Titulo</th>
                    <th>Imagen</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($propiedad = mysqli_fetch_assoc($propiedades)): ?>
                    <tr>
                        <td><?php echo $propiedad['id']; ?></td>
                        <td><?php echo $propiedad['titulo']; ?></td>
                        <td>
                            <img src="imagenes/<?php echo $propiedad['imagen']; ?>" alt="Imagen" class="imagen-tabla">
                        </td>
                        <td>$ <?php echo $propiedad['precio']; ?></td>
                        <td>
                            <div>
                                <a href="admin/propiedades/actualizar.php?id=<?php echo $propiedad['id']; ?>" class="boton-verde-acciones">Actualizar</a>
                            </div>
                            <form method="post">
                                <input type="hidden" name="id" value="<?php echo $propiedad['id']; ?>">
                                <input type="submit" class="boton-naranja-acciones" value="Eliminar">
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>

<?php
    include '../includes/templates/footer.php';
?>