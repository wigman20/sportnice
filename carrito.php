<?php
session_start();
require_once "conexion.php";

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Eliminar producto del carrito
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];

    $_SESSION['carrito'] = array_filter($_SESSION['carrito'], function($item) use ($id) {
        return $item != $id;
    });
    $_SESSION['carrito'] = array_values($_SESSION['carrito']);

    header("Location: carrito.php");
    exit;
}

// Obtener productos del carrito
$productosCarrito = [];
if (!empty($_SESSION['carrito'])) {
    $ids = implode(",", $_SESSION['carrito']);
    $stmt = $conexion->query("SELECT * FROM productos WHERE id IN ($ids)");
    $productosCarrito = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito - SportNice</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; background:#f9f9f9; margin:0; }
        .header-carrito { background:#000; color:#fff; padding:15px; display:flex; justify-content:space-between; align-items:center; }
        .logo { font-size:24px; font-weight:bold; }
        .volver-btn { background:#28a745; color:#fff; padding:8px 14px; border-radius:6px; text-decoration:none; }
        .volver-btn:hover { background:#218838; }
        .grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:20px; padding:20px; }
        .card { background:#fff; border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.2); padding:15px; text-align:center; }
        .card img { max-width:100%; border-radius:8px; }
        .precio { font-size:20px; color:#28a745; margin:10px 0; }
        .btn { display:inline-block; margin:5px; padding:10px 16px; border-radius:6px; text-decoration:none; cursor:pointer; }
        .btn.comprar { background:#28a745; color:#fff; border:none; }
        .btn.comprar:hover { background:#218838; }
        .btn.eliminar { background:#dc3545; color:#fff; border:none; }
        .btn.eliminar:hover { background:#c82333; }
        .empty-state { text-align:center; margin-top:50px; }

        /* ===== Modal ===== */
        .modal {
            display:none;
            position:fixed;
            top:0; left:0;
            width:100%; height:100%;
            background:rgba(0,0,0,0.6);
            justify-content:center;
            align-items:center;
            z-index:1000;
        }
        .modal-content {
            background:#fff;
            padding:20px;
            border-radius:10px;
            text-align:center;
            box-shadow:0 6px 18px rgba(0,0,0,0.3);
        }
        .modal-content h3 { margin-bottom:20px; }
        .modal-buttons {
            display:flex;
            justify-content:center;
            gap:20px;
        }
        .modal-buttons .btn {
            padding:10px 20px;
            border:none;
            border-radius:6px;
            cursor:pointer;
        }
        .btn-si { background:#28a745; color:#fff; }
        .btn-si:hover { background:#218838; }
        .btn-no { background:#dc3545; color:#fff; }
        .btn-no:hover { background:#c82333; }
    </style>
</head>
<body>
<header class="header-carrito">
    <h1 class="logo">Carrito de compras</h1>
    <a href="index.php" class="volver-btn">Volver a la tienda</a>
</header>

<main>
    <?php if ($productosCarrito): ?>
        <div class="grid">
            <?php foreach ($productosCarrito as $p): ?>
                <div class="card">
                    <img src="<?php echo htmlspecialchars($p['imagen']); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>">
                    <h2><?php echo htmlspecialchars($p['nombre']); ?></h2>
                    <p class="precio">Q<?php echo number_format($p['precio'], 2); ?></p>
                    <p class="info"><?php echo htmlspecialchars($p['info']); ?></p>
                    
                    <!-- Botón Comprar -->
                    <a href="checkout.php?id=<?php echo $p['id']; ?>" class="btn comprar">Comprar</a>

                    <!-- Botón Eliminar con modal -->
                    <button class="btn eliminar" onclick="confirmarEliminar(<?php echo $p['id']; ?>)">Eliminar</button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h2>Tu carrito está vacío</h2>
            <p>Agrega productos desde la tienda para verlos aquí.</p>
            <a href="index.php" class="btn comprar">Ir a la tienda</a>
        </div>
    <?php endif; ?>
</main>

<!-- Modal -->
<div class="modal" id="modalConfirmar">
    <div class="modal-content">
        <h3>¿Seguro que deseas eliminar este producto?</h3>
        <div class="modal-buttons">
            <a id="btnSi" class="btn btn-si">Sí</a>
            <button class="btn btn-no" onclick="cerrarModal()">No</button>
        </div>
    </div>
</div>

<script>
    let productoId = null;
    function confirmarEliminar(id) {
        productoId = id;
        document.getElementById('modalConfirmar').style.display = 'flex';
        document.getElementById('btnSi').href = 'carrito.php?remove=' + id;
    }
    function cerrarModal() {
        document.getElementById('modalConfirmar').style.display = 'none';
    }
</script>
</body>
</html>
