<?php
require_once 'Biblioteca.php';

$biblioteca = new Biblioteca();

function lerInput(string $mensagem): string {
    echo $mensagem;
    return trim(fgets(STDIN));
}

function lerString(string $mensagem, ?string $valorAnterior = null): string {
    while (true) {
        $input = lerInput($mensagem);
        
        // Se o usuário digitou vazio MAS existe um valor anterior, retorna o antigo
        if ($input === '' && $valorAnterior !== null) {
            return $valorAnterior;
        }
        
        if ($input !== '') return $input;
        echo "Erro: O campo não pode ser vazio.\n";
    }
}

function lerInt(string $mensagem, ?int $valorAnterior = null): int {
    while (true) {
        $input = lerInput($mensagem);
        
        // Se o usuário digitou vazio MAS existe um valor anterior, retorna o antigo
        if ($input === '' && $valorAnterior !== null) {
            return $valorAnterior;
        }
        
        if (filter_var($input, FILTER_VALIDATE_INT) !== false && (int)$input > 0) {
            return (int)$input;
        }
        echo "Erro: Digite um número inteiro válido (maior que zero).\n";
    }
}

function lerBool(string $mensagem, ?bool $valorAnterior = null): bool {
    while (true) {
        $input = lerInput($mensagem . " (s/n): ");
        
        // Se o usuário digitou vazio MAS existe um valor anterior, retorna o antigo
        if ($input === '' && $valorAnterior !== null) {
            return $valorAnterior;
        }
        
        $input = strtolower($input);
        if (in_array($input, ['s', 'sim', 'y', 'yes'])) return true;
        if (in_array($input, ['n', 'nao', 'não', 'no'])) return false;
        echo "Erro: Digite 's' para sim ou 'n' para não.\n";
    }
}

function exibirLivro(array $livro): void {
    $status = $livro['lido'] ? "\033[32mLido\033[0m" : "\033[31mNão lido\033[0m";
    echo "[ID: {$livro['id']}] {$livro['titulo']} | Autor: {$livro['autor']} | Páginas: {$livro['paginas']} | Status: {$status}\n";
}

while (true) {
    echo "\n====================================\n";
    echo "      GERENCIADOR DE LIVROS\n";
    echo "====================================\n";
    echo "1. Cadastrar Livro\n";
    echo "2. Listar Livros (Ordem Alfabética)\n";
    echo "3. Buscar Livro por Título\n";
    echo "4. Editar Livro\n";
    echo "5. Remover Livro\n";
    echo "6. Estatísticas\n";
    echo "0. Sair\n";
    echo "------------------------------------\n";
    
    $opcao = lerInput("Escolha uma opção: ");

    switch ($opcao) {
        case '1':
            echo "\n-- CADASTRAR NOVO LIVRO --\n";
            $titulo = lerString("Título: ");
            $autor  = lerString("Autor: ");
            $paginas = lerInt("Número de páginas: ");
            $lido   = lerBool("Já leu este livro?");
            
            $biblioteca->cadastrar($titulo, $autor, $paginas, $lido);
            echo "✅ Livro cadastrado com sucesso!\n";
            break;

        case '2':
            echo "\n-- LISTA DE LIVROS --\n";
            $livros = $biblioteca->listar();
            if (empty($livros)) {
                echo "Nenhum livro cadastrado.\n";
            } else {
                foreach ($livros as $livro) exibirLivro($livro);
            }
            break;

        case '3':
            echo "\n-- BUSCAR LIVRO --\n";
            $termo = lerString("Digite parte do título: ");
            $resultados = $biblioteca->buscar($termo);
            if (empty($resultados)) {
                echo "Nenhum livro encontrado com o termo '{$termo}'.\n";
            } else {
                foreach ($resultados as $livro) exibirLivro($livro);
            }
            break;

        case '4':
            echo "\n-- EDITAR LIVRO --\n";
            $id = lerInt("Digite o ID do livro para editar: ");
            $livro = $biblioteca->getLivro($id);
            
            if (!$livro) {
                echo "❌ Livro com ID {$id} não encontrado.\n";
                break;
            }
            
            echo "Dica: Pressione ENTER com o campo vazio para manter o valor atual.\n";
            
            $titulo = lerString("Título [{$livro['titulo']}]: ", $livro['titulo']);
            $autor  = lerString("Autor [{$livro['autor']}]: ", $livro['autor']);
            $paginas = lerInt("Páginas [{$livro['paginas']}]: ", $livro['paginas']);
            
            $statusStr = $livro['lido'] ? 's' : 'n';
            $lido = lerBool("Já leu? [{$statusStr}]", $livro['lido']);
            
            $biblioteca->editar($id, $titulo, $autor, $paginas, $lido);
            echo "✅ Livro editado com sucesso!\n";
            break;

        case '5':
            echo "\n-- REMOVER LIVRO --\n";
            $id = lerInt("Digite o ID do livro que deseja remover: ");
            $livro = $biblioteca->getLivro($id);
            
            if (!$livro) {
                echo "❌ Livro com ID {$id} não encontrado.\n";
                break;
            }
            
            exibirLivro($livro);
            $confirmacao = lerBool("⚠️ Tem certeza que deseja EXCLUIR este livro permanentemente?");
            
            if ($confirmacao) {
                $biblioteca->remover($id);
                echo "✅ Livro removido com sucesso!\n";
            } else {
                echo "Operação cancelada.\n";
            }
            break;

        case '6':
            echo "\n-- ESTATÍSTICAS --\n";
            $stats = $biblioteca->estatisticas();
            echo "Total de livros: {$stats['total']}\n";
            echo "Livros lidos: {$stats['lidos']}\n";
            echo "Livros não lidos: {$stats['nao_lidos']}\n";
            echo "Média de páginas por livro: {$stats['media_paginas']}\n";
            break;

        case '0':
            echo "Saindo do sistema... Até a próxima!\n";
            exit(0);

        default:
            echo "❌ Opção inválida! Tente novamente.\n";
    }
}