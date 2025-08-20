<?php
class Filme {
    public $titulo;
    public $genero;

    public function __construct($titulo, $genero) {
        $this->titulo = $titulo;
        $this->genero = $genero;
    }

 
    public function exibirInfo() {
        return "Filme: {$this->titulo} | Gênero: {$this->genero}";
    }
}
class Cliente {
    public $nome;
    public $idade;

    public function __construct($nome, $idade) {
        $this->nome = $nome;
        $this->idade = $idade;
    }

 
    public function alugarFilme(Filme $filme) {
        return "{$this->nome} alugou o filme '{$filme->titulo}'.";
    }
}
$filme1 = new Filme("Matrix", "Ficção Científica");
$cliente1 = new Cliente("João", 25);

echo $filme1->exibirInfo() . PHP_EOL;
echo $cliente1->alugarFilme($filme1);
