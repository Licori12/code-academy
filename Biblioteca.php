<?php

class Biblioteca {
    // 1. Armazenamento em array de arrays associativos
    private array $livros = [];
    // 2. ID único gerado automaticamente
    private int $nextId = 1;

    public function cadastrar(string $titulo, string $autor, int $paginas, bool $lido): void {
        $this->livros[] = [
            'id' => $this->nextId++,
            'titulo' => $titulo,
            'autor' => $autor,
            'paginas' => $paginas, 
            'lido' => $lido        
        ];
    }

    public function listar(): array {
        $lista = $this->livros;
        usort($lista, function($a, $b) {
            return strcasecmp($a['titulo'], $b['titulo']);
        });
        return $lista;
    }

    public function buscar(string $termo): array {
        $resultados = [];
        foreach ($this->livros as $livro) {
            if (stripos($livro['titulo'], $termo) !== false) {
                $resultados[] = $livro;
            }
        }
        return $resultados;
    }

    public function getLivro(int $id): ?array {
        foreach ($this->livros as $livro) {
            if ($livro['id'] === $id) return $livro;
        }
        return null;
    }

    public function editar(int $id, ?string $titulo, ?string $autor, ?int $paginas, ?bool $lido): bool {
        foreach ($this->livros as $key => $livro) {
            if ($livro['id'] === $id) {
                if ($titulo !== null && $titulo !== '') $this->livros[$key]['titulo'] = $titulo;
                if ($autor !== null && $autor !== '') $this->livros[$key]['autor'] = $autor;
                if ($paginas !== null && $paginas !== '') $this->livros[$key]['paginas'] = $paginas;
                if ($lido !== null && $lido !== '') $this->livros[$key]['lido'] = $lido;
                return true;
            }
        }
        return false;
    }

    public function remover(int $id): bool {
        foreach ($this->livros as $key => $livro) {
            if ($livro['id'] === $id) {
                unset($this->livros[$key]);
                $this->livros = array_values($this->livros); 
                return true;
            }
        }
        return false;
    }

    public function estatisticas(): array {
        $total = count($this->livros);
        $lidos = 0;
        $paginasTotal = 0;

        foreach ($this->livros as $livro) {
            if ($livro['lido']) $lidos++;
            $paginasTotal += $livro['paginas'];
        }

        $mediaPaginas = $total > 0 ? round($paginasTotal / $total, 2) : 0;

        return [
            'total' => $total,
            'lidos' => $lidos,
            'nao_lidos' => $total - $lidos,
            'media_paginas' => $mediaPaginas
        ];
    }
}