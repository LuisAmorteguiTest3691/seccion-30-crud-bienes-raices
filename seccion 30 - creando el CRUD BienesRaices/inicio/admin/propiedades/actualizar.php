<?php
    require '../../includes/config/database.php';
    require '../../includes/funciones.php';

    $id = $_GET['id'];
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if (!$id) {
        header('Location: /admin');
    }

    $db = conexionDB();

    $queryRellenarCampos = "SELECT * FROM propiedades WHERE id = {$id}";
    $resultRellenarCampos = mysqli_query($db, $queryRellenarCampos);
    $propiedades = mysqli_fetch_assoc($resultRellenarCampos);

    $query = "SELECT * FROM vendedores";
    $resultado = mysqli_query($db, $query);
    // echo '<pre>';
    // var_dump($vendedores);
    // echo '</pre>';

    // exit;

    $nombre = 'header';
    incluirTemplate($nombre);

    $validaciones = [];

    $titulo = $propiedades['titulo'];
    $precio = $propiedades['precio'];
    $descripcion = $propiedades['descripcion'];
    $habitaciones = $propiedades['habitaciones'];
    $banios = $propiedades['banios'];
    $estacionamiento = $propiedades['estacionamiento'];  
    $vendedorId = $propiedades['vendedores_id'];
    $iamgen = '';
  

    if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
        // echo '<pre>';
        // var_dump($_POST);
        // echo '</pre>';

        $titulo = mysqli_real_escape_string($db, $_POST['titulo']);
        $precio = mysqli_real_escape_string($db, $_POST['precio']);
        $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);
        $habitaciones = mysqli_real_escape_string($db, $_POST['habitaciones']);
        $banios = mysqli_real_escape_string($db, $_POST['banios']);
        $estacionamiento = mysqli_real_escape_string($db, $_POST['estacionamiento']);  
        $vendedorId = mysqli_real_escape_string($db, $_POST['vendedor']);
        $imagen = $_FILES['imagen'];


        if (!$titulo) {
            $validaciones[] = 'El campo titulo no puede estar vacio';
        }

        if (!$precio) {
            $validaciones[] = 'El campo precio no puede estar vacio';
        }

        if (strlen($descripcion) < 50) {
            $validaciones[] = 'El campo descripcion no puede estar vacio ni puede contener menos de 50 caracteres';
        }

        if (!$habitaciones) {
            $validaciones[] = 'El campo habitaciones no puede estar vacio';
        }

        if (!$banios) {
            $validaciones[] = 'El campo baños no puede estar vacio';
        }

        if (!$estacionamiento) {
            $validaciones[] = 'El campo estacionamiento no puede estar vacio';
        }
        
        if (!$vendedorId) {
            $validaciones[] = 'El campo vendedor no puede estar vacio';
        }

        // Validar por tamaño 100kb
        $medidaMaximaImagen = 1000 * 100;

        if ( $imagen['size'] > $medidaMaximaImagen ) {
            $validaciones[] = 'La imagen no puede ser mayor a 100 kb';
        }

        if ( empty($validaciones) ) {

            $carpeta = '../../imagenes/';            

            if ( !is_dir($carpeta) ) {
                mkdir($carpeta);
            }

            $nombreImagen = '';

            if ( $imagen['name'] ) {
                unlink($carpeta . $propiedades['imagen']);
                $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";
                move_uploaded_file($imagen['tmp_name'], $carpeta . $nombreImagen);

            } else {
                $nombreImagen = $propiedades['imagen'];
            }

            $query = "UPDATE propiedades SET titulo = '{$titulo}', precio = '{$precio}', imagen = '{$nombreImagen}', descripcion = '{$descripcion}', habitaciones = '{$habitaciones}', banios = '{$banios}', estacionamiento = '{$estacionamiento}', vendedores_id = '{$vendedorId}' WHERE id = '{$id}'";

            $resultado = mysqli_query($db, $query);

            if ( $resultado ) {
                header('Location: /admin?resultado=2');
            }
        }
    }

?>

    <main class="contenedor seccion">
        <h1>Actualizar</h1>
        <a href="/admin" class="boton boton-verde">Volver</a>
        <div>
            <?php foreach($validaciones as $validacion): ?>
                <div class="alerta error"><?php echo $validacion; ?></div>
            <?php endforeach; ?>
        </div>
        <form class="formulario mt-3" method="POST" enctype="multipart/form-data">
            <!-- informacion general -->
            <fieldset>
                <legend>Información General</legend>
                <!-- titulo -->
                <label for="titulo" class="mb-2">Titulo:</label>
                <input type="text" id="titulo" name="titulo" placeholder="Ingrese el Titulo de la Propiedad" value="<?php echo $titulo; ?>">
                <!-- precio -->
                <label for="precio" class="mb-2">Precio:</label>
                <input type="number" id="precio" name="precio" placeholder="Ingrese el Precio de la Propiedad" value="<?php echo $precio; ?>">
                <!-- descripcion -->
                <label for="descripcion" class="mb-2">Descripcion:</label>
                <textarea name="descripcion" id="descripcion"><?php echo $descripcion; ?></textarea>
                <!-- imagen -->
                <label for="imagen" class="mb-2">Imagne:</label>
                <input type="file" accept="image/jpeg, image/png" name="imagen">
            </fieldset>
            <!-- informacion de la propiedad -->
            <fieldset class="mt-3">
                <legend>Información de la Propiedad</legend>
                <!-- habitaciones -->
                <label for="habitaciones">Habitaciones:</label>
                <input type="number" id="habitaciones" name="habitaciones" placeholder="Ej: 3" min="1" max="9" value="<?php echo $habitaciones; ?>">
                <!-- baños -->
                <label for="banios">Baños:</label>
                <input type="number" id="banios" name="banios" placeholder="Ej: 3" min="1" max="9" value="<?php echo $banios; ?>">
                <!-- estacionamiento -->
                <label for="estacionamiento">Estacionamiento:</label>
                <input type="number" id="estacionamiento" name="estacionamiento" placeholder="Ej: 3" min="1" max="9" value="<?php echo $estacionamiento; ?>">
            </fieldset>
            <!-- vendedores -->
            <fieldset class="mt-3">
                <legend>Vendedor</legend>
                <select name="vendedor">
                    <option value="">-- Seleccione --</option>
                    <?php while($vendedor = mysqli_fetch_assoc($resultado)): ?>
                        <option <?php echo $vendedorId === $vendedor['id'] ? 'selected' : ''; ?>  value="<?php echo $vendedor['id']; ?>"><?php echo $vendedor['nmbres'] . " " . $vendedor['apellidos'] ?></option>
                    <?php endwhile; ?>
                </select>
            </fieldset>
            <input type="submit" class="boton boton-verde" value="Actualizar Propiedad">
        </form>
    </main>

<?php
    include '../../includes/templates/footer.php';
?>