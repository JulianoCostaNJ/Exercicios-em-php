<?php
// autor: Juliano henrique costa
// data: 13/10/2023
// descrição: ler as linhas do arquivos txt usanndo while e feof e fgets


$caminho="C://Users//juhc3//Desktop//faculdade//PROFESSOR CORCINI//JULIANO//MANIPULAÇÃO ARQUIVOS//";
$arquivo="teste.txt";

$fp=fopen($caminho.$arquivo,"a+");
if($fp==false)
    echo"erro ao tentar abrir ou criar o arquivo!";
else{
    while(!feof($fp)){//aqui acontece a leitura do arquivo
        $linha=trim(fgets($fp));
        echo $linha. PHP_EOL;
    }
    fclose($fp);
}
    



 
?>
