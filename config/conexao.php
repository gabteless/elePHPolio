<?php

// Os dados de acesso vêm de variáveis de ambiente.
// Se não existirem, usa os valores padrão do ambiente local.
$host    = getenv('DB_HOST') ?: 'localhost';
$porta   = getenv('DB_PORT') ?: '5432';
$banco   = getenv('DB_NAME') ?: 'elepholio_1';
$usuario = getenv('DB_USER') ?: 'postgres';
$senha   = getenv('DB_PASSWORD') ?: 'postgres';
$sslmode = getenv('DB_SSLMODE') ?: 'prefer';

$dsn = "pgsql:host=$host;port=$porta;dbname=$banco;sslmode=$sslmode";

try {
    $pdo = new PDO($dsn, $usuario, $senha, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    $pdo->exec("SET TIME ZONE 'America/Sao_Paulo'");
} catch (PDOException $e) {
    error_log('Erro de conexão: ' . $e->getMessage());
    die('Não foi possível conectar ao banco de dados.');
}
