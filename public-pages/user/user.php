<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    // se não estiver logado, redireciona para o login
    header("Location: ../login/login.php");
    exit;
}

$nomeUsuario = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/user.css">
    <link rel="icon" href="../imagens/logo_cinza.png" type="image/png">
    <title>Usuário</title>
</head>
<body style="background-image: url(../imagens/fundo.png);">

<header class="cabecalho">
    <a href="https://www.rincao.sp.gov.br/" class="logo_div">
        <img class="logo" src="../imagens/logo_preto.png" alt="Logo da Prefeitura de Rincão">
        <div class="logo_texto">Prefeitura Municipal de Rincão</div>
    </a>

    <a href="home.php" class="novo_div">
        <img class="novo_icon" src="../icones/novo.png" alt="Novo Requerimento">
        <div class="novo_texto">Novo Requerimento</div>
    </a>

    <a href="historico.php" class="historico_div">
        <img class="historico" src="../icones/historico.png" alt="Histórico">
        <div class="historico_texto">Ver Histórico de Requerimentos</div>
    </a>

    <div class="user_div">
        <a href="user.php"><img class="user_icon" src="../icones/usuario.png" alt="Usuário"></a>
        <a class="user_texto" href="user.php"><?php echo htmlspecialchars($nomeUsuario); ?></a>
    </div>

    <a href="logout.php" class="logout_div">
        <img class="logout_icon" src="../icones/logout.png" alt="Sair">
        <div class="logout_texto">Encerrar Sessão</div>
    </a>
</header>

<div class="info_div">
    <div class="fundo_form">
    <form action="user.php" method="post">

        <div class="nome_setor_div">
            <label class="nome_label" for="nome">Nome Cadastrado:</label>
            <div class="nome_user_div"><?php echo htmlspecialchars($nomeUsuario); ?></div>
            <div class="setor_pos_div" >
            <label class="setor_label" for="setor">Setor:</label>
            <div class="setor_user_div">Setor já fixado pelo banco</div>
            </div>
        </div>
        <div>
            <label class="email_div" for="email">Email Cadastrado</label>
            <input class="email_input" type="text" id="email" name="email" value="<?php echo htmlspecialchars($nomeUsuario); ?>" placeholder="Digite o novo email">
        </div>
        <div class="senha_div">
            <label class="senha_label" for="senha">Nova Senha</label>
            <input class="senha_input" type="password" id="senha" name="senha" placeholder="Digite a nova senha">
            <button class="botaosenha" type="button" id="mostrar" onclick="mostrarSenha()">👁</button>
        </div>
        <input class="botao_alterar" type="submit" value="Confirmar Alterações">
    </form>
    </div>
</div>
<!-- Importa o JavaScript externo -->
<script src="../login/script.js"></script>
</body>
</html>