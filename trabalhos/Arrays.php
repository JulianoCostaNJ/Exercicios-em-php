<?php
//autor: Juliano Henrique Costa
//Turma: Analise e desenvolvimento de sistemas
//Data:12/10/2025

$desafio=1;
// • count() - Conta o número de elementos no array.
// DESAFIO 01 – Monte um programa php que crie um array com os nomes de cinco frutas.
// Utilize uma função que receba o array como parâmetro e retorne o numero
// de elementos desse array
echo("\n===================DESAFIO $desafio ===================\n");
$desafio++;
function frutas($a){
$b=count($a);
return $b;
}
echo "Digite as frutas: ";
$frutas=trim(fgets(STDIN));
$frutas=explode(" ", $frutas);

echo "O numero de elementos nesse array é de: ",$n=frutas($frutas);

// • array_push() - Adiciona um ou mais elementos no final do array.
// DESAFIO 02 – Monte um programa php que crie crie um array com três cores. 
// Em seguida, crie uma função que receba dois parâmetros ( o array de cores e a cor 
// a ser adicionada). A função deve ser chamada pelo bloco principal do programa 
// php e ao retornar, deve mostrar (usando loops) que um novo elemento foi adicionado.
echo("\n===================DESAFIO $desafio ===================\n");
$desafio++;
function Cores(&$a,$b){
    array_push($a,$b);
}
echo"Digite as cores: ";
$cores=explode(" ",$cores=trim(fgets(STDIN)));
echo"Digite a cor adicional: ";
$novacor=trim(fgets(STDIN));
Cores($cores,$novacor);
foreach($cores as $cor){
    echo $cor,"\n";
}
// • array_pop() - Remove o último elemento do array.
// DESAFIO 03 – Monte um programa php que crie um array com quatro nomes de cidades.
// Crie uma função com um parâmetro ( o array) e que seja responsável por remover o 
// ultimo elemento deste array e mostre o array atualizado.
echo("\n===================DESAFIO $desafio ===================\n");
$desafio++;
function remover(&$a){
    array_pop($a);
}
echo"Digite o nome das cidades: (Separe com , )";
$cidade=explode(", ",$cidade=trim(fgets(STDIN)));
foreach($cidade as $cidades){
    echo$cidades,"\n";
}
echo"Ultima cidade removida!\n";
remover($cidade);
foreach($cidade as $cidades){
    echo$cidades,"\n";

}

// • array_unshift() - Adiciona um ou mais elementos no início do array.
// DESAFIO 04 – Monte um programa php que crie um array com quatro nomes de times de
// futebol. Crie uma função com três parâmetros ( o array, primeiro timem segundo time).
// Os times devem ser digitados pelo usuário no bloco principal do programa. 
// A função deve adicionar os dois times – um no início e outro no final do array 
// e mostre o array atualizado.
echo("\n===================DESAFIO $desafio ===================\n");
$desafio++;
function times(&$a,$b,$c){
    array_unshift($a,$b);
    array_push($a,$c);
}
echo"Digite os nomes dos times: (Separe com , )";
$time=explode(", ",$time=trim(fgets(STDIN)));
echo"Digite o nome do primeiro time: ";
$ptime=trim(fgets(STDIN));
echo"Digite o nome do ultimo time: ";
$utime=trim(fgets(STDIN));
times($time,$ptime,$utime);
foreach($time as $times){
    echo$times,"\n";
}


// • array_shift() - Remove o primeiro elemento do array.
// DESAFIO 05 – Monte um programa php que crie um array com quatro nomes de países.
// Crie uma função com dois parâmetros ( o array, numero de elementos a serem removidos).
// A função fazer um loop e excluir o número de elementos informado por parâmetro e 
// e mostre o array atualizado.
echo("\n===================DESAFIO $desafio ===================\n");
$desafio++;
function removeprimeiro(&$a,$b){
   for($i=0;$i<$b;$i++){
     array_shift($a);
   }
}
echo"Digite os paises: (Separe com , )";
$paises=explode(", ",$paises=trim(fgets(STDIN)));
echo"Digite a quantidade de elementos que será excluida: ";
$qtd=trim(fgets(STDIN));
removeprimeiro($paises,$qtd);
foreach($paises as $pais){
    echo $pais,"\n";
}

