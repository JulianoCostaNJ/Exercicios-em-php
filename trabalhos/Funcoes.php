<?php
//autor: Juliano henrique costa
//Data: 17/09/2025
//assunto:exercicio 005 funções
$exercicio=1;
echo"\n=======================exercicio ",$exercicio,"========================\n";
// 1. Monte um programa (EXE01) que contenha uma função que transforme horas, minutos e
//  segundos em segundos. Ex.: 2h40min10seg = 9610 segundos.;
function segundos($a,$b,$c){
    $d=$a*3600;
    $e=$b*60;
    $f=$d+$e+$c;
    echo $a,"h ",$b,"min ",$c,"seg = ",$f," segundos";
}

echo"informe as horas: ";
$horas=trim(fgets(STDIN));
echo"informe os minutos: ";
$min=trim(fgets(STDIN));
echo"informe os segundos: ";
$seg=trim(fgets(STDIN));
segundos($horas,$min,$seg);


$exercicio++;
echo"\n=======================exercicio ",$exercicio,"========================\n";
//  2. Monte umprograma (EXE02) Crie uma função que calcule a área de um quadrado. O lado
//  deve ser informado pelo usuário.
function areaQuadrado($a){
    $q=pow($a,2);
    echo"a area do quadrado é de: ",$q;
}
echo"informe a lateral do quadrado: ";
$aq=trim(fgets(STDIN));
areaQuadrado($aq);

$exercicio++;
echo"\n=======================exercicio ",$exercicio,"========================\n";
//  3. Monte um programa (EXE03) Crie uma função que peça ao usuário para informar N
//  números e some esses números informados. A função deve retornar o resultado da soma
//  e o programa principal deve apresentar o resultado no terminal.
function somaNum(){
echo"Quantos numeros serão informados? ";
$a=trim(fgets(STDIN));
$c=0;
for($i=1;$i<=$a;$i++){
 echo"Digite um numero a ser somado: ";
 $b=trim(fgets(STDIN));
 $c+=$b;
}
return $c;
}
$soma=somaNum();
echo"O Resultado da soma dos numeros informados é: ",$soma;

$exercicio++;
echo"\n=======================exercicio ",$exercicio,"========================\n";
//  4. Monte um programa (EXE04) Crie uma função que receba peso e altura como parâmetros
//  e calcule o IMC. No programa principal, peça os dados ao usuário e chame a função.
//  Depois de receber o resultado do IMC, o programa principal deve chamar outra função
//  para avaliar o resultado obtido e informar o estado do paciente conforma a lista abaixo:
//  Abaixo de 18,5 → Magreza
//  18,5 a 24,9 → Normal
//  25,0 a 29,9 → Sobrepeso
//  30,0 a 34,9 → Obesidade Grau I
//  35,0 a 39,9 → Obesidade Grau II (severa)
//  40,0 ou mais → ObesidadeGrau III (mórbida)
function imc($a,$b){
    $c=$a/(pow($b,2));
    return $c;
}
function avaliar($a){
if($a<18.5)
    echo("Magreza");
else if($a<=24.9)
    echo("Normal");
else if($a<=29.9)
    echo("Sobrepeso");
else if($a<=34.9)
    echo("Obesidade Grau I");
else if($a<=39.9)
    echo("Obesidade Grau II");
else if($a>=40)
    echo("Obesidade Grau III");
}
echo("Digite seu peso: ");
$peso=(trim(fgets(STDIN)));
echo("Digite sua altura: ");
$altura=(trim(fgets(STDIN)));
$imc=imc($peso,$altura);
avaliar($imc);

