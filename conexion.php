<?php
// Configuración de la base de datos
$host       = 'sql309.infinityfree.com';
$db_name    = 'if0_42036859_sportnice';
$usuario    = 'if0_42036859';
$password   = 'e0pAI9D1Lyh';
$charset    = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $conexion = new PDO($dsn, $usuario, $password, $options);
} catch (PDOException $e) {
    echo "Error en la conexión: " . $e->getMessage();
    exit;
}
?>
