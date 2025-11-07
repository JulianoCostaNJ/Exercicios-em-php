<?php
//autor: Juliano henrique costa
//Data: 31/08/2025
//assunto:exercicio 003

//ler o numero o numero digitado pelo usuario
//verificar se ele é positivo ou negativo
//verificar se ele é par ou impar
$exercicio=1;
echo"\n=======================exercicio ",$exercicio,"========================\n";

echo"Digite um numero:  ";
$num=fgets(STDIN);
echo"\nO  NUMERO DIGITADO É... ",$num;

if($num >= 0){ 
    echo"\nO numero é positivo";
}
 else{
    echo"\nO numero é negativo";
 }


if ($num %2 ==0 ){
    echo"\nO Numero é par";
}
else {
    echo"\nO Numero é impar";
}
$exercicio=$exercicio+1;

//monte um programa que leia nome, a idade e verifica se ele possui CNH.
//CASO ELE TENHA MAIS DE 18 ANOS E POSSUA CNH IMPRIMA QUE PODE DIRIGIR CASO NAO POSSUA RETORNE NÃO PODE DIRIGIR
echo"\n=======================exercicio ",$exercicio,"========================\n";
echo"\nDigite seu Nome: ";
$Nomecnh=trim(fgets(STDIN));
echo"\nDigite sua Idade: ";
$Idadecnh=trim(fgets(STDIN));
echo"\nVocê possui cnh?: \npara sim DIGITE(1)\nPara não DIGITE(0)\n";
$cnh=trim(fgets(STDIN));

echo"\nOlá ",$Nomecnh," !você ";
if ($Idadecnh>=18 && $cnh==1){
 echo"Já Pode Dirigir!";
}
else {
  echo"Não pode dirigir!";
}



$exercicio=$exercicio+1;
//peça que o usuario digite 3 numeros inteiros e mostre os em ordem decrescente
echo"\n=======================exercicio ",$exercicio,"========================\n";
$exercicio=$exercicio+1;
echo"Digite o primeiro numero: ";
$num1=trim(fgets(STDIN));
echo"Digite o segundo numero: ";
$num2=trim(fgets(STDIN));
echo"Digite o terceiro numero: ";
$num3=trim(fgets(STDIN));
echo"Os numeros digitados em ordem decrescente são: \n";

if($num1>$num2 && $num1>$num3 && $num2>$num3){
    echo$num1,"\n",$num2,"\n",$num3;
}
     if($num1>$num2 && $num1>$num3 && $num3>$num2){
        echo$num1,"\n",$num3,"\n",$num2;
     }
        if($num2>$num1 && $num2>$num3 && $num1>$num3){
            echo$num2,"\n",$num1,"\n",$num3;
        }
            if($num2>$num1 && $num2>$num3 && $num3>$num1){
                echo$num2,"\n",$num3,"\n",$num1;

            }
                if($num3>$num1 && $num3>$num2 && $num2>$num1){
                    echo$num3,"\n",$num2,"\n",$num1;
                }
                    if($num3>$num1 && $num3>$num2 && $num1>$num2){
                        echo$num3,"\n",$num1,"\n",$num2;
                    }
//leia duas notas bimestrais e calcule a media de um aluno. Caso o valor seja maior ou igual a 6
//deve resultar "aprovado"" caso a nota seja maior ou igual a 4 resulte em recuperação. CAso a media seja 
//menor que 4 resulte em reprovado
echo"\n=======================exercicio ",$exercicio,"========================\n";
$exercicio=$exercicio+1;
echo"Qual a sua nota do 1 bimestre? ";
$nota1bi=trim(fgets(STDIN));
echo"Qual a sua nota do 2 bimestre? ";
$nota2bi=trim(fgets(STDIN));
$media=($nota1bi+$nota2bi)/2;
echo"Sua média é: ",$media;
if ($media>= 6.0){
    echo"\nAprovado!";
}  
else if($media>=4.0){
    echo"\nRecuperação!";
}
else{
    echo"\nReprovado!";
}
//que leia um numero de 1 a 7 e mostre o dia da semana correspondente considerando 1 igual a domingo.

echo"\n=======================exercicio ",$exercicio,"========================\n";
$exercicio=$exercicio+1;
echo"Digite um numero da semana de 1 a 7: ";
$dia=trim(fgets(STDIN));

switch($dia){
    case 1:
        echo"Domingo";
        break;
    case 2:
        echo"Segunda-feira";
        break;
    case 3:
        echo"Terça-feira";
        break;
    case 4:
        echo"Quarta-feira";
        break;
    case 5:
        echo"Quinta-feira";
        break;
    case 6:
        echo"Sexta-feira";
        break;
    case 7:
        echo"Sábado";
        break;
    default:
        echo"Dia inválido";
}


