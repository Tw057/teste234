<?php
require "conexao.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>faça seu login</title>
</head>
<body>
    <h1>faça seu login</h1>
<form action="valida-login.php" method="post">
   <label for="nome">nome</label>
   <input type="text" name="nome">
   <label for="senha">senha</label>
   <input type="password" name="senha">
   <button>enviar</button>


</form>
    
</body>
</html>