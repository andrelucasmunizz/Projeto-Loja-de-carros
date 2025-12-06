<?php

$Bco = 'etec';
$Usuario = 'root'; 
$Senha = '';

try{
    $conexao = new PDO("mysql:host=localhost; dbname=$Bco", "$Usuario", "$Senha");
    $conexao-> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->exec("set names utf8");
}
catch(PDOException $erro){
    echo "Erro na conexão: " . $erro->getMessage();
}

// $conexao - usada para realizar a maioria das operações de dados nas páginas.
// https://www.youtube.com/watch?v=30Of7BFeGHI - vídeo
// https://gist.github.com/zerobugs-oficial/4feecc412a588e396c9cba5e581f788d - github