<?php
// conexion.php
date_default_timezone_set('America/Mexico_City');

$host = "localhost";
$user = "root";
$password = ""; // Ajusta según tu configuración local (XAMPP/WAMP)
$database = "secoai_db";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $user,$password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    // Sincronizar zona horaria de MySQL con hora local de México (UTC-6)
    $pdo->exec("SET time_zone = '-06:00'");
} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Error de conexión: ' . $e->getMessage()]);
    exit;
}
?>