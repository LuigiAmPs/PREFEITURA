<?php
session_start();
session_destroy(); // encerra a sessão
header("Location: ../../login/login.php"); // redireciona para a página de login
exit;
?>
