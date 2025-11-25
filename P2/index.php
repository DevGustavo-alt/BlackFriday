<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P2 - ELETIVA</title>
</head>
<body>
    <h2>Cadastrar Jogo</h2>
    <br>
    <form action="processamento/processamento.php" method="POST">
        <input type="text" placeholder="Nome do Jogo" name="inputNome">
        <input type="text"  placeholder="Preço sem promoção" name="inputPreco">
        <input type="text" placeholder="Preço com promoção" name="inputPrecoPromo">
        <input type="submit" placeholder="Cadastrar" value="Cadastrar">
    </form>
</body>
</html>