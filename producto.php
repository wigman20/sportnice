<?php
session_start();
require_once "conexion.php";

$id = $_GET['id'] ?? null;
$producto = null;

if ($id) {
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($producto['nombre']); ?> - SportNice</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .stock { font-size:18px; font-weight:bold; margin:10px 0; }
        .stock.ok { color:#28a745; }
        .stock.low { color:#ffc107; }
        .stock.none { color:#dc3545; }
    </style>
</head>
<body>
<header class="header-checkout">
    <h1 class="logo">SportNice</h1>
    <a href="index.php" class="volver-btn">⬅ Volver a la tienda</a>
</header>

<main>
    <?php if ($producto): ?>
    <div class="producto-card">
        <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
        <h2><?php echo htmlspecialchars($producto['nombre']); ?></h2>
        <p class="precio">Q<?php echo number_format($producto['precio'], 2); ?></p>
        <p><?php echo htmlspecialchars($producto['info']); ?></p>

        <!-- Mostrar stock -->
        <?php if ($producto['stock'] > 0): ?>
            <p class="stock <?php echo ($producto['stock'] <= 3) ? 'low' : 'ok'; ?>">
                Disponibles: <?php echo $producto['stock']; ?>
            </p>
        <?php else: ?>
            <p class="stock none">❌ Sin stock</p>
        <?php endif; ?>

        <!-- Selector de tallas -->
        <div class="tallas">
            <label>Selecciona tu talla:</label>
            <div class="tallas-grid">
                <?php for ($i=36; $i<=43; $i++): ?>
                    <button type="button" class="talla-btn"><?php echo $i; ?></button>
                <?php endfor; ?>
            </div>
            <input type="hidden" id="talla-seleccionada">
        </div>

        <!-- Botones de acción (solo si hay stock) -->
        <?php if ($producto['stock'] > 0): ?>
        <div class="acciones">
            <a href="checkout.php?id=<?php echo $producto['id']; ?>" class="btn comprar">Comprar</a>
            <a href="index.php?add=<?php echo $producto['id']; ?>" class="btn carrito">Añadir al carrito</a>
        </div>
        <?php endif; ?>
    </div>

    <script>
        const botones = document.querySelectorAll('.talla-btn');
        const inputTalla = document.getElementById('talla-seleccionada');
        botones.forEach(btn => {
            btn.addEventListener('click', () => {
                botones.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                inputTalla.value = btn.textContent;
            });
        });
    </script>
    <?php else: ?>
        <p>Producto no encontrado.</p>
    <?php endif; ?>
</main>
</body>
</html>