//verifique se um numero digitado é primo ou não
echo"\n=======================exercicio ",$exercicio,"========================\n";
$exercicio=$exercicio+1;
echo"Digite um numero para fazer a verificação: ";
$primo=trim(fgets(STDIN));
$verificacao=true;
// primos 2 3 5 7 
if ($primo<=1){
   $verificacao=false;
}   
    else{
        for ($i =2; $i <= sqrt($primo);$i++){
            if($primo % $i ==0){
                $verificacao=false;
                break;
            }
        }
    }
    
if ($verificacao){
    echo"O Numero:",$primo, " É Primo";
}
else{
    echo"O Numero:",$primo, " Não é Primo";
}

//que leia dois numeros decimais e uma letra
//para a letra 'a'deve retornar a adição dos dois numeros lidos
//para a letra 's'deve retornar a subtração dos dois numeros lidos
//para a letra 'd'deve retornar a divisao dos dois numeros lidos
//para a letra 'm'deve retornar a multiplicação dos dois numeros lidos
//para a letra 'r'deve retornar o resto da divisao dos dois numeros lidos
echo"\n=======================exercicio ",$exercicio,"========================\n";
$exercicio=$exercicio+1;
echo"Digite o 1 Numero: ";
$num1=trim(fgets(STDIN));
echo"Digite o 2 Numero: ";
$num2=trim(fgets(STDIN));
echo"Siga a tabela a seguir para efetuar uma operação matematica com os numero digitados:\n";
echo"digite a letra 'a' deve retornar a adição dos dois numeros lidos\n";
echo"digite a letra 's' deve retornar a subtração dos dois numeros lidos\n";
echo"digite a letra 'd' deve retornar a divisao dos dois numeros lidos\n";
echo"digite a letra 'm' deve retornar a multiplicação dos dois numeros lidos\n";
echo"digite a letra 'r' deve retornar o resto da divisao dos dois numeros lidos\n";
$math=trim(fgets(STDIN));

switch($math){
    case 'a':
        $resultado=$num1+$num2;
        echo"O resultado é: ",$resultado;
        break;
    case 's':
        $resultado=$num1-$num2;
        echo"O resultado é: ",$resultado;
        break;
    case 'd':
        $resultado=$num1/$num2;
        echo"O resultado é: ",$resultado;
        break;
    case 'm':
        $resultado=$num1*$num2;
        echo"O resultado é: ",$resultado;
        break;
    case 'r':
        $resultado=$num1%$num2;
        echo"O resultado é: ",$resultado;
        break;
    default:
    echo"Letra incorreta reinicie o programa e verifique se a letra esta em minuscula";
}

//leia o nome e senha, o programa deve verificar se os valores digitados correspondem a valores predefinidos tais como nome = admin
//e senha = 1234
echo"\n=======================exercicio ",$exercicio,"========================\n";
$exercicio=$exercicio+1;
$user='admin';
$senha=1234;
echo"Digite o nome do usuario: ";
$imputuser=trim(fgets(STDIN));

echo"Digite a senha do usuario: ";
$imputsenha=trim(fgets(STDIN));

if ($imputuser==$user){
    echo"\nUsuario está correto\n";
}
    else{
        echo"\nUsuario está incorreto\n";

    }
if($imputsenha==$senha){
    echo"\nSenha está correta\n";
}
    else{
        echo"\nSenha está incorreta\n";

}

//leia nome e salario de um funcionario. o programa deve aplicar um desconto de da seguinte forma
//acima de 5000 aplica desconto de 10%
//entre 2000 e 5000 aplica-se um desconto de 5%
//abaixo de 2000 aplica -se um desconto de 2%
echo"\n=======================exercicio ",$exercicio,"========================\n";
$exercicio=$exercicio+1;
echo"Digite o Nome do Funcionário: ";
$nomef=trim(fgets(STDIN));
echo"Digite o Salário do Funcionario: ";
$salario=trim(fgets(STDIN));

if($salario>5000){
    $desconto=($salario*0.1);
    $salario=$salario-$desconto;
    echo"O Funcionário ",$nomef," Teve um desconto de ",$desconto," E o salário ficou no valor de: ",$salario;  
}
else if($salario>=2000){
    $desconto=($salario*0.05);
    $salario=$salario-$desconto;
    echo"O Funcionário ",$nomef," Teve um desconto de ",$desconto," E o salário ficou no valor de: ",$salario;
}
else{
    $desconto=($salario*0.02);
    $salario=$salario-$desconto;
    echo"O Funcionário",$nomef," Teve um desconto de ",$desconto," E o salário ficou no valor de: ",$salario;
}

//leia 4 numeros e retorne os numeros em ordem crescente
echo"\n=======================exercicio ",$exercicio,"========================\n";
echo"Digite o 1 numero: ";
$num1=trim(fgets(STDIN));
echo"Digite o 2 numero: ";
$num2=trim(fgets(STDIN));
echo"Digite o 3 numero: ";
$num3=trim(fgets(STDIN));
echo"Digite o 4 numero: ";
$num4=trim(fgets(STDIN));
$numeros=[$num1,$num2,$num3,$num4];
sort($numeros);
echo"Numeros em ordem crescente: ".implode(", ", $numeros);

?>