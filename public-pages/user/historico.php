<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    // se não estiver logado, redireciona para o login
    header("Location: ../../login/login.php");
    exit;
}

$nomeUsuario = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../imagens/logo_cinza.png" type="image/png">
    <link rel="stylesheet" href="../css/historico.css">
    <title>Requerimento</title>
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
            <a href="user.php"><img class="user_icon" rel="icon" src="../icones/usuario.png" alt="Usuário"></a>
            <a class="user_texto" href="user.php"><?php echo htmlspecialchars($nomeUsuario); ?></a>
        </div>
        <a href="logout.php" class="logout_div">
            <img class="logout_icon" src="../icones/logout.png" alt="Sair">
            <div class="logout_texto">Encerrar Sessão</div>
        </a>
    </header>

    <div class="hist_div">
        <div class="fundo_hist">
            <div class="data_hist">Data do Requerimento
                <p>
                    20/06/2024
                </p>
            </div>
            <div class="tipo_hist">Tipo de Equipamento
                <p>
                    Computador Desktop
                </p>
            </div>
            <div class="status_hist">Status
                <p>
                    Em Andamento
                </p>
            </div>
            <div class="cod_hist">Código do Requerimento
                <p>
                    123456789
                </p>
            </div>
        </div>
    </div>
</body>
</html>