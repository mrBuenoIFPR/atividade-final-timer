<?php
require_once("modelo/Sessao.php");
require_once("modelo/Tentativa.php");
require_once("modelo/Stats.php");
require_once("modelo/geradores/Scramble3x3.php");
require_once("modelo/geradores/Scramble4x4.php");
require_once("dao/SessaoDAO.php");
require_once("dao/TentativaDAO.php");

$sessaoDAO = new SessaoDAO();
$tentativaDAO = new TentativaDAO();

do {
    print "========< STACK >========\n"; // STACK = Sistema de Tratamento, Armazenamento e Catalogação de Kubos (sim, com K pra ficar legal)
    print " [1] Criar sessão\n";
    print " [2] Listar sessões\n";
    print " [3] Buscar sessão por ID\n";
    print " [4] Excluir sessão\n";
    print " [5] Adicionar tentativa\n";
    print " [0] Encerrar código\n";
    print "=============================\n";

    $opcao = readline("Escolha uma opção: ");

    switch ($opcao){

        case "1":
            $nome = readline("Nome da sessão: ");
            $modalidade = readline("Modalidade (3x3 ou 4x4): ");
            $data = readline("Data (AAAA-MM-DD): ");

            
            if ($modalidade != "3x3" && $modalidade != "4x4"){
                print "Modalidade inválida\n";
                break;
            }

            $sessao = new Sessao($nome, $modalidade, $data);

            $sessaoDAO->inserir($sessao);

            print "Sessão cadastrada. ID: " . $sessao->getId() . "\n";
            break;

        case "2":
            $sessoes = $sessaoDAO->listarTodos();

            foreach ($sessoes as $sessao) {
                print "\nID: " . $sessao->getId() . "\n";
                print "Nome: " . $sessao->getNome() . "\n";
                print "Modalidade: " . $sessao->getModalidade() . "\n";
                print "Data: " . $sessao->getData() . "\n";
            }

            if (count($sessoes) == 0) {
                print "Nenhuma sessão cadastrada\n";
            }
            break;

        case "3":
            $id = (int) readline("Informe o ID: ");

            $sessao = $sessaoDAO->buscarPorId($id);

            if ($sessao != null) {
                print "\nNome: " . $sessao->getNome() . "\n";
                print "Modalidade: " . $sessao->getModalidade() . "\n";
                print "Data: " . $sessao->getData() . "\n";

                $tentativas = $tentativaDAO->listarPorSessao($id);

                print "\nTentativas: " . count($tentativas) . "\n";

                foreach ($tentativas as $t) {
                    print "Nº " . $t->getNumero();
                    print " - Tempo: " . $t->getTempoFinal() . "\n";
                }
            } else {
                print "Sessão não encontrada\n";
            }
            break;

        case "4":
            $id = (int) readline("Informe o ID da sessão: ");

            $sessao = $sessaoDAO->buscarPorId($id);

            if ($sessao != null) {
                $sessaoDAO->excluir($id);
                print "Sessão excluída com sucesso\n";
            } else {
                print "Sessão não encontrada\n";
            }
            break;


        case "5":
            $id = (int) readline("Informe o ID da sessão: ");

            $sessao = $sessaoDAO->buscarPorId($id);

            if ($sessao != null) {

                $tentativas = $tentativaDAO->listarPorSessao($id);
                $numero = count($tentativas) + 1;

                if ($sessao->getModalidade() == "3x3") {
                    $gerador = new Scramble3x3();
                } else {
                    $gerador = new Scramble4x4();
                }

                $scramble = $gerador->gerarScramble();

                print "\nScramble da tentativa " . $numero . ":\n";
                print $scramble . "\n\n";

                $tempo = 0;

                $penalidade = readline("Penalidade (OK, +2 ou DNF): ");

                while ($penalidade != "OK" && $penalidade != "+2" && $penalidade != "DNF") {
                    print "Penalidade inválida\n";
                    $penalidade = readline("Penalidade (OK, +2 ou DNF): ");
                }

                if ($penalidade != "DNF") {
                    $tempo = (float) readline("Tempo da tentativa: ");
                }

                $tentativa = new Tentativa(
                    $numero,
                    $tempo,
                    $penalidade,
                    $scramble
                );

                $tentativaDAO->inserir($tentativa, $id);

                print "Tentativa cadastrada com sucesso\n";
            } else {
                print "Sessão não encontrada\n";
            }
            break;

        case "0":
            print "Muito obrigado por usar meu código\n";
            break;

        default:
            print "Opção inválida!\n";
    }
} while ($opcao != "0");
