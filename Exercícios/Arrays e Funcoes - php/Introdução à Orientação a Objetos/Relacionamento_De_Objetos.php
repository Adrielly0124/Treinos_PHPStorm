<?php
class Livro{
    private $titulo;
    private $autor;
    private $editora;
    private $anoPublicacao;
    public function __construct($titulo, $autor, $editora, $anoPublicacao)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->editora = $editora;
        $this->anoPublicacao = $anoPublicacao;
    }
    public function getTitulo(){
        return $this->titulo;
    }
    public function exibirDetalhes(){
        echo "Título: " . $this->titulo . "\n";
        echo "Autor: " . $this->autor . "\n";
        echo "Editora: " . $this->editora . "\n";
        echo "Ano de Publicação: " . $this->anoPublicacao . "\n";
    }
}
class biblioteca{
    private $livros = [];
    public function adicionarLivro(Livro $livro){
        $this->livros[] = $livro;
    }
    public function listarLivros(){
        if(empty($this->livros)){
            echo "Nenhum livro cadastrado na biblioteca";
        }else {
            foreach ($this->livros as $livro){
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
        echo "Livro com título '$titulo' não encontrado na biblioteca";
    }
}

$livro1 = new Livro("Dom Casmurro", "Machado de Assis", "Principis", 1899);
$livro2 = new Livro("O Pequeno Príncipe", "Antoine de Saint-Exupéry", "Reynal & Hitchcock", 1943);

$biblioteca = new Biblioteca();
$biblioteca->adicionarLivro($livro1);
$biblioteca->adicionarLivro($livro2);

echo "Lista de livros:" . PHP_EOL;
$biblioteca->listarLivros();

echo "Buscando livro pelo título:" . PHP_EOL;
$biblioteca->buscarLivro("Dom Casmurro");
$biblioteca->buscarLivro("Harry Potter");