<?php

require_once("util/Conexao.php");
require_once("modelo/Jogador.php");
require_once("dao/JogadorDAO.php");

$jogadorDAO = new JogadorDAO();


do {


    echo "\n======= CADASTRO DE JOGADORES =======\n";
    echo "(1) - Cadastrar jogador\n";
    echo "(2) - Listar jogadores\n";
    echo "(3) - Buscar jogador pelo ID\n";
    echo "(4) - Excluir jogador\n";
    echo "(0) - Sair\n";



    $opcao = readline("Informe a opção: ");
    echo "\n";

    switch ($opcao) {
        case 1:

            $jogador = new Jogador();
            $jogador->setNome(readline("qual o nome do seu jogador? "));
            $jogador->setIdade(readline("qual a idade do seu jogador? "));
            $jogador->setPosicao(readline("qual a posicao do seu jogador? "));
            $jogador->setClube(readline("qual o clube do seu jogador? "));
            $jogador->setNacionalidade(readline("qual a nacionalidade do seu jogador? "));
            $jogador->setCamisa(readline("qual o numero da camisa do seu jogador? "));
            $jogador->setQuantidadeGols(readline("qual a quantidade de gols do seu jogador? 1"));


            $jogadorDAO->inserir($jogador);

            echo "Jogador cadastrado com sucesso!\n";
            break;


        case 2:

            $jogadores = $jogadorDAO->listar();

            foreach ($jogadores as $j) {
                echo $j->getId() . "|" . $j->getNome() . "|" . $j->getClube() . "|" . $j->getIdade() . "|" . $j->getPosicao() . "|" . $j->getNacionalidade() . "|" . $j->getCamisa() . "|" .  "\n";
            }


            break;

        case 3:

            $id = (int) readline("Digite o ID do jogador: ");


            $jogador = $jogadorDAO->buscar($id);


            if ($jogador != null) {

                echo "\n=== JOGADOR ENCONTRADO ===\n";
                echo "Nome: " . $jogador->getNome() . "\n";
                echo "Idade: " . $jogador->getIdade() . "\n";
                echo "Posição: " . $jogador->getPosicao() . "\n";
                echo "Clube: " . $jogador->getClube() . "\n";
                echo "Nacionalidade: " . $jogador->getNacionalidade() . "\n";
                echo "Camisa: " . $jogador->getCamisa() . "\n";
            } else {
                echo "Jogador não encontrado!\n";
            }

            break;


        case 4:

            $id = (int) readline("Digite o ID do jogador que deseja excluir: ");

           
            if ($jogadorDAO->excluir($id)) {
                echo "Jogador excluído com sucesso!\n";
            } else {
                echo "Jogador não encontrado!\n";
            }

            //1- Ler o ID do Jogador a ser Excluído

            //2- Chamar o DAO (método excluir) para excluir o jogador

            break;
    }
} while ($opcao != 0);
