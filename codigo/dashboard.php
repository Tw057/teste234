<?php
session_start();


require 'conexao.php';
require 'auth.php';

$checagem = new auth($pdo);


if($checagem->check() === true){
    echo "Seja bem-vindo, " . $_SESSION['usuario_nome'];


}else{
    header("Location: login.php");
    exit;



}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<a href="logout.php">Sair</a>
  
</body>
</html>


