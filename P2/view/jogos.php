<!DOCTYPE html>
<html lang="pt-bt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jogos Promocionais</title>
</head>
<body>
    <?php
        require_once("../processamento/funcoesBD.php");
    ?>
    <section>
        <?php
            $ListaJogos = retornarJogos();
            while($jogo_promo = mysqli_fetch_assoc($ListaJogos)){
                echo "<section>";
                echo "<h2>" . $jogo_promo["nome"];
                echo "<p>" . $jogo_promo["preco"];
                echo "<p>" . $jogo_promo["precoPromo"];
                echo "</section>";
            }
        ?>
    </section>
</body>
</html>