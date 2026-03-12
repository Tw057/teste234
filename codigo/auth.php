<?php

class auth {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function check() {
        if (isset($_SESSION['usuario_id'])) {
            return true;
        } else {
            return false;
        }
    }

    public function login($nome, $senha) {
        $sql = "SELECT * FROM usuarios WHERE nome = :nome";
        $stm = $this->pdo->prepare($sql);
        $stm->bindParam(":nome", $nome);
        $stm->execute();
        $result = $stm->fetch();

        if ($result === false) {
            return false;
        } else {
            if (password_verify($senha, $result['senha'])) {
                $_SESSION['usuario_id'] = $result['id'];
                $_SESSION['usuario_nome'] = $result['nome'];
                return true;
            } else {
                return false;
            }
        }
    }


    public function logout(){
       
/* limpa todas as variáveis da sessão */
$_SESSION = [];

/* destrói a sessão */
session_destroy();




    }

} 
