<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <h1>Resultado</h1>
    </header>

    <section>
        <?php
        $nome = $_GET["nome"] ?? "sem nome";
        $sobrenome = $_GET["sobrenome"] ?? "desconhecido"; 

        echo"Seja bem vindo <strong> $nome $sobrenome </strong> ao meu site";   
        ?>
        <p>
            <a href="javascript:history.go(-1)">volta</a>
        </p>
    </section>
</body>
</html>