<?php
session_start();
require_once "conexion.php";

// Inicializar carrito
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Añadir al carrito
if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    $_SESSION['carrito'][] = $id;
    header("Location: index.php");
    exit;
}

// Buscar productos por nombre o descripción
$busqueda = "";
if (isset($_GET['buscar']) && $_GET['buscar'] !== "") {
    $busqueda = trim($_GET['buscar']);
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE nombre LIKE ? OR info LIKE ? ORDER BY fecha_creacion DESC");
    $stmt->execute(["%$busqueda%", "%$busqueda%"]);
    $productos = $stmt->fetchAll();
} else {
    $stmt = $conexion->query("SELECT * FROM productos ORDER BY fecha_creacion DESC");
    $productos = $stmt->fetchAll();
}

// Obtener productos vistos recientemente
$vistos = [];
if (!empty($_SESSION['vistos'])) {
    $ids = implode(",", $_SESSION['vistos']);
    $stmt = $conexion->query("SELECT * FROM productos WHERE id IN ($ids)");
    $vistos = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header-checkout">
    <h1 class="logo">SportNice</h1>
    <a href="carrito.php" class="btn carrito-btn">🛒 Carrito (<?php echo count($_SESSION['carrito']); ?>)</a>
</header>

<!-- Buscador -->
<div class="buscador">
    <form method="get" action="index.php">
        <input type="text" name="buscar" placeholder="Buscar estilo o marca..." value="<?php echo htmlspecialchars($busqueda); ?>">
        <button type="submit" class="btn buscar-btn">Buscar</button>
    </form>
</div>

<main>
    <?php if ($busqueda !== ""): ?> 
        <!-- Mostrar solo si se hizo una búsqueda -->
        <?php if ($productos): ?>
            <div class="grid">
                <?php foreach ($productos as $p): ?>
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($p['imagen']); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>">
                        <h2><?php echo htmlspecialchars($p['nombre']); ?></h2>
                        <p class="precio">Q<?php echo number_format($p['precio'], 2); ?></p>
                        <p class="info"><?php echo htmlspecialchars($p['info']); ?></p>
                        <a href="checkout.php?id=<?php echo $p['id']; ?>" class="btn comprar">Comprar</a>
                        <a href="index.php?add=<?php echo $p['id']; ?>" class="btn carrito">Añadir al carrito</a>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="volver-inicio">
                <a href="index.php" class="btn volver-btn">Volver al inicio</a>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h2>No se encontraron productos</h2>
                <p>Intenta con otro estilo, marca o palabra clave.</p>
                <div class="volver-inicio">
                    <a href="index.php" class="btn volver-btn">Volver al inicio</a>
                </div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <!-- Mostrar todos los productos normalmente -->
        <div class="grid">
            <?php foreach ($productos as $p): ?>
                <div class="card">
                    <img src="<?php echo htmlspecialchars($p['imagen']); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>">
                    <h2><?php echo htmlspecialchars($p['nombre']); ?></h2>
                    <p class="precio">Q<?php echo number_format($p['precio'], 2); ?></p>
                    <p class="info"><?php echo htmlspecialchars($p['info']); ?></p>
                    <a href="checkout.php?id=<?php echo $p['id']; ?>" class="btn comprar">Comprar</a>
                    <a href="index.php?add=<?php echo $p['id']; ?>" class="btn carrito">Añadir al carrito</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Sección de vistos recientemente -->
    <?php if ($vistos): ?>
    <div class="vistos-container">
        <h3>👀 Vistos recientemente</h3>
        <div class="vistos-grid">
            <?php foreach ($vistos as $v): ?>
                <div class="vistos-card">
                    <img src="<?php echo htmlspecialchars($v['imagen']); ?>" alt="<?php echo htmlspecialchars($v['nombre']); ?>">
                    <p><?php echo htmlspecialchars($v['nombre']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</main>
</body>
</html>
