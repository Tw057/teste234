<?php

$host = "localhost";
$db   = "projeto_login"; // MUDA AQUI pro nome real do banco
$user = "root";
$pass = "787878";
$charset = "utf8mb4";


try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=$charset",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );

} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
//conexão com o banco