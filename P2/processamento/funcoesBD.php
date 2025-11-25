<?php

function conectarBD(){
    $conexao = mysqli_connect("localhost", "root", "", "bd_jogos");
    return ($conexao);
}

function InserirJogo($nome, $preco, $precoPromo){
    $conexao = conectarBD();
    $consulta = "INSERT INTO jogo_promo (nome, preco, precoPromo)
                 VALUES ('$nome', '$preco', '$precoPromo')";

    mysqli_query($conexao, $consulta);
}

function retornarJogos(){
    $conexao = conectarBD();
    $consulta = "SELECT * FROM jogo_promo";
    $ListaJogos = mysqli_query($conexao, $consulta);
    return($ListaJogos);
}

?>