// • in_array() - Verifica se um valor existe dentro do array.
// DESAFIO 06 – Monte um programa php que crie um array com cinco nomes de alunos. 
// Peça para o usuário digitar um nome e crie uma funlçao que receba como parâmetros 
// o array e o nome digitado. A função deve retornar true se o nome digitado existe 
// no array e deve retornar false, caso contrário. O bloco principal do programa deve
// receber o retorno e apresentar a msg:“Aluno encontrado” ou “Aluno não encontrado no cadastro”;
echo("\n===================DESAFIO $desafio ===================\n");
$desafio++;
function verificacao($a,$b){
    if (in_array($b,$a)){
    echo"Aluno encontrado";
    }
    else{
    echo"Aluno não encontrado no cadastro";
    }
}
echo"Digite o nome dos alunos: (Separe com , )";
$alunos=explode(", ",$alunos=trim(fgets(STDIN)));
echo"Digite o nome a ser pesquisado: ";
$pesquisa=trim(fgets(STDIN));
verificacao($alunos,$pesquisa);


// • array_keys() - Retorna todas as chaves do array em um novo array.
// DESAFIO 07 – Monte um programa php que crie um array Associativo de produtos. 
// O array deve as chaves (nome, preço, estoque, marca). Crie uma função que receba o array
// e mostre todas as chaves existentes nesse array.
echo("\n===================DESAFIO $desafio ===================\n");
$desafio++;
function mostrararray($a){
    foreach(array_keys($a)as $chave){
        echo ("- ".$chave."\n"); 
    }
}
$produtos=[
    "Nome"=>"Notebook",
    "Preço"=>2500,
    "Estoque"=>3,
    "Marca"=>"Samsung"
];
mostrararray($produtos);


// • array_key_exists() - Verifica se uma chave existe no array.
// DESAFIO 08 – Monte um programa php que crie um array Associativo de produtos. O array
// deve as chaves (nome, preço, estoque). Crie uma função que receba o array e um nome de
// uma chave digitada pelo usuário. A função deve retonar um valor bolleano e uma mensagem
// deve ser apresentada para o usuário: “A chave existe” ou “A chave não existe”.
echo("\n===================DESAFIO $desafio ===================\n");
$desafio++;
function chaveexiste($a,$b){
    if(array_key_exists($b,$a)){
        echo"A chave existe";
    }
    else{
        echo"A chave não existe";
    }
}
$produtos=[
    "Nome"=>"Notebook",
    "Preço"=>2500,
    "Estoque"=>3
];
echo"Digite o nome da chave a ser pesquisada: ";
$chave=trim(fgets(STDIN));
chaveexiste($produtos,$chave);



// • array_values() - Retorna todos os valores do array em um novo array
// DESAFIO 09 – Monte um programa php que crie um array Associativo de produtos. O array
// deve as chaves (nome, preço, estoque, marca) e seus respectivos valores. Crie uma função
// que receba o array e mostre todas os valores existentes nesse array
echo("\n===================DESAFIO $desafio ===================\n");
$desafio++;
function mostrarvalores($a){
    foreach(array_values($a)as $valor){
        echo ("- ".$valor."\n"); 
    }
}
$produtos=[
    "Nome"=>"Notebook",
    "Preço"=>2500,
    "Estoque"=>3,
    "Marca"=>"Samsung"
];
mostrarvalores($produtos);

// DESAFIO 10 – Monte um programa php que crie um array Associativo de produtos. O array
// deve as chaves (nome, preço, estoque, marca) e seus respectivos valores. Crie uma função
// que receba o array e o nome de uma chave digitada pelo usuário e mostre o valor
// correspondente a chave digitada.
echo("\n===================DESAFIO $desafio ===================\n");
$desafio++;
function mostrarvalorchave($a,$b){
    if(array_key_exists($b,$a)){
        echo"O valor correspondente a chave $b é: ".$a[$b];
    }
    else{
        echo"A chave não existe";
    }
}
$produtos=[
    "Nome"=>"Notebook",
    "Preço"=>2500,
    "Estoque"=>3,
    "Marca"=>"Samsung"
];
echo"Digite o nome da chave a ser pesquisada: ";
$chave=trim(fgets(STDIN));
mostrarvalorchave($produtos,$chave);


// • sort() e rsort() – Ordena o array em ordem crescente e decrescente, respectivamente
// DESAFIO 11 – Monte um programa php que crie um array com cinco números aleatórios. Crie
// uma função que receba dois parâmetros( o array e uma letra). A função deve ordenar o array
// de forma crescente se a letra recebido for C e deve ordenar de forma decrescente se a letra
// recebida for D. A função deve mostrar o resultado final.
echo("\n===================DESAFIO $desafio ===================\n");
$desafio++;
function ordenar(&$a,$b){
    if($b=="C"){
        sort($a);
    }
    elseif($b=="D"){
        rsort($a);
    }
    foreach($a as $num){
        echo $num,"\n";
    }
}
echo"Digite os numeros: ";
$numeros=explode(" ",$numeros=trim(fgets(STDIN)));
echo"Digite C para ordem crescente ou D para decrescente: ";
$ordem=trim(fgets(STDIN));
ordenar($numeros,$ordem);


?>