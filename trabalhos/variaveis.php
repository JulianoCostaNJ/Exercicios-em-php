<?php
//Autor: Juliano Henrique Costa
//CURSO E turno: ADS NOTURNO
//PERIODO: 2ºPERIODO
//Data:24/08/2025
//Assunto: resolução dos exercicios Cap2


//EXE01 Escreva um programa que, com base em uma temperatura em graus Celsius, a converta e exiba em:
//Kelvin (F) Réaumur (Re) Rankine (Ra) Fahrenheit (F)
//Utilize as fórmulas:
//F = C * 1.8 + 32
//K = C + 273.15
//Re = C * 0.8
//Ra = C * 1.8 + 459.67
echo"\n========================EXERCÍCIO NUMERO 1===========================\n";
echo"Qual a temperatura em graus Celsius?\n ";
$Celsius = trim(fgets(STDIN));
$F= $Celsius * 1.8+32;
$K=$Celsius+ 273.15;
$Re=$Celsius * 0.8;
$Ra=$Celsius * 1.8 + 459.67;

echo"a temperatura em Kelvin é: ",$K;
echo"\na temperatura em Réaumur é: ",$Re;
echo"\na temperatura em Rankine é: ",$Ra;
echo"\na temperatura em Fahrenheit é: ",$F;

//EXE02 Escreva um programa que calcule a média de um aluno com base em suas quatro notas bimestrais.
//O resultado deve ser armazenado na variável media.
//O valor de media deve ser apresentado no terminal.
echo"\n========================EXERCÍCIO NUMERO 2===========================\n";

echo"\nDigite a Nota do 1ºBimestre: ";
$Nota1bi = trim(fgets(STDIN));

echo"\nDigite a Nota do 2ºBimestre: ";
$Nota2bi = trim(fgets(STDIN));

echo"\nDigite a Nota do 3ºBimestre: ";
$Nota3bi = trim(fgets(STDIN));

echo"\nDigite a Nota do 4ºBimestre: ";
$Nota4bi = trim(fgets(STDIN));

$MediaNota=($Nota1bi+$Nota2bi+$Nota3bi+$Nota4bi)/4;

echo"Sua média é: ",$MediaNota;

//EXE03 Escreva um programa que calcule os gastos com alimentação e transporte de um aluno durante um mês.
//Apresente o resultado total e a média diária.
echo"\n========================EXERCÍCIO NUMERO 3===========================\n";

echo"\nQual foi o gasto mensal em transporte? ";
$Transporte = trim(fgets(STDIN));
echo"Qual foi o gasto mensal em alimentação? ";
$Alimentacao = trim(fgets(STDIN));

$Mensal=$Transporte+$Alimentacao;
$MediaDiaria=$Mensal/30;

echo"\nO Gasto  mensal total foi de: R$".number_format($Mensal,2,'.',',');
echo"\nA média de Gasto diaria foi de: R$".number_format($MediaDiaria,2,'.',',');


//EXE04 Escreva um programa para determinar a quantidade de cavalos necessários para levantar uma massa de m quilogramas...
//a uma altura de h metros em t segundos.
//Considere:
//cavalos = (m * h / t) / 745.6999
echo"\n========================EXERCÍCIO NUMERO 4===========================\n";

echo"\nQual a Massa a ser levantada?: ";
$m = trim(fgets(STDIN));
echo"\nQual a Altura que a Massa vai ser levantada?: ";
$h = trim(fgets(STDIN));
echo"\nEm quanto tempo?: ";
$t= trim(fgets(STDIN));
$Cavalos=($m*$h/$t)/745.6999;
echo"\nA quantidade de cavalos para levantar isso nessa velocidade é de: ".number_format($Cavalos,2);


//EXE05 Escreva um programa para calcular e apresentar o volume de uma lata de óleo.
//Use a fórmula: V = 3.14159 * R * R * A
//Onde:
//V = volume
//R = raio da lata
//A = altura da lata
echo"\n========================EXERCÍCIO NUMERO 5===========================\n";

echo"\nQual o raio da lata?:  ";
$R = trim(fgets(STDIN));
echo"\nQual a altura da lata?:  ";
$A = trim(fgets(STDIN));
$volume=3.14159*$R*$R*$A;
echo"\nO Volume da lata é de: ".number_format($volume, 2);

//EXE06 Escreva um programa que calcule o valor gasto de combustível em um percurso.
//Considere: Valor do litro do combustível = R$ 6,50
//Consumo do carro = 12 km/litro
echo"\n========================EXERCÍCIO NUMERO 6===========================\n";

echo"\nQuantos KM foram percorridos com o veiculo?:   ";
$km= trim(fgets(STDIN));
$valor=(6.5/12)*$km;
echo"\nO valor gasto foi de:  R$".number_format($valor, 2,'.','.');

//EXE07 Faça um programa que, dada a idade de uma pessoa expressa em anos, meses e dias, mostre-a expressa em dias.
//Considere:
//1 ano = 365 dias
//1 mês = 30 dias
//Exemplo:
//3 anos, 2 meses e 15 dias = 1170 dias
echo"\n========================EXERCÍCIO NUMERO 7===========================\n";

echo"\nQuantos anos que você tem?: ";
$anascimento= trim(fgets(STDIN));
echo"\nQuantos meses que você tem?: ";
$mnascimento= trim(fgets(STDIN));
echo"\n quantos dias você tem?: ";
$dnacimento= trim(fgets(STDIN));
$diasdevida=($anascimento*365)+($mnascimento*30)+$dnacimento;

echo"\nVocê tem ",$anascimento," anos, ",$mnascimento," meses, ",$dnacimento," dias = ", $diasdevida," dias";


//EXE08 Faça um programa que:
//Calcule a média aritmética dos números 8, 9 e 7.
//Calcule a média dos números 4, 5 e 6.
//Some as duas médias.
//Calcule a média das médias.
echo"\n========================EXERCÍCIO NUMERO 8===========================\n";
$mediaari=(8+9+7)/3;
$mediaari2=(4+5+6)/3;
$somadasmedias=$mediaari+$mediaari2;
$mediadasmedias=$somadasmedias/2;

echo"\nDado os valores 8,9 e 7 a média é:  ",$mediaari;
echo"\nE dado os valores 4,5 e 6 a media é ",$mediaari2;
echo"\na soma das médias é: ",$somadasmedias;
echo"\nA media das medias é: ",$mediadasmedias;

//EXE09 Escreva um programa que, dado o valor de um carro com depreciação de 7% ao ano, mostre o valor de venda durante 10 anos.
//Considere também o mesmo valor aplicado em um investimento básico com correção de 7%.
//O programa deve mostrar:
//O valor do carro a cada ano
//O valor do investimento a cada ano
//A diferença entre eles em cada ano
echo"\n========================EXERCÍCIO NUMERO 9===========================\n";

echo"\nQual o valor do carro?: ";
$valorcarro= trim(fgets(STDIN));
$valorinvestimento= $valorcarro;
$cadaano=1;
do{
echo"\n\n====================================ANO ",$cadaano;
$valorcarro=$valorcarro-($valorcarro*0.07);
$valorinvestimento=$valorinvestimento+($valorinvestimento*0.07);
$diferenca=$valorinvestimento-$valorcarro;
$cadaano=$cadaano+1;
echo"\no valor do carro será de: R$".number_format($valorcarro, 2,',','.');
echo"\no valor do investimento será de: R$".number_format($valorinvestimento, 2,',','.');
echo"\na diferença entre eles é de: R$".number_format($diferenca, 2,',','.');
}while($cadaano<=10);


//EXE10 Escreva um programa que, dado o salário de um usuário, calcule quantos salários mínimos ele ganha.
//Considere: 1 salário mínimo (SM) = R$ 1210,00
echo"\n========================EXERCÍCIO NUMERO 10===========================\n";

echo"\nQual o salario?: ";
$Salario= trim(fgets(STDIN));
$SM=$Salario/1210;
echo"\nO usuario recebe ".number_format($SM, 2)," salarios minimo";
?>