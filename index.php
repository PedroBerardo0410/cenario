<?php

$host = '127.0.0.1';
$dbname = 'login_db';
$user = 'user';
$pass = 'senha_da_nasa';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=3306;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✅ Conectado ao MySQL com sucesso!";
} catch (PDOException $e) {
    die("❌ Erro na conexão com MySQL: " . $e->getMessage());
}

echo "<hr width='50%' align='left'>";

$host = '127.0.0.1';
$port = '5432';
$dbname = 'certificados_db';
$user = 'user_certificados';
$pass = 'senha_da_nasa';

try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname",
        $user,
        $pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✅ Conectado ao PostgreSQL com sucesso!";
} catch (PDOException $e) {
    die("❌ Erro na conexão com PostgreSQL: " . $e->getMessage());
}
?>
