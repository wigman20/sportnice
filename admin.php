<?php
session_start();
require_once "conexion.php";

// Cerrar sesión
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    $stmt = $conexion->prepare("SELECT * FROM admin WHERE usuario = ?");
    $stmt->execute([$usuario]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($clave, $admin['password_hash'])) {
        $_SESSION['admin'] = $admin['usuario'];
    } else {
        $error = "Credenciales inválidas.";
    }
}

// Agregar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar']) && isset($_SESSION['admin'])) {
    $nombre = trim($_POST['nombre']);
    $precio = $_POST['precio'];
    $info = trim($_POST['info']);

    $directorio = "uploads/";
    if (!is_dir($directorio)) mkdir($directorio, 0777, true);

    $imagen_nombre = time() . "_" . basename($_FILES["imagen"]["name"]);
    $ruta_imagen = $directorio . $imagen_nombre;

    if ($nombre && $precio && $info && move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_imagen)) {
        $stmt = $conexion->prepare("INSERT INTO productos (nombre, precio, imagen, info) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $precio, $ruta_imagen, $info]);
        $mensaje = "Producto agregado correctamente.";
    } else {
        $error = "Todos los campos son obligatorios y la imagen debe subirse.";
    }
}

// Editar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar']) && isset($_SESSION['admin'])) {
    $id = (int)$_POST['id'];
    $nombre = trim($_POST['nombre']);
    $precio = $_POST['precio'];
    $info = trim($_POST['info']);

    if (!empty($_FILES["imagen"]["name"])) {
        $directorio = "uploads/";
        if (!is_dir($directorio)) mkdir($directorio, 0777, true);

        $imagen_nombre = time() . "_" . basename($_FILES["imagen"]["name"]);
        $ruta_imagen = $directorio . $imagen_nombre;
        move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_imagen);

        $stmt = $conexion->prepare("UPDATE productos SET nombre=?, precio=?, info=?, imagen=? WHERE id=?");
        $stmt->execute([$nombre, $precio, $info, $ruta_imagen, $id]);
    } else {
        $stmt = $conexion->prepare("UPDATE productos SET nombre=?, precio=?, info=? WHERE id=?");
        $stmt->execute([$nombre, $precio, $info, $id]);
    }
    $mensaje = "Producto actualizado correctamente.";
}

// Eliminar producto
if (isset($_GET['delete']) && isset($_SESSION['admin'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conexion->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $mensaje = "Producto eliminado correctamente.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrador - SportNice</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Botón Editar más pequeño */
        .btn.editar {
            font-size: 12px;
            padding: 8px 2px;
            background-color: #000000;
            color: #fff;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn.editar:hover {
            background-color: #0056b3;
        }
        /* Modal centrado */
        .modal {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
        }
        .edit-form {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
            text-align: center;
        }
    </style>
</head>
<body>
<?php if (!isset($_SESSION['admin'])): ?>
    <!-- Login -->
    <div class="login">
        <h2>Login Administrador</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <div class="password-container">
                <input type="password" id="clave" name="clave" placeholder="Contraseña" required>
                <span class="toggle-password" onclick="togglePassword()">👁️</span>
            </div>
            <button type="submit" name="login">Ingresar</button>
        </form>
    </div>
    <script>
    function togglePassword() {
        const input = document.getElementById("clave");
        input.type = (input.type === "password") ? "text" : "password";
    }
    </script>
<?php else: ?>
    <!-- Panel -->
    <div class="panel">
        <h2>Agregar Producto</h2>
        <?php if (isset($mensaje)) echo "<p class='success'>$mensaje</p>"; ?>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="nombre" placeholder="Nombre del producto" required>
            <input type="number" step="0.01" name="precio" placeholder="Precio" required>
            <input type="file" name="imagen" accept="image/*" required>
            <textarea name="info" placeholder="Información del producto" required></textarea>
            <button type="submit" name="agregar">Agregar Producto</button>
        </form>
        <a href="admin.php?action=logout">Cerrar sesión</a>
    </div>

    <!-- Listado con opción de editar y borrar -->
    <?php
    $stmt = $conexion->query("SELECT * FROM productos ORDER BY fecha_creacion DESC");
    $productos = $stmt->fetchAll();
    ?>
    <div class="panel">
        <h2>Productos disponibles</h2>
        <div class="grid">
            <?php foreach ($productos as $p): ?>
                <div class="card">
                    <img src="<?php echo htmlspecialchars($p['imagen']); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>">
                    <h2><?php echo htmlspecialchars($p['nombre']); ?></h2>
                    <p class="precio">Q<?php echo number_format($p['precio'], 2); ?></p>
                    <p class="info"><?php echo htmlspecialchars($p['info']); ?></p>
                    
                    <!-- Botón Comprar -->
                    <a href="carrito.php?add=<?php echo $p['id']; ?>" class="btn comprar">Comprar</a>
                    
                    <!-- Botón Editar -->
                    <button onclick="document.getElementById('edit-<?php echo $p['id']; ?>').style.display='flex'" class="btn editar">Editar</button>
                    
                    <!-- Botón Eliminar -->
                    <a href="admin.php?delete=<?php echo $p['id']; ?>" class="btn eliminar" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">Eliminar</a>
                </div>

                <!-- Formulario de edición oculto -->
                <div id="edit-<?php echo $p['id']; ?>" class="modal">
                    <form method="post" enctype="multipart/form-data" class="edit-form">
                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($p['nombre']); ?>" required>
                        <input type="number" step="0.01" name="precio" value="<?php echo htmlspecialchars($p['precio']); ?>" required>
                        <input type="file" name="imagen" accept="image/*">
                        <textarea name="info" required><?php echo htmlspecialchars($p['info']); ?></textarea>
                        <button type="submit" name="editar">Guardar cambios</button>
                        <button type="button" onclick="document.getElementById('edit-<?php echo $p['id']; ?>').style.display='none'">Cancelar</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>
</body