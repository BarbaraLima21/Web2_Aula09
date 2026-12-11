<?php
session_start();

$conexao = new PDO("mysql:host=localhost;dbname=site", "root", "");

$nome = $_POST['nome'];
$email = $_POST['email'];

$comando = "SELECT * FROM usuarios
            WHERE nome = ? AND email = ?";

$stm = $conexao->prepare($comando);
$stm->execute([$nome, $email]);

$resultado = $stm->fetch(PDO::FETCH_ASSOC);

if ($resultado) {
    $_SESSION['nome'] = $resultado['nome'];
    echo "Login realizado!";
    echo "<br><a href='principal.php'>Continuar</a>";
} else {
    unset($_SESSION['nome']);
    echo "Nome ou e-mail incorreto!";
}

$conexao = null;
?>