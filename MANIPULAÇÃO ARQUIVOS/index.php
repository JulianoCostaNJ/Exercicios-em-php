<?php
//aluno: Juliano henrique costa
//data: 23/10/2023
//descrição: Exercícios de manipulação de arquivos em PHP


// 1 – Monte um programa para controlar as notas de alunos de uma determinada matéria.
//  O objetivo é armazenar os nome e as notas bimestrais dos alunos num arquivo chamado 
// alunos.txt
//  Os dados deve estar no formato nome;nota1;nota2
//  O programa precisa ter quatro funções: 
// • adicionarAluno(string $nome, float $nota1, float $nota2)
//  • listarTodos() que retorna a lista de todos os alunos por ordem alfabética e suas 
// respectivas notas;
//  • listarAluno(string $nome) que retornar apenas o aluno especificado e suas respectivas 
// notas
//  • excluirAluno(string $usuario) que exclui um determinado Aluno
//  • verificarStatus() que apresenta a lista de alunos e o status de aprovado, em 
// recuperação ou reprovado.
//  • listarAlunosAcima(float $media) que lista todos os alunos com media maior ou igual ao 
// parâmetro correspondente.
//  • alterarNotaAluno(string $nome, float $nota1, float $nota2) que altera a nota1 ou nota2 
// de um determinado aluno
$caminho="C://Users//juhc3//Desktop//faculdade//PROFESSOR CORCINI//JULIANO//MANIPULAÇÃO ARQUIVOS//";
$arquivo="alunos.txt";
$fp=fopen($caminho.$arquivo,"a+");
if($fp==false)
    echo"Erro ao criar ou ler o arquivo: $arquivo";
