<?php
require_once "model.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $codigo = $_POST['codigo'];
    $produto = $_POST['produto'];
    $data_validade = $_POST['data_validade'];
    $preco = $_POST['preco'];

    if(Produto::cadastrar($codigo, $produto, $data_validade, $preco)){
        $msg = "Produto cadastrado com sucesso!";
    } else {
        $msg = "Erro ao cadastrar produto!";
    }

    include "view_cadastro.php";
} else {
    include "view_cadastro.php";
}
