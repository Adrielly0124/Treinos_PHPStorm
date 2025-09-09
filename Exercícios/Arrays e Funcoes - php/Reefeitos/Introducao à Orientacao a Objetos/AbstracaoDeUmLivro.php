<?php

class Livro{

    public $titulo;
    public $autor;
    public $editora;
    public $anoDePublicacao;

    public function __construct($titulo, $autor, $editora, $anoDePublicacao){
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->editora = $editora;
        $this->anoDePublicacao = $anoDePublicacao;
    }

    public function exibirDetalhes(){
        echo "Título: " . $this->titulo . PHP_EOL;
        echo "Autor: " . $this->autor . PHP_EOL;
        echo "Editora: " . $this->editora . PHP_EOL;
        echo "Ano de publicação: " . $this->anoDePublicacao . PHP_EOL;
    }
}

$livro1 = new Livro("Como eu era antes de você", "Jojo Moyes", "Editora Intrínseca Ltda", 2015);
$livro2 = new Livro("Harry Potter", "J. K. Rowling", "Bloomsbury Publishing", 2001 );

$livro1->exibirDetalhes();
$livro2->exibirDetalhes();