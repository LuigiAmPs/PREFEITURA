<?php
session_start();

if (!isset($_SESSION['admin'])) {
    // se não estiver logado, redireciona para o login
    header("Location: ../../login/login.php");
    exit;
}

$nomeADM = $_SESSION['admin'];
?>

Aqui vai ser a página inicial do admin