<?php

/* Classe Poção (Herda de Itens) */

namespace app\Http\classes\RPG;

use app\Http\classes\RPG\Itens;

class Pocao extends Itens {
    private string $tipo;
    private int $valorCura;

    public function __construct(string $nome, float $peso, string $tipo, int $valorCura) {
        parent::__construct($nome, $peso);
        $this->tipo = $tipo;
        $this->valorCura = $valorCura;
    }

    /**
     * Usa a poção em um personagem para restaurar vida.
     * (A lógica de aplicação da cura deve ser no Jogador, mas o item retorna o valor/efeito)
     * @return string Mensagem de uso da poção.
     */
    public function usar(): string {
        return "Você usou a " . $this->nome . ". Efeito: " . $this->tipo . " (+{$this->valorCura} de Vida).";
    }

    /**
     * Descarta a poção do inventário.
     * @return string Mensagem de descarte.
     */
    public function descartar(): string {
        return $this->nome . " foi descartada.";
    }

    // Getter
    public function getValorCura(): int {
        return $this->valorCura;
    }
}