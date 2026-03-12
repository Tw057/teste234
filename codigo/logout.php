
<?php
session_start();
require 'conexao.php';
require 'auth.php';

$destruirSessão = new auth($pdo); 
$destruirSessão->logout();

header("Location: login.php");