$exercicio++;
echo"\n=======================exercicio ",$exercicio,"========================\n";
//  5. Monte um programa (EXE05) Crie uma função que receba base e expoente e retorne a potência. Peça os 
// dois valores ao usuário. 
function Expoente(){
    echo"Digite a Base: ";
    $a=trim(fgets(STDIN));
    echo"Digite o Expoente: ";
    $b=trim(fgets(STDIN));
    $c=pow($a,$b);
    return $c;
}
$e=Expoente();
echo"a Potencia da base digitada é: ",$e;
$exercicio++;
echo"\n=======================exercicio ",$exercicio,"========================\n";
// 6. Monte um programa (EXE06) Crie uma função que receba três números e retorne o maior e o menor deles. 
// No programa principal, leia os números do usuário e exiba o resultado.
function maior($a,$b,$c){
    $maior=$a;
    $menor=$a;
    if($b>$maior){
        $maior=$b;
    }
    if($b<$menor){
    $menor=$b;
    }
    if($c>$maior){
        $maior=$c;
    }
    if($c<$menor){
        $menor=$c;
    }
    
    echo"O Maior numero digitado é: ",$maior,"\nO menor numero é: ",$menor;
}

echo"digite um numero: ";
$n1=trim(fgets(STDIN));
echo"digite um numero: ";
$n2=trim(fgets(STDIN));
echo"digite um numero: ";
$n3=trim(fgets(STDIN));

maior($n1,$n2,$n3);
    
$exercicio++;
echo"\n=======================exercicio ",$exercicio,"========================\n";
//  7. Monte um programa (EXE07) Crie uma função que receba um número e retorne true se for primo e false 
// caso contrário. Peça o número ao usuário e, de acordo com o retorno, exiba a mensagem correspondente.
function primo($a){
    if ($a<=1){
        return false;
    }
    for ($i =2; $i <= sqrt($a);$i++){
        if($a % $i ==0){
            return false;   
        }
    }
    return true;
}        

echo"Digite um numero: ";
$primo=trim(fgets(STDIN));
$r=primo($primo);
if($r==true){
    echo"O numero digitado é primo";
}
else{
    echo"O numero digitado não é primo";
}

$exercicio++;
echo"\n=======================exercicio ",$exercicio,"========================\n";
//  8. Monte um programa (EXE08) Crie uma função que calcule o valor de um investimento com juros simples, 
// recebendo: capital, taxa (padrão = 5%), tempo. Peça ao usuário os valores e calcule o resultado.
function montante($c,$t){
    $m=$c*(1+0.05*$t);
    return $m;
}
echo"Digite o Capital inicial: ";
$ci=trim(fgets(STDIN));
echo"Digite o Tempo de investimento: ";
$ti=trim(fgets(STDIN));
$valor=montante($ci,$ti);
echo"O valor do montante final é igual a: ",$valor;
$exercicio++;
echo"\n=======================exercicio ",$exercicio,"========================\n";
//  9. Monte um programa (EXE09) Crie uma função que calcule o valor final de uma compra com desconto. O 
// desconto deve ser informado pelo usuário ou, se omitido, considerar 10% padrão.
function desconto(
    $a=100,
    $b=0.10){
    if($b>=1){
        $b=$b/100;
    }
    $c=$a-($a*$b);
    return $c;
}
echo"Digite o valor da compra: ";
$a=(float)trim(fgets(STDIN));
echo"Digite o valor do desconto: ";
$b=(float)trim(fgets(STDIN));
$valorfinal=desconto($a,$b);
echo"o valor com o desconto foi de: ",$valorfinal;

$exercicio++;
echo"\n=======================exercicio ",$exercicio,"========================\n";
//  10. Monte um programa (EXE10) Crie uma função que receba um número e exiba sua tabuada de 1 até um 
// limite escolhido pelo usuário.
function tabuada($a){
    for($i=1;$i<=$a;$i++){
        echo"\n========TABUADA DO ",$i,"============\n";
        for($j=1;$j<=10;$j++){
            echo"|",$i," x ",$j," = ",$i*$j,"|\n";
        }
    }
}
echo"Digite até qual numero deseja fazer a tabuada: ";
$n=trim(fgets(STDIN));
tabuada($n);
?>