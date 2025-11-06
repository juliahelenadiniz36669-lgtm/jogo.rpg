<?php

/* Classe Abstrata para Itens */

namespace app\Http\classes\RPG;

abstract class Itens {
    protected string $nome;
    protected float $peso;

    public function __construct(string $nome, float $peso) {
        $this->nome = $nome;
        $this->peso = $peso;
    }

    // Método abstrato que define a ação principal do item.
    // Retorna string para feedback.
    abstract public function usar(): string;

    // Getter para nome
    public function getNome(): string {
        return $this->nome;
    }
}