else{
    function listarTodos(&$alunos){
        usort($alunos,function($a,$b){
            return strcmp($a['nome'],$b['nome']);
        });
        foreach($alunos as $aluno){
            echo"Nome: ".$aluno['nome'].PHP_EOL;
            echo"Nota1: ".$aluno['nota1'].PHP_EOL;
            echo"Nota2: ".$aluno['nota2'].PHP_EOL;
        }
    }
    function listarAluno($alunos,$nome){
        foreach($alunos as $aluno){
            if($aluno['nome']==$nome){
                echo"Nome: ".$aluno['nome'].PHP_EOL;
                echo"Nota1: ".$aluno['nota1'].PHP_EOL;
                echo"Nota2: ".$aluno['nota2'].PHP_EOL;
                return;
            }
        }
        echo"Aluno não encontrado!".PHP_EOL;
    }
    function excluirAluno(&$alunos,$nome){
        foreach($alunos as $index=>$aluno){
            if($aluno['nome']==$nome){
                unset($alunos[$index]);
                echo"Aluno excluído com sucesso!".PHP_EOL;
                return;
            }
        }
        echo"Aluno não encontrado!".PHP_EOL;
    }
    function alterarNotaAluno(&$alunos,$nome,$nota1,$nota2){
        foreach($alunos as $index=>$aluno){
            if($aluno['nome']==$nome){
                $alunos[$index]['nota1']=$nota1;
                $alunos[$index]['nota2']=$nota2;
                echo"Notas alteradas com sucesso!".PHP_EOL;
                return;
            }
        }
        echo"Aluno não encontrado!".PHP_EOL;
    }
     $alunos=[
        ["nome"=>"Juliano","nota1"=>7.0,"nota2"=>8.0],
        ["nome"=>"Ana","nota1"=>6.0,"nota2"=>5.2],
        ["nome"=>"Carlos","nota1"=>4.5,"nota2"=>3.1],
        ["nome"=>"Beatriz","nota1"=>9.5,"nota2"=>10.0],
        ["nome"=>"Pedro","nota1"=>8.5,"nota2"=>7.1]
    ];
    do{
        echo"=========================".PHP_EOL.
        "O que deseja fazer?".PHP_EOL.
        "(1)Adicionar aluno".PHP_EOL.
        "(2)Listar todos".PHP_EOL.
        "(3)Buscar Aluno".PHP_EOL.
        "(4)Excluir Aluno".PHP_EOL.
        "(5)Verificar Status".PHP_EOL.
        "(6)Listar Alunos Acima".PHP_EOL.
        "(7)Alterar Nota Aluno".PHP_EOL.
        "(8)Salvar/Sair".PHP_EOL;
        echo"Digite uma opção: ";
        $opcao=trim(fgets(STDIN));
        switch($opcao){
            case 1:
                echo"Digite o nome do aluno: ";
                $nome=trim(fgets(STDIN));
                echo"Digite a nota1 do aluno, ".$nome.": ";
                $nota1=trim(fgets(STDIN));
                echo"Digite a nota2 do aluno, ".$nome.": ";
                $nota2=trim(fgets(STDIN));
                $alunos[]=["nome"=>$nome,"nota1"=>$nota1,"nota2"=>$nota2];
                
                break;
            case 2:
                listarTodos($alunos);
                echo"Organizado por ordem alfabética: ".PHP_EOL;
                break;
            case 3:
                echo"Digite o nome do aluno a ser buscado: ";
                $nome=trim(fgets(STDIN));
                listarAluno($alunos,$nome);
                break;
            case 4:
                echo"Digite o nome do aluno a ser excluído: ";
                $nome=trim(fgets(STDIN));
                excluirAluno($alunos,$nome);
                break;
            case 5:
                foreach($alunos as $aluno){
                    $media=($aluno['nota1']+$aluno['nota2'])/2;
                    echo"Nome: ".$aluno['nome'].PHP_EOL;
                    echo"Media: ".$media.PHP_EOL;
                    if($media>=7){
                        echo"Status: Aprovado".PHP_EOL;
                    }elseif($media>=5){
                        echo"Status: Recuperação".PHP_EOL;
                    }else{
                        echo"Status: Reprovado".PHP_EOL;
                    }
                }
                break;
            case 6:
                echo"Digite a média mínima: ";
                $mediaMinima=trim(fgets(STDIN));
                foreach($alunos as $aluno){
                    $media=($aluno['nota1']+$aluno['nota2'])/2;
                    if($media>=$mediaMinima){
                        echo"Nome: ".$aluno['nome'].PHP_EOL;
                        echo"Media: ".$media.PHP_EOL;
                    }
                }
                break;
            case 7:
                echo"Digite o nome do aluno a ter a nota alterada: ";
                $nome=trim(fgets(STDIN));
                echo"Digite a nova nota1: ";
                $nota1=trim(fgets(STDIN));
                echo"Digite a nova nota2: ";
                $nota2=trim(fgets(STDIN));
                alterarNotaAluno($alunos,$nome,$nota1,$nota2);
                break;
            case 8:
                echo"Salvando e saindo do programa.".PHP_EOL;
                ftruncate($fp,0);
                rewind($fp);
                foreach($alunos as $linha){
                    $linhas=implode(";",$linha).PHP_EOL;
                    fwrite($fp,$linhas);
                }
                fclose($fp);
                break;
            default:
                echo"Opção inválida!";
        }
    }while($opcao!=8);
}
//  2 – Monte um programa para controlar as Tarefas por usuário.
//  O objetivo é gerenciar as tarefas simples num arquivo chamado tarefas.txt.
//  Os dados deve estar no formato 
// usuario;descricao;concluida(0|1)
//  O programa precisa ter as seguintes funções: 
// • adicionarTarefa($usuario,$descricao) que adiciona a tarefa com concluida=0;
//  • listarTarefas($usuario) que retorna as tarefas do usuário;
//  • marcarConcluida($usuario, $descricao) que altera o estado para 1
//  • excluirTarefa($usuario, $descricao) que exluir uma determinada tarefa de um 
// determinado usuário
$arquivo="tarefas.txt";
$fp=fopen($caminho.$arquivo,"a+");
if($fp==false)
    echo"Erro ao criar ou ler o arquivo: $arquivo";
