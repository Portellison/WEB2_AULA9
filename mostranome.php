<?php
session_start();        
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "site";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

    if(isset($_SESSION['nome'])){
        echo $_SESSION['nome'] . " online";
    }else{
        echo "Você não está logado. <a href='pesquisa_usuario.php'>Acesse a página de login</a>";
    }

?>