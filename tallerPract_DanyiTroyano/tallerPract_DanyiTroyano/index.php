<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería Dinámica</title>

    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="container">

        <h1>Galería Dinámica</h1>

        

        <div class="upload-section">
            <form action="upload.php" method="POST" enctype="multipart/form-data">

                <input type="file" name="imagen" required>

                <button type="submit" name="subir">
                    Subir Imagen
                </button>

            </form>
        </div>

        <div class="carousel">

                <?php

                $directorio = "uploads/";

                if (!is_dir($directorio)) {
                    mkdir($directorio, 0777, true);
                }

                $imagenes = glob($directorio . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);

                if (count($imagenes) > 0) {

                    foreach ($imagenes as $index => $img) {

                        $active = ($index == 0) ? 'active' : '';

                        echo "
                <div class='slide $active'>

                    <img src='$img' alt='Imagen'>

                    <form action='upload.php' method='POST'>

                        <input type='hidden' name='archivo' value='$img'>

                        
                      <button class='delete-btn' type='submit' name='eliminar' onclick=\"return confirm('¿Eliminar imagen?')\">
                       Eliminar
                           </button>

                             

                    </form>

                </div>
                ";
                    }

                } else {

                    echo "
            <div class='empty'>
                <p>No hay imágenes disponibles</p>
            </div>
            ";
                }

                ?>

        </div>

        <div class="controls">
            <button onclick="mover(-1)">Anterior</button>
            <button onclick="mover(1)">Siguiente</button>
        </div>

    </div>

    <script src="scripts.js"></script>

</body>

</html>