else{
    $tarefas=[
        ["usuario"=>"juliano",
        "descricao"=>"Estudar PHP",
        "concluida"=>0],
        ["usuario"=>"ana",
        "descricao"=>"Fazer compras",
        "concluida"=>1],
        ["usuario"=>"carlos",
        "descricao"=>"Limpar a casa",
        "concluida"=>0]
    ];
    function adicionarTarefa(&$tarefas,$usuario,$descricao){
        $tarefas[]=[
            "usuario"=>$usuario,
            "descricao"=>$descricao,
            "concluida"=>0];
        echo"Tarefa adicionada com sucesso!".PHP_EOL;
        return;
    }
    function listarTarefas($tarefas,$usuario){
        
        foreach($tarefas as $tarefa){
            if($tarefa["usuario"]==$usuario){
                $status=$tarefa["concluida"]==1?"Concluída":"Pendente";
                echo"- ".$tarefa["descricao"]." [$status]".PHP_EOL;
            }
        }
        return;
    }
    function marcarConcluida(&$tarefas,$usuario,$descricao){
        foreach($tarefas as &$tarefa){
            if($tarefa["usuario"]==$usuario && $tarefa["descricao"]==$descricao){
                $tarefa["concluida"]=1;
                echo"Tarefa marcada como concluída!".PHP_EOL;
                return;
            }
        }
        echo"Tarefa não encontrada!".PHP_EOL;
    }
    function excluirTarefa(&$tarefas,$usuario,$descricao){
        foreach($tarefas as $index => $tarefa){
            if($tarefa["usuario"]==$usuario && $tarefa["descricao"]==$descricao){
                unset($tarefas[$index]);
                echo"Tarefa excluída com sucesso!".PHP_EOL;
                return;
            }
        }
        echo"Tarefa não encontrada!".PHP_EOL;
    }
    echo"===================Gerenciador de Tarefas===================".PHP_EOL;
    do{
        echo"Ações disponíveis:".PHP_EOL.
        "1. Adicionar Tarefa".PHP_EOL.
        "2. Listar Tarefas".PHP_EOL.
        "3. Marcar Tarefa como Concluída".PHP_EOL.
        "4. Excluir Tarefa".PHP_EOL.
        "5. Sair".PHP_EOL;
        echo"Digite o número da ação desejada: ";
        $opcao=trim(fgets(STDIN));

        switch($opcao){
                case 1:
                    echo"Digite o nome do usuário: ";
                    $usuario=trim(fgets(STDIN));
                    echo"Digite a descrição da tarefa: ";
                    $descricao=trim(fgets(STDIN));
                    adicionarTarefa($tarefas,$usuario,$descricao);
                    break;
                case 2:
                    echo"Digite o nome do usuário: ";
                    $usuario=trim(fgets(STDIN));
                    listarTarefas($tarefas,$usuario);
                    break;
                case 3:
                    echo"Digite o nome do usuário: ";
                    $usuario=trim(fgets(STDIN));
                    echo"Digite a descrição da tarefa: ";
                    $descricao=trim(fgets(STDIN));
                    marcarConcluida($tarefas,$usuario,$descricao);
                    break;
                case 4:
                    echo"Digite o nome do usuário: ";
                    $usuario=trim(fgets(STDIN));
                    echo"Digite a descrição da tarefa: ";
                    $descricao=trim(fgets(STDIN));
                    excluirTarefa($tarefas,$usuario,$descricao);
                    break;
                case 5:
                    echo"Sair e salvar arquivo completo".PHP_EOL;
                    ftruncate($fp,0);
                    rewind($fp);
                    foreach($tarefas as $linha){
                        $linhas=implode(";",$linha).PHP_EOL;
                        fwrite($fp,$linhas);
                    }
                    fclose($fp);
                    break;
                default:
                    echo"Opção inválida!".PHP_EOL;
                }
                
    }while($opcao!=5);
}
//  3 – Monte um programa para controlar uma lista de funcionários com seus respectivos 
// cargos e salários. O arquivo deve ser chamado de funcionários.txt
//  Os dados deve estar no formato 
// nome;cargo(ADM|GER);salário;ativo(0|1)
//  O programa precisa ter as seguintes funções: 
// • adicionarFuncionario(string $nome, string $cargo, float $salario, bool $ativo = 1)
//  • listarFuncionarios($cargo) que retorna a lista de todos os funcionário com um 
// determinado cargo e seus respectivos salários. Caso o parâmetro seja igual a “ALL”, o 
// programa deve apresentar todos os funcionarios;
//  • inativarFuncionario(string $nome) deve mudar o status do funcionário para inativo, isto 
// é 0
//  • ativarFuncionario(string $nome) deve mudar o status do funcionário para ativo, isto é 1
//  • listarPorStatus(bool $ativo) que apresenta a lista de funcionários com status igual o 
// passado por parâmetro
//  • aumentarSalario() deve alterar o valor dos salários com base na seguinte regra: para 
// cargo = ADM => 10% // para cargo = GER => 5% 
$arquivo="funcionarios.txt";
$fp=fopen($caminho.$arquivo,"a+");
if($fp==false)
    echo"Erro ao criar ou ler o arquivo: $arquivo";
