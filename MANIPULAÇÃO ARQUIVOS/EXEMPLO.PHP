<?php
// autor: Juliano henrique costa
// data: 13/10/2023
// descrição: Abrir ou criar arquivos txt

$caminho="C://Users//juhc3//Desktop//faculdade//PROFESSOR CORCINI//JULIANO//MANIPULAÇÃO ARQUIVOS//";
$arquivo="teste.txt";

$fp=fopen($caminho.$arquivo,"a+");

if($fp==false)
    echo"erro ao tentar abrir ou criar o arquivo!";
else
    echo"arquivo criado/aberto com sucesso!";
fclose($fp);



?>
