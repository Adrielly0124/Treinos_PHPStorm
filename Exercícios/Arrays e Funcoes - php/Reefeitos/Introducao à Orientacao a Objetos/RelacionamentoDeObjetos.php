<?php

class Livro
{
    public $titulo;
    public $autor;
    public $editora;
    public $anoDePublicacao;

    public function __construct($titulo, $autor, $editora, $anoDePublicacao)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->editora = $editora;
        $this->anoDePublicacao = $anoDePublicacao;
    }

    public function exibirDetalhes()
    {
        echo "Título: " . $this->titulo . PHP_EOL;
        echo "Autor: " . $this->autor . PHP_EOL;
        echo "Editora: " . $this->editora . PHP_EOL;
        echo "Ano de publicação: " . $this->anoDePublicacao . PHP_EOL;
    }
}

class biblioteca{
    private $livros = [];

    public function adicionarLivro(Livro $livro){
        $this->livros[] = $livro;
    }

    public function listarLivros()
    {
        if (empty($this->livros)) {
            echo "Não há nenhum livro cadastrado na biblioteca!" . PHP_EOL;
        } else {
            foreach ($this->livros as $livro) {
                $livro->exibirDetalhes();
            }
        }
    }

    public function buscarLivro($titulo){
        foreach ($this->livros as $livro){
            if (strcasecmp($livro->getTitulo(), $titulo) == 0) {
                echo "Livro encontrado!";
                $livro->exibirDetalhes();
                return;
            }
        }
            echo "Livro com o $titulo não encontrado!";
    }
}

$livro1 = new Livro("Como eu era antes de você", "Jojo Moyes", "Editora Intrínseca Ltda", 2015);
$livro2 = new Livro("Harry Potter", "J. K. Rowling", "Bloomsbury Publishing", 2001);

$biblioteca = new Biblioteca();
$biblioteca->adicionarLivro($livro1);
$biblioteca->adicionarLivro($livro2);

echo "Lista de livros cadastrados na biblioteca!: " . PHP_EOL;
$biblioteca->listarLivros();

echo "Buscando livros da biblioteca pelo titulo: " . PHP_EOL;
$biblioteca->buscarLivro("Como eu era antes de você");
$biblioteca->buscarLivro("O pequeno principe");

