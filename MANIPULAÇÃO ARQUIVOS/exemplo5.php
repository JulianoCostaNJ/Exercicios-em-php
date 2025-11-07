<?php
// autor: Juliano henrique costa
// data: 13/10/2023
// descrição: Ler todo o conteudo de umm arquivo txt de umma só vez



$caminho="C://Users//juhc3//Desktop//faculdade//PROFESSOR CORCINI//JULIANO//MANIPULAÇÃO ARQUIVOS//";
$arquivo="teste.txt";

$conteudo=file_get_contents($caminho.$arquivo);
if($conteudo==false)
    echo"erro de leitura do arquivo!";
else{
    echo $conteudo;
}

?>
