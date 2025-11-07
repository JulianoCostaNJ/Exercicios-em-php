<?php
// autor: Juliano henrique costa
// data: 13/10/2023
// descrição: escrever em arquivos txt

$caminho="C://Users//juhc3//Desktop//faculdade//PROFESSOR CORCINI//JULIANO//MANIPULAÇÃO ARQUIVOS//";
$arquivo="teste.txt";

$fp=fopen($caminho.$arquivo,"a+");

if($fp==false)
    echo"erro ao tentar abrir ou criar o arquivo!";
else{
    $linha1= "Juliano Henrique Costa; ADS;2;B".PHP_EOL;
    $linha2="Suzana Belem Petranski; ADS;2;B".PHP_EOL;
    $linha3="Fulana da Silva;ESW;2;A".PHP_EOL;

    fwrite($fp,$linha1);
    fwrite($fp,$linha2);
    fwrite($fp,$linha3);
    fclose($fp);
}
    



 
?>
