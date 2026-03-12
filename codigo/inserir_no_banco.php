<?php
require "conexao.php";

if ($_POST['senha'] === "" || $_POST['nome'] === "") {
    echo "campo obrigatorio, insira algo!";
    exit;
} else {

    $nome  = $_POST['nome'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    // 🔍 VERIFICA SE JÁ EXISTE
    $sql = "SELECT id FROM usuarios WHERE nome = :nome";
    $stm = $pdo->prepare($sql);
    $stm->bindParam(":nome", $nome);
    $stm->execute();

    if ($stm->rowCount() > 0) {
        echo "usuario ja existe";
        exit;
    }

    // ✅ SE NÃO EXISTIR, CADASTRA
    $sql = "INSERT INTO usuarios (nome, senha) VALUES (:nome, :senha)";
    $stm = $pdo->prepare($sql);
    $stm->bindParam(":nome", $nome);
    $stm->bindParam(":senha", $senha);
}

$stm->execute();

header("Location: login.php");
exit;



   

