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
    <title>Checkout - SportNice</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; background:#f9f9f9; margin:0; }
        .header-checkout { background:#000; color:#fff; padding:15px; display:flex; justify-content:space-between; align-items:center; }
        .logo { font-size:24px; font-weight:bold; }
        .volver-btn { background:#28a745; color:#fff; padding:8px 14px; border-radius:6px; text-decoration:none; }
        .volver-btn:hover { background:#218838; }
        .checkout-card { max-width:900px; margin:40px auto; background:#fff; border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.2); display:flex; overflow:hidden; }
        .checkout-img { flex:1; background:#f4f4f4; display:flex; align-items:center; justify-content:center; }
        .checkout-img img { max-width:100%; border-radius:10px 0 0 10px; }
        .checkout-info { flex:1; padding:25px; }
        .checkout-info h2 { font-size:26px; margin-bottom:10px; }
        .checkout-info .precio { font-size:22px; color:#28a745; margin-bottom:20px; }
        .checkout-info .info { font-size:16px; color:#555; margin-bottom:20px; }
        .tallas { margin:20px 0; }
        .tallas label { font-weight:bold; display:block; margin-bottom:10px; }
        .tallas-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:10px; }
        .talla-btn { padding:12px; border:1px solid #ccc; border-radius:6px; cursor:pointer; background:#fff; transition:all 0.3s ease; }
        .talla-btn.active, .talla-btn:hover { background:#28a745; color:#fff; border-color:#28a745; }
        .checkout-form { max-width:600px; margin:30px auto; display:flex; flex-direction:column; gap:12px; }
        .checkout-form input, .checkout-form select { padding:12px; border:1px solid #ccc; border-radius:6px; }
        .checkout-form button { background:#28a745; color:#fff; padding:14px; border:none; border-radius:6px; cursor:pointer; font-size:16px; transition:background 0.3s ease; }
        .checkout-form button:hover { background:#218838; }
        .hidden { display:none; }
    </style>
</head>
<body>
<header class="header-checkout">
    <h1 class="logo">SportNice</h1>
    <a href="index.php" class="volver-btn">⬅ Volver a la tienda</a>
</header>

<main>
    <?php if ($producto): ?>
    <div class="checkout-card">
        <div class="checkout-img">
            <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
        </div>
        <div class="checkout-info">
            <h2><?php echo htmlspecialchars($producto['nombre']); ?></h2>
            <p class="precio">Q<?php echo number_format($producto['precio'], 2); ?></p>
            <p class="info"><?php echo htmlspecialchars($producto['info']); ?></p>

            <!-- Selector de tallas -->
            <div class="tallas">
                <label>Selecciona tu talla:</label>
                <div class="tallas-grid">
                    <?php for ($i=36; $i<=43; $i++): ?>
                        <button type="button" class="talla-btn"><?php echo $i; ?></button>
                    <?php endfor; ?>
                </div>
                <input type="hidden" name="talla" id="talla-seleccionada" required>
            </div>
        </div>
    </div>

    <!-- Formulario de compra -->
    <form method="post" action="procesar_compra.php" class="checkout-form">
        <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
        <input type="hidden" name="talla" id="talla-seleccionada">

        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <input type="text" name="telefono" placeholder="Teléfono" required>
        <input type="email" name="correo" placeholder="Correo electrónico" required>
        <input type="text" name="nit" placeholder="NIT" required>
        <input type="text" name="direccion" placeholder="Dirección" required>

        <!-- Selección de método de pago -->
        <label for="metodo_pago"><strong>Método de pago:</strong></label>
        <select name="metodo_pago" id="metodo_pago" required>
            <option value="">Seleccione una opción</option>
            <option value="tarjeta">Tarjeta de crédito/débito</option>
            <option value="paypal">PayPal</option>
            <option value="transferencia">Transferencia bancaria</option>
        </select>

        <!-- Campos dinámicos -->
        <div id="pago-tarjeta" class="hidden">
            <input type="text" name="numero_tarjeta" placeholder="Número de tarjeta" pattern="[0-9]{13,19}">
            <input type="text" name="fecha_vencimiento" placeholder="MM/AA">
            <input type="text" name="cvv" placeholder="CVV" pattern="[0-9]{3,4}">
        </div>

        <div id="pago-paypal" class="hidden">
            <input type="email" name="correo_paypal" placeholder="Correo de PayPal">
            <input type="text" name="referencia_paypal" placeholder="Número de referencia de PayPal">
        </div>

        <div id="pago-transferencia" class="hidden">
            <input type="text" name="referencia_transferencia" placeholder="Número de referencia bancaria">
            <input type="text" name="banco_origen" placeholder="Banco de origen">
        </div>

        <button type="submit">Finalizar compra</button>
    </form>

    <script>
        // Selector de tallas
        const botones = document.querySelectorAll('.talla-btn');
        const inputTalla = document.getElementById('talla-seleccionada');
        botones.forEach(btn => {
            btn.addEventListener('click', () => {
                botones.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                inputTalla.value = btn.textContent;
            });
        });

        // Métodos de pago dinámicos
        const metodoPago = document.getElementById('metodo_pago');
        const pagoTarjeta = document.getElementById('pago-tarjeta');
        const pagoPaypal = document.getElementById('pago-paypal');
        const pagoTransferencia = document.getElementById('pago-transferencia');

        metodoPago.addEventListener('change', () => {
            pagoTarjeta.classList.add('hidden');
            pagoPaypal.classList.add('hidden');
            pagoTransferencia.classList.add('hidden');

            if (metodoPago.value === 'tarjeta') {
                pagoTarjeta.classList.remove('hidden');
            } else if (metodoPago.value === 'paypal') {
                pagoPaypal.classList.remove('hidden');
            } else if (metodoPago.value === 'transferencia') {
                pagoTransferencia.classList.remove('hidden');
            }
        });
    </script>
    <?php else: ?>
        <p>Producto no encontrado.</p>
    <?php endif; ?>
</main>
</body>
</html>

