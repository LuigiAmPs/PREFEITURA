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
    <link rel="stylesheet" href="../css/home.css">
    <link rel="icon" href="../imagens/logo_cinza.png" type="image/png">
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
            <img class="logout_icon" src="../icones/logout.png" alt="Sair"
            <div class="logout_texto">Encerrar Sessão</div>
        </a>
    </header>
    <div class="req_div">
            <?php
                echo "<script> function enviado() {
                    alert('Pedido enviado com sucesso!');
                    }</script>";
            ?>
        <form action="home.php" method="post" onsubmit="return enviado()">
            <div class="pateq_div">
                <label for="patrimonio">Digite o Patrimônio:</label>
                <div class="pat_wrapper">
                    <input class="patrimonio_input" type="text" id="patrimonio" name="patrimonio" placeholder="Nº Patrimônio" style="flex:1;">
                </div>
                <label for="equipamento">Digite o equipamento:</label>
                <div class="equip_wrapper">
                    <input class="equipamento_input" type="text" id="equipamento" name="equipamento" placeholder="Digite o equipamento" style="flex:1;" required>
                </div>
                <div class="setor_div"> 
                    <label style="font-size:28px;" for="setor">Setor</label>
                    <h1 class="setor_texto" >Setor já fixado pelo banco</h1>
                </div>
            </div>
            <label for="defeito">Digite o defeito:</label>
            <textarea id="defeito" name="defeito" class="defeito_input" placeholder="Digite o defeito" required></textarea>
            
            <label for="solicitante">Digite o nome do solicitante:</label>
            <textarea id="solicitante" name="solicitante" class="solicitante_input" placeholder="Digite o solicitante" required></textarea>
            
            <input class="botao_enviar" type="submit" value="Enviar">
        </form>
    </div>
</body>
</html>
