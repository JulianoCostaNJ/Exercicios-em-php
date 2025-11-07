<?php
// autor: Juliano henrique costa
// data: 13/10/2023
// descrição: escrever arrays em arquivos txt

$caminho="C://Users//juhc3//Desktop//faculdade//PROFESSOR CORCINI//JULIANO//MANIPULAÇÃO ARQUIVOS//";
$arquivo="teste.txt";

$fp=fopen($caminho.$arquivo,"a+");
$dados=[
        ["Juliano Henrique Costa","ADS",2,"B"],
        ["Suzana Belem Petranski","ADS",2,"B"],
        ["Fulana da Silva","ESW",2,"A"]
];
if($fp==false)
    echo"erro ao tentar abrir ou criar o arquivo!";
else{
    foreach($dados as $linha){
        $linhas=implode("--",$linha).PHP_EOL;
        fwrite($fp,$linhas);
    }
    fclose($fp);
}
    



 
?>
