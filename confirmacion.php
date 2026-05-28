<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto = $_POST['producto'];
    $precio = $_POST['precio'];
    $nombre = trim($_POST['nombre']);
    $direccion = trim($_POST['direccion']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Compra realizada - SportNice</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-card {
            max-width: 500px;
            margin: 60px auto;
            text-align: center;
            font-family: Arial, sans-serif;
        }
        .checkout-card h2 {
            font-size: 28px;
            font-weight: 900;
            color: #000;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .checkout-card p {
            font-size: 18px;
            margin: 10px 0;
            color: #333;
        }
        .direccion-box {
            background-color: #000;
            color: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-top: 25px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
<header class="header-checkout-final">
    <h1 class="logo">SportNice</h1>
    <a href="index.php" class="volver-btn">Volver a la tienda</a>
</header>

<main>
    <div class="checkout-card">
        <h2>✅ ¡GRACIAS POR TU COMPRA!</h2>
        <p>Has comprado: <strong><?php echo htmlspecialchars($producto); ?></strong></p>
        <p>Precio: Q<?php echo htmlspecialchars($precio); ?></p>
        <p>Cliente: <strong><?php echo htmlspecialchars($nombre); ?></strong></p>
        
        <div class="direccion-box">
            Recibirás tu pedido en:<br>
            <?php echo htmlspecialchars($direccion); ?>
        </div>
    </div>
</main>
</body>
</html>
