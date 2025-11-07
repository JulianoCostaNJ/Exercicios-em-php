<?php
// autor: Juliano henrique costa
// data: 20/10/2023
// descrição: ler o tamnho do arquivo


$caminho="C://Users//juhc3//Desktop//faculdade//PROFESSOR CORCINI//JULIANO//MANIPULAÇÃO ARQUIVOS//";
$arquivo="teste.txt";

$fp=fopen($caminho.$arquivo,"a+");
if($fp==false)
    echo"erro ao tentar abrir ou criar o arquivo!";
else{
    $tamanho= filesize($caminho.$arquivo);
    echo "o arquivo é: $tamanho \n";
    $conteudo=fread($fp,$tamanho);
    echo"o conteúdo do arquivo é: \n".$conteudo;
    fclose($fp);
}




?>