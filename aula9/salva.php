<?php
$conexao = new PDO("mysql:host=localhost;dbname=site", "root", "");

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

$comando = "INSERT INTO usuarios (nome, email, senha)
            VALUES (?, ?, ?)";

$stm = $conexao->prepare($comando);

if ($stm->execute([$nome, $email, $senha])) {
    echo "Usuário cadastrado!";
} else {
    echo "Erro ao cadastrar!";
}

$conexao = null;
?>