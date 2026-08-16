<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dados do Cadastro Recebidos</title>
</head>
<body>

    <h2>Dados do Cadastro Recebidos</h2>

    <?php
    // 1. Receber os dados via POST
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    $profissao = $_POST['profissao'];
    $salario = $_POST['salario'];
    $experiencia = $_POST['experiencia'];
    ?>

    <!-- 2. Exibição individual dos dados -->
    <p><strong>Nome:</strong> <?php echo $nome; ?></p>
    <p><strong>Idade:</strong> <?php echo $idade; ?></p>
    <p><strong>Profissão:</strong> <?php echo $profissao; ?></p>
    <p><strong>Salário:</strong> <?php echo $salario; ?></p>
    <p><strong>Experiência:</strong> <?php echo $experiencia; ?></p>

    <hr>

    <!-- 3. Mensagem concatenada neutra e coerente -->
    <p>O colaborador <strong><?php echo $nome; ?></strong> atua como <strong><?php echo $profissao; ?></strong> e possui a seguinte experiência: <strong><?php echo $experiencia; ?></strong>.</p>

    <br>

    <!-- 4. Link de retorno -->
    <a href="cadastro.html">Voltar ao formulário</a>

</body>
</html>