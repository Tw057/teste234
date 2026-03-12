<?php
session_start();
require "conexao.php";
require "auth.php";


if(isset($_POST['nome']) && isset($_POST['senha'])){
  $nome = $_POST['nome'];
  $senha = $_POST['senha'];

  if(empty($nome) || empty($senha)){
   echo "campo vazio!, preencha algo";
    exit;
  };


}

$Login = new auth($pdo);

if($Login->login($nome,$senha)){
header("location:dashboard.php");
exit;


}else {
echo"usuario não encontrado";
exit;


}



