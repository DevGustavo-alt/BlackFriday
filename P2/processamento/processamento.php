<?php
    
    require_once("funcoesBD.php");

    if(!empty($_POST['inputNome']) && !empty($_POST['inputPreco']) && !empty($_POST['inputPrecoPromo'])){
        
        $nome = $_POST['inputNome'];
        $preco = $_POST['inputPreco'];
        $precoPromo = $_POST['inputPrecoPromo'];

        InserirJogo($nome, $preco, $precoPromo);

        header('location:../view/jogos.php');
        die();
    }
?>