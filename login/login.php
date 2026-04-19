<?php
ini_set('session.cookie_lifetime', 0);  // cookie expira ao fechar o navegador
session_start(); //starta a seção

$erro_login = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['user'] ?? '';
    $senha   = $_POST['senha'] ?? '';

    // Verifica login correto
<<<<<<< HEAD
    if ($usuario === "luigi" && ($senha === "1234" )) {
=======
    if ($usuario === "luigi" && ($senha === "1234" || $senha === "5658")) {
>>>>>>> 264bd6c2f35a920862a06e746e8a100d6a74bc55

        $_SESSION['usuario'] = $usuario; //cria a seção para o user

        header("Location: ../public-pages/user/home.php");
        exit;
    } 
    elseif ($usuario === "admin" && ($senha === "1234")){
      $_SESSION['admin'] = $usuario; //cria seção para o admin

      header("Location: ../admin-pages/admin/admin.php");
      exit;
    }
    // Login incorreto
    else {
        $erro_login = true;
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <link rel="icon" href="../public-pages/imagens/logo_cinza.png">
    <title>Login</title>
</head>
<body style="background-image: url(../public-pages/imagens/fundo.png);">
<?php
if ($erro_login){
    echo "<script>alert('Usuário ou senha incorretos!');</script>";
}
?>

    <img class="logo" src="../public-pages/imagens/logo_rincao.png" alt="Bandeira de Rincão">

<div class="fundologin">
  <form action="login.php" method="post">
    <label for="user">Usuário:</label>
    <input type="text" id="user" name="user" placeholder="Digite o Nome do Usuário" required>

    <label for="senha">Senha:</label>
    <div style="display: flex; align-items: center;">
      <input type="password" id="senha" name="senha" placeholder="Digite a Senha" style="flex:1;" required>
      <button class="botaosenha" type="button" id="mostrar" onclick="mostrarSenha()">👁</button>
    </div>

    <input class="botaoentrar" type="submit" value="Entrar" >
  </form>
</div>


<!-- Importa o JavaScript externo -->
<script src="script.js"></script>
</body>
</html>
