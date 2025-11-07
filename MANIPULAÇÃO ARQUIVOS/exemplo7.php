<?php
// autor: Juliano henrique costa
// data: 20/10/2023
// descrição: ler o tamnho do arquivo


$caminho="C://Users//juhc3//Desktop//faculdade//PROFESSOR CORCINI//JULIANO//MANIPULAÇÃO ARQUIVOS//";
$arquivo="teste.txt";
$array_alunos=[];

$fp=fopen($caminho.$arquivo,"a+");
if($fp==false)
    echo"erro ao tentar abrir ou criar o arquivo!";
else{
$linhas=file($caminho.$arquivo,FILE_IGNORE_NEW_LINES);
print_r($linhas);
foreach($linhas as $linha){
    $campo=explode(";",$linha);
    $array_alunos[]=$campo;
}
print_r($array_alunos);


}
?>