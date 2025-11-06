<?php

/* Classe Arma (Herda de Itens) */

namespace app\Http\classes\RPG;

use app\Http\classes\RPG\Itens;

class Arma extends Itens {
    private int $dano;
    private string $tipo;
    private int $durabilidade; // Dano diminui a durabilidade

    public function __construct(string $nome, float $peso, int $dano, string $tipo, int $durabilidade) {
        parent::__construct($nome, $peso);
        $this->dano = $dano;
        $this->tipo = $tipo;
        $this->durabilidade = $durabilidade;
    }

    /**
     * Simula o uso da arma em um ataque.
     * @return string Mensagem de uso da arma.
     */
    public function usar(): string {
        if ($this->durabilidade > 0) {
            $this->durabilidade -= 1;
            return "A " . $this->nome . " é usada no ataque. Durabilidade restante: " . $this->durabilidade;
        }
        return "A " . $this->nome . " está quebrada e não pode ser usada!";
    }

    /**
     * Repara a arma, restaurando sua durabilidade.
     * @return string Mensagem de reparo.
     */
    public function reparar(): string {
        $this->durabilidade = 10; // Valor fixo para reparo
        return $this->nome . " foi reparada. Durabilidade restaurada para 10.";
    }

    // Getters
    public function getDano(): int {
        return $this->dano;
    }

    public function getDurabilidade(): int {
        return $this->durabilidade;
    }
}