else{
    $funcionarios=[
        ["nome"=>"Juliano",
        "cargo"=>"ADM",
        "salario"=>5000.00,
        "ativo"=>1],
        ["nome"=>"Ana",
        "cargo"=>"GER",
        "salario"=>7000.00,
        "ativo"=>1],
        ["nome"=>"Carlos",
        "cargo"=>"ADM",
        "salario"=>4500.00,
        "ativo"=>0]
    ];
    function adicionarFuncionario(&$funcionarios,$nome, $cargo, $salario, $ativo = 1){
    $funcionarios[] = [
        "nome" => $nome,
        "cargo" => $cargo,
        "salario" => $salario,
        "ativo" => $ativo
    ];
    echo "Funcionário adicionado com sucesso!".PHP_EOL;
    return $funcionarios;
    }
    function listarFuncionarios($cargo, $funcionarios){
        foreach($funcionarios as $funcionario){
            if($cargo == "ALL" || $funcionario["cargo"] == $cargo){
                echo "Nome: " . $funcionario["nome"] . 
                " - Cargo: " . $funcionario["cargo"] . 
                " - Salário: " . $funcionario["salario"] . PHP_EOL;
            }
        }
    }
    function inativarFuncionario($nome, &$funcionarios){
        foreach($funcionarios as &$funcionario){
            if($funcionario["nome"] == $nome){
                $funcionario["ativo"] = 0;
                echo "Funcionário inativado com sucesso!".PHP_EOL;
                return;
            }
        }
        echo "Funcionário não encontrado!".PHP_EOL;
    }
    function ativarFuncionario($nome, &$funcionarios){
        foreach($funcionarios as &$funcionario){
            if($funcionario["nome"] == $nome){
                $funcionario["ativo"] = 1;
                echo "Funcionário ativado com sucesso!".PHP_EOL;
                return;
            }
        }
        echo "Funcionário não encontrado!".PHP_EOL;
    }
    function listarPorStatus($ativo, $funcionarios){
        foreach($funcionarios as $funcionario){
            if($funcionario["ativo"] == $ativo){
                echo "Nome: " . $funcionario["nome"] . 
                " - Cargo: " . $funcionario["cargo"] . 
                " - Salário: " . $funcionario["salario"] . PHP_EOL;
            }
        }
    }
    function aumentarSalario(&$funcionarios){
        foreach($funcionarios as &$funcionario){
            if($funcionario["cargo"] == "ADM"||$funcionario["cargo"] == "adm"){
                $funcionario["salario"] *= 1.10;
            } elseif($funcionario["cargo"] == "GER"||$funcionario["cargo"] == "ger"){
                $funcionario["salario"] *= 1.05;
            }
            
        }
        echo "Salários atualizados com sucesso!".PHP_EOL;
    }
    echo "===================Gerenciador de Funcionários===================".PHP_EOL;
    echo "Ações disponíveis:".PHP_EOL.
    "1. Adicionar Funcionário".PHP_EOL.
    "2. Listar Funcionários por Cargo".PHP_EOL.
    "3. Inativar Funcionário".PHP_EOL.
    "4. Ativar Funcionário".PHP_EOL.
    "5. Listar Funcionários por Status".PHP_EOL.
    "6. Aumentar Salário".PHP_EOL.
    "7. Sair".PHP_EOL;
    do{
        echo "Escolha uma ação: ";
        $acao = trim(fgets(STDIN));
        switch($acao){
            case 1:
                echo "Nome: ";
                $nome = trim(fgets(STDIN));
                echo "Cargo (ADM|GER): ";
                $cargo = trim(fgets(STDIN));
                echo "Salário: ";
                $salario = trim(fgets(STDIN));
                echo"Ativo ou inativo? (1 para ativo, 0 para inativo): ";
                $ativo=trim(fgets(STDIN));
                adicionarFuncionario($funcionarios,$nome,$cargo,$salario,$ativo);
                break;
            case 2:
                echo "Cargo (ADM|GER): ";
                $cargo = trim(fgets(STDIN));
                listarFuncionarios($cargo, $funcionarios);
                break;
            case 3:
                echo "Nome do Funcionário a inativar: ";
                $nome = trim(fgets(STDIN));
                inativarFuncionario($nome, $funcionarios);
                break;
            case 4:
                echo "Nome do Funcionário a ativar: ";
                $nome = trim(fgets(STDIN));
                ativarFuncionario($nome, $funcionarios);
                break;
            case 5:
                echo "Status (1 para ativo, 0 para inativo): ";
                $ativo = intval(trim(fgets(STDIN)));
                listarPorStatus($ativo, $funcionarios);
                break;
            case 6:
                aumentarSalario($funcionarios);
                break;
            case 7:
                echo"Sair e salvar arquivo completo".PHP_EOL;
                ftruncate($fp,0);
                rewind($fp);
                foreach($funcionarios as $funcionario){
                fwrite($fp,implode(";",$funcionario).PHP_EOL);
                }
                fclose($fp);
                break;
            default:
                echo "Ação inválida. Tente novamente.".PHP_EOL;
        }
    }while($acao != 7);
}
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
$arquivo="despesasAno.txt";
$fp=fopen($caminho.$arquivo,"a+");
if($fp==false)
    echo"Erro ao criar ou ler o arquivo: $arquivo";
else{
    $despesa=[
        ["descricao"=>"Aluguel",
        "mes"=>11,
        "valor"=>1000.00],
        ["descricao"=>"Luz",
        "mes"=>11,
        "valor"=>150.00],
        ["descricao"=>"Internet",
        "mes"=>11,
        "valor"=>100.00]
    ];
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
    "5 - Listar despesas de um mês".PHP_EOL.
    "6 - Salva e sair".PHP_EOL;
    do{
    echo"Escolha uma opção: ";
    $opcao=trim(fgets(STDIN));
    switch($opcao){
        case 1:
            echo"Adicionar despesa: ".PHP_EOL;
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
            foreach($despesa as $d){
                fwrite($fp,implode(";",$d).PHP_EOL);
            }
            fclose($fp);


        break;
        default:
            echo"Opção inválida!".PHP_EOL;
            break;
    }
    }while($opcao!=6);
}
//  5 – Monte um programa para controlar a lista de compras de uma pessoa num 
// supermercado. O arquivo deve ser chamado de compras.txt
//  Os dados deve estar no formato  descricao;preco:qtde
//  O programa precisa ter as seguintes funções: 
// • adicionarItem(string $descricao, float $preco, $int qtde)
//  • alterarItem(string $descricao, float $preco, $int qtde) – altera o preco ou a quatidade de 
// um determinado produto
//  • excluirItem(string $descrição)
//  • existeItem(string $descrição) deve retornar true (se o produto existir) ou false caso 
// contrário
//  • listarItens(string $descricao)
//  • totalCompra() deve retornar o valor total da compra 
$arquivo="compras.txt";
$fp=fopen($caminho.$arquivo,"a+");
if($fp==false)
    echo"Erro ao criar ou ler o arquivo: $arquivo";
else{
    $itens=[
        ["descricao"=>"Arroz",
        "preco"=>20.00,
        "qtde"=>2],
        ["descricao"=>"Feijão",
        "preco"=>8.00,
        "qtde"=>3],
        ["descricao"=>"Macarrão",
        "preco"=>5.00,
        "qtde"=>4]
    ];
    function adicionarItem(&$itens,$descricao,$preco,$qtde){
        $itens[]=[
            "descricao"=>$descricao,
            "preco"=>$preco,
            "qtde"=>$qtde
        ];
    }
    function alterarItem(&$itens,$descricao,$preco,$qtde){
        foreach($itens as $chave => $d){
            if($d["descricao"]==$descricao){
                $itens[$chave]["preco"]=$preco;
                $itens[$chave]["qtde"]=$qtde;
            }
        }
    }
    function excluirItem(&$itens,$descricao){
        foreach($itens as $chave => $d){
            if($d["descricao"]==$descricao){
                unset($itens[$chave]);
            }
        }
    }
    function existeItem($itens,$descricao){
        foreach($itens as $d){
            if($d["descricao"]==$descricao){
                return true;
            }
        }
        return false;
    }
    function listarItens($itens){
        foreach($itens as $d){
                echo"Descrição: ".$d["descricao"].
                " - Preço: ".$d["preco"].
                " - Quantidade: ".$d["qtde"].PHP_EOL;
        }
    }
    function totalCompra($itens){
        $total=0;
        foreach($itens as $d){
            $total+=$d["preco"]*$d["qtde"];
        }
        return $total;
    }
    echo"=============menu compras=========".PHP_EOL;
    echo"1 - Adicionar item".PHP_EOL.
    "2 - Alterar item".PHP_EOL.
    "3 - Excluir item".PHP_EOL.
    "4 - Verificar se item existe".PHP_EOL.
    "5 - Listar itens".PHP_EOL.
    "6 - Total da compra".PHP_EOL.
    "7 - Salva e sair".PHP_EOL;
    $itens[]=[];
    do{
        echo"Escolha uma opção: ";
        $opcao=trim(fgets(STDIN));
        switch($opcao){
            case 1:
                echo"Adicionar item: ".PHP_EOL;
                echo"Descrição: ";
                $descricao=trim(fgets(STDIN));
                echo"Preço: ";
                $preco=trim(fgets(STDIN));
                echo"Quantidade: ";
                $qtde=trim(fgets(STDIN));
                adicionarItem($itens,$descricao,$preco,$qtde);
                break;
            case 2:
                echo"Alterar item: ".PHP_EOL;
                echo"Descrição: ";
                $descricao=trim(fgets(STDIN));
                echo"Novo Preço: ";
                $preco=trim(fgets(STDIN));
                echo"Nova Quantidade: ";
                $qtde=trim(fgets(STDIN));
                alterarItem($itens,$descricao,$preco,$qtde);
                break;
            case 3:
                echo"Excluir item: ".PHP_EOL;
                echo"Descrição: ";
                $descricao=trim(fgets(STDIN));
                excluirItem($itens,$descricao);
                break;
            case 4:
                echo"Verificar se item existe: ".PHP_EOL;
                echo"Descrição: ";
                $descricao=trim(fgets(STDIN));
                if(existeItem($itens,$descricao))
                    echo"Item existe!".PHP_EOL;
                else
                    echo"Item não existe!".PHP_EOL;
                break;
            case 5:
                echo"Listar itens: ".PHP_EOL;
                listarItens($itens);
                break;
            case 6:
                echo"Total da compra: ".PHP_EOL;
                $total=totalCompra($itens);
                echo"Total: ".$total.PHP_EOL;
                break;
            case 7:
                echo"Sair e salvar arquivo completo".PHP_EOL;
                ftruncate($fp,0);
                rewind($fp);
                foreach($itens as $d){
                    fwrite($fp,implode(";",$d).PHP_EOL);
                }
                fclose($fp);
            break;
            default:
                echo"Opção inválida!".PHP_EOL;
                break;

        }
    }while($opcao!=7);
}
?>