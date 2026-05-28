<?php
require_once "conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $informacion = $_POST['informacion'];

    // Carpeta para imágenes
    $directorio = "uploads/";
    if (!is_dir($directorio)) {
        mkdir($directorio, 0777, true);
    }

    // Nombre único para la imagen
    $imagen_nombre = time() . "_" . basename($_FILES["imagen"]["name"]);
    $ruta_imagen = $directorio . $imagen_nombre;

    // Subir archivo
    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_imagen)) {
        // Guardar en BD
        $stmt = $conexion->prepare("INSERT INTO productos (nombre, precio, informacion, imagen) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $precio, $informacion, $ruta_imagen]);

        echo "✅ Producto guardado con éxito";
        echo "<br><a href='admin.php'>Volver al panel</a>";
    } else {
        echo "❌ Error al subir la imagen";
    }
}
?>

