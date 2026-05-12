<?php

$directorio = "uploads/";

if (!is_dir($directorio)) {
    mkdir($directorio, 0777, true);
}

if (isset($_POST['subir'])) {

    if (isset($_FILES['imagen'])) {

        $archivo = $_FILES['imagen'];

        $nombreTemporal = $archivo['tmp_name'];

        $nombreOriginal = $archivo['name'];

        $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

        $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($extension, $extensionesPermitidas)) {

            $nombreUnico = time() . "_" . uniqid() . "." . $extension;

            $rutaDestino = $directorio . $nombreUnico;

            move_uploaded_file($nombreTemporal, $rutaDestino);
        }
    }
}


if (isset($_POST['eliminar'])) {

    if (isset($_POST['archivo'])) {

        $archivoEliminar = $_POST['archivo'];

        if (file_exists($archivoEliminar)) {

            unlink($archivoEliminar);
        }
    }
}

header("Location: index.php");
exit();

?>