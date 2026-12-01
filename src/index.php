<?php
$host = getenv('DB_HOST') ?: 'db';
$database = getenv('DB_NAME') ?: 'appdb';
$username = getenv('DB_USER') ?: 'appuser';
$password = getenv('DB_PASSWORD') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$database};charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $pdo->exec('CREATE TABLE IF NOT EXISTS messages (id TINYINT PRIMARY KEY, message VARCHAR(255) NOT NULL)');
    $pdo->exec("INSERT INTO messages (id, message) VALUES (1, 'Hola Mundo desde PHP y MySQL') ON DUPLICATE KEY UPDATE id = id");
    $message = $pdo->query('SELECT message FROM messages WHERE id = 1')->fetchColumn();
    $databaseStatus = 'Conectado a MySQL';
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    $message = 'No fue posible obtener el mensaje. Revisa los registros del contenedor.';
    $databaseStatus = 'Sin conexion a MySQL';
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hola Mundo - PHP y MySQL</title>
</head>
<body>
  <main>
    <h1><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Estado de la base de datos: <?= htmlspecialchars($databaseStatus, ENT_QUOTES, 'UTF-8') ?></p>
  </main>
</body>
</html>
