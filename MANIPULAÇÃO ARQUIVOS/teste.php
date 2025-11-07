<?php
//  4 – Monte um programa para controlar as contas/gastos mensais de uma pessoa num 
// determinado ano. O arquivo deve ser chamado de despesasAno.txt
//  Os dados deve estar no formato 
// descricao;mes;valor
//  O programa precisa ter as seguintes funções: 
// • adicionarDespesa(string $descricao, int $mes, float $valor)
//  • excluirDespesa(string $descrição, int $mes) que deve excluir uma determinada 
// despesa de um mês específico;
//  • existeDespesa(string $descrição, int $mes) que deve verificar se uma despesa já foi 
// cadastrada para um determinado mes
//  • alteraValorDespesa(string $descricao, int $mes, float $valor)  que deve mudar o valor 
// da despesa de um determinado mes
//  • listarDespesas(int $mes) deve mostrar todas as despesas do mês informado e totalizar 
// o valor
function adicionarDespesa(&$despesa,$descricao,$mes,$valor,$fp){
    $despesa[]=[
        "descricao"=>$descricao,
        "mes"=>$mes,
        "valor"=>$valor
    ];
    foreach($despesa as $d)
    fwrite($fp,implode(";",$d).PHP_EOL);
}
function excluirDespesa(&$despesa,$descricao,$mes,$fp){
    foreach($despesa as $chave => $d){
        if($d["descricao"]==$descricao && $d["mes"]==$mes){
            unset($despesa[$chave]);
        }
    }
    //Reescreve o arquivo
    ftruncate($fp,0);
    rewind($fp);
    foreach($despesa as $d)
        fwrite($fp,implode(";",$d).PHP_EOL);
}
function existeDespesa($despesa,$descricao,$mes){
    foreach($despesa as $d){
        if($d["descricao"]==$descricao && $d["mes"]==$mes){
            return true;
        }
    }
    return false;
}
function alteraValorDespesa(&$despesa,$descricao,$mes,$valor,$fp){
    foreach($despesa as $chave => $d){
        if($d["descricao"]==$descricao && $d["mes"]==$mes){
            $despesa[$chave]["valor"]=$valor;
        }
    }
    //Reescreve o arquivo
    ftruncate($fp,0);
    rewind($fp);
    foreach($despesa as $d)
        fwrite($fp,implode(";",$d).PHP_EOL);
}
function listarDespesas($despesa,$mes){
    $total=0;
    foreach($despesa as $d){
        if($d["mes"]==$mes){
            echo"Descrição: ".$d["descricao"]." - Valor: ".$d["valor"].PHP_EOL;
            $total+=$d["valor"];
        }
    }
    echo"Total de despesas do mês $mes: $total".PHP_EOL;
}
echo"=============menu despesas=========".PHP_EOL;
echo"1 - Adicionar despesa".PHP_EOL.
"2 - Excluir despesa".PHP_EOL.
"3 - Verificar se despesa existe".PHP_EOL.
"4 - Alterar valor despesa".PHP_EOL.
"5 - Listar despesas de um mês".PHP_EOL;
do{
echo"Escolha uma opção: ";
$opcao=trim(fgets(STDIN));
switch($opcao){
    case 1:
        echo"Adicionar despesa: ".PHP_EOL;
        $despesa=[];
        echo"Descrição: ";
        $descricao=trim(fgets(STDIN));
        echo"mes: ";
        $mes=trim(fgets(STDIN));
        echo"Valor: ";
        $valor=trim(fgets(STDIN));
        adicionarDespesa($despesa,$descricao,$mes,$valor,$fp);
        break;
    case 2:
        echo"Excluir despesa: ".PHP_EOL;
        echo"Descrição: ";
        $descricao=trim(fgets(STDIN));
        echo"mes: ";
        $mes=trim(fgets(STDIN));
        excluirDespesa($despesa,$descricao,$mes,$fp);
        break;
    case 3:
        echo"Verificar se despesa existe: ".PHP_EOL;
        echo"Descrição: ";
        $descricao=trim(fgets(STDIN));
        echo"mes: ";
        $mes=trim(fgets(STDIN));
        if(existeDespesa($despesa,$descricao,$mes))
            echo"Despesa existe!".PHP_EOL;
        else
            echo"Despesa não existe!".PHP_EOL;
        break;
    case 4:
        echo"Alterar valor despesa: ".PHP_EOL;
        echo"Descrição: ";
        $descricao=trim(fgets(STDIN));
        echo"mes: ";
        $mes=trim(fgets(STDIN));
        echo"Novo valor: ";
        $valor=trim(fgets(STDIN));
        alteraValorDespesa($despesa,$descricao,$mes,$valor,$fp);
        break;
    case 5:
        echo"Listar despesas de um mês: ".PHP_EOL;
        echo"mes: ";
        $mes=trim(fgets(STDIN));
        listarDespesas($despesa,$mes);
        break;
    case 6:
        echo"Sair e salvar arquivo completo".PHP_EOL;
        ftruncate($fp,0);
        rewind($fp);
        foreach($despesa as $d)
            fwrite($fp,implode(";",$d).PHP_EOL);

    break;
    default:
        echo"Opção inválida!".PHP_EOL;
        break;
}
}while($opcao!=6);
?>