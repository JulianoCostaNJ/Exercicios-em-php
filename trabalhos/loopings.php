<?php
//autor: Juliano henrique costa
//Data: 07/09/2025
//assunto:exercicio 004 loop

// exe 1- monte um programa que peça ao usuario que digite um numero inicial e um numero final
// o programa deve mostrar todos os numeros pares e divisiveis por 7 dentro do intervalo determinado
$exercicio=1;
echo"\n=======================exercicio ",$exercicio,"========================\n";
 echo"Digite um numero inicial: ";
 $numero_Inicial=trim(fgets(STDIN));
 echo"Digite um numero Final: ";
 $numero_Final=trim(fgets(STDIN));
for($numero_Inicial=$numero_Inicial;$numero_Inicial<=$numero_Final;$numero_Inicial++){
    if($numero_Inicial%2==0 && $numero_Inicial%7==0){
        echo"\nO Numero ",$numero_Inicial," é par e é divisivel por 7";
    }

}

// exe 02 leia dois numeros e mostra a soma dos numeros impares dentro desse range de numeros
$exercicio=$exercicio+1;
echo"\n=======================exercicio ",$exercicio,"========================\n";
 echo"Digite um numero inicial: ";
 $ni=trim(fgets(STDIN));
 echo"Digite um numero Final: ";
 $nf=trim(fgets(STDIN));
 $soma=0;
for ($i=$ni;$i<=$nf;$i++){
    if($i%2!=0){
    $soma=$soma+$i;
    }
    
}
echo"a soma dos numeros impares é: ",$soma;

// exe 03 leia dois numeros e mostre os numeros primos entre eles
$exercicio=$exercicio+1;
echo"\n=======================exercicio ",$exercicio,"========================\n";
echo"Digite um numero inicial: ";
$ni=trim(fgets(STDIN));
echo"Digite um numero Final: ";
$nf=trim(fgets(STDIN));


// primos 2 3 5 7 
for ($p=$ni;$p<=$nf;$p++){
    $verificacao=true;
    if($p<=1)
        $verificacao=false;
    else{
        for($i=2;$i<=sqrt($p);$i++){
            if($p%$i==0){
                $verificacao=false;
            }
        }
    }
 if ($verificacao)
    echo"O Numero:",$p, " É Primo\n";
        
}
// exe 04 leia um numero e mostre o fatorial dele
$exercicio=$exercicio+1;
echo"\n=======================exercicio ",$exercicio,"========================\n";
echo"Qual numero a ser descoberto o fatorial? ";
$n=trim(fgets(STDIN));
$fatorial=1;
for($i=1;$i<=$n;$i++){
    $fatorial*=$i;
}

echo"\no Fatorial de",$n," é: " ,$fatorial;

// exe 05 imprima a serie de fibonacci ate o numero 100
$exercicio=$exercicio+1;
echo"\n=======================exercicio ",$exercicio,"========================\n";
echo"A sequencia de fibonacci é uma progressao numerica em que cada numero é a soma dos dois anteriores:\n";
echo"Para demonstrar os 100 primeiros numeros: \n";
$p=1;
$s=1;
for($i=1;$i<=100;$i++){
    echo"\na soma de numero ",$i," é: ",$p;
    $soma=$p+$s;
    $i++;
    if($i<100){
        echo"\na soma de numero ",$i," é: ",$s;
        $i++;
        echo"\na soma de numero ",$i," é: ",$soma;
        $p=$soma+$s;
        $s=$soma+$p;
    }
}

// exe 06 para um numero x lido temos y de acordo com a seguinte regra
// se x é par y=x/2
// se x é impar y=3*x+1
// imprime y 
// o programa deve jogar o valor de y em x e continuar ate que o y tenha o valor final menor ou igual a 1
$exercicio=$exercicio+1;
echo"\n=======================exercicio ",$exercicio,"========================\n";
echo"Digite o valor de x: ";
$x=trim(fgets(STDIN));

do{
    if ($x%2==0){
        $y=$x/2;
    }else{
        $y=3*$x+1;
    }
    echo"\nY tem o valor de: ",$y;

    $x=$y;
}while($y>1);


// exe 07 leia um numero n e monte a seguinte tabela usando for encadeados
// 1
// 2 4
// 3 6 9
// 4 8 12 16
// n n*2 n*3.....n*n
$exercicio=$exercicio+1;
echo"\n=======================exercicio ",$exercicio,"========================\n";
echo"Digite um valor: ";
$n=trim(fgets(STDIN));
for($i=1;$i<=$n;$i++){
    for($i1=1;$i1<=$i;$i1++){
         echo($i*$i1)." ";
    }
    echo"\n";
}
   

// exe 08 leia o nome e a senha  o programa deve verificar se os valores digitados correspondem a valores pre definidos
// tais como o nome = admin e senha= 1234 se o usuario errar 3 vezes deve aparecer uma mensagem de que seu acesso foi cancelado
$exercicio=$exercicio+1;
echo"\n=======================exercicio ",$exercicio,"========================\n";
$incorreta=1;
do{
    echo"\nDigite o nome de usuario: ";
    $usuario=trim(fgets(STDIN));
    echo"Digite a senha: ";
    $password=trim(fgets(STDIN));
    $nome="admin";
    $senha=1234;
    if($usuario==$nome && $password==$senha)
        echo"Bem vindo!";
    else{
        echo"\nUsuario ou senha incorretos!\n";
        $incorreta++;
    } 
    
} while($incorreta<=3); 
if($incorreta=3){
    echo"\nSeu acesso foi cancelado!";
}
// exe 09 leia o nome e as 4 notas de um aluno calcule e apresente a media desse aluno indicando o seu nome
$exercicio=$exercicio+1;
echo"\n=======================exercicio ",$exercicio,"========================\n";

echo"Qual o seu nome: ";
$nome=trim(fgets(STDIN));
echo"Qual a 1 nota? ";
$nota1=trim(fgets(STDIN));
echo"Qual a 2 nota? ";
$nota2=trim(fgets(STDIN));
echo"Qual a 3 nota? ";
$nota3=trim(fgets(STDIN));
echo"Qual a 4 nota? ";
$nota4=trim(fgets(STDIN));
$media=($nota1+$nota2+$nota3+$nota4)/4;

echo$nome," Sua média é: ",$media;
       

// exe 10 leia numeros inteiros ate que o usuario digite zero.
// entao o programa deve calcular a media de todos os numeros pares informados e a soma de todos os numeros impares informados pelo usuario
$exercicio=$exercicio+1;
echo"\n=======================exercicio ",$exercicio,"========================\n";
$incrementoMedia=0;
$soma=0;
$somaimpar=0;
do{
    echo"Digite um numero: ";
    $digitado=trim(fgets(STDIN));

    if($digitado%2==0 && $digitado!=0){
        $incrementoMedia++;
        $soma+=$digitado;
        $media=$soma/$incrementoMedia;
    }
    else{
        $somaimpar+=$digitado;
    }


}while($digitado!=0);
echo"A media dos numeros pares digitados é: ",$media;
echo"\nA soma dos numeros impares digitados é: ",$somaimpar;

?>