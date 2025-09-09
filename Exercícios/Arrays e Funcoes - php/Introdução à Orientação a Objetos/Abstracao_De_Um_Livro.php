<?php

class Livro {
    private $titulo;
    private $autor;
    private $editora;
    private $anoPublicacao;

    public function __construct($titulo, $autor, $editora, $anoPublicacao) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->editora = $editora;
        $this->anoPublicacao = $anoPublicacao;
    }
    public function exibirDetalhes() {
        echo "Título: " . $this->titulo . "\n";
        echo "Autor: " . $this->autor . "\n";
        echo "Editora: " . $this->editora . "\n";
        echo "Ano de Publicação: " . $this->anoPublicacao . "\n";
    }
}

$livro1 = new Livro("Dom Casmurro", "Machado de Assis", "Principis", 1899);
$livro2 = new Livro("O Pequeno Príncipe", "Antoine de Saint-Exupéry", "Reynal & Hitchcock", 1943);

$livro1->exibirDetalhes();
$livro2->exibirDetalhes();
