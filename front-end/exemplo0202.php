<?php

$num1=$_POST["num1"];
$num2=$_POST["num2"];

for($i=$num1; $i<=$num2; $i++){
    if($i % 2 == 0 && $i %7 ==0){
        echo "Numero: $i é multiplo de 2 e de 7 <br>";    
    }
}