<?php
session_start();

if (isset($_SESSION['nome'])) {
    echo "Bem-vindo, " . htmlspecialchars($_SESSION['nome']);
} else {
    echo "Você precisa realizar o login!";
    echo "<br><a href='login.php'>Acessar login</a>";
}
?>