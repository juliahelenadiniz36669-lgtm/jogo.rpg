<?php

/* Classe Monstro (Herda de Personagens) */

namespace app\Http\classes\RPG;

use app\Http\classes\RPG\Personagens;
use app\Http\classes\RPG\Itens;
use app\Http\classes\RPG\Pocao;
use app\Http\classes\RPG\Arma;

class Monstro extends Personagens {
    private string $tipo;
    private int $recompensaXP;

    public function __construct(string $nome, int $vida, int $forca, string $tipo, int $recompensaXP) {
        parent::__construct($nome, $vida, $forca);
        $this->tipo = $tipo;
        $this->recompensaXP = $recompensaXP;
    }

    /**
     * Calcula o dano de ataque do monstro.
     * @return string Mensagem do ataque e dano causado.
     */
    public function atacar(): string {
        $danoTotal = $this->forca;
        return "O {$this->tipo} ({$this->nome}) ataca ferozmente! Dano causado: {$danoTotal}.";
    }

    /**
     * Simula a chance de o monstro soltar um item.
     * @return Itens|null O item solto ou null.
     */
    public function soltarItem(): ?Itens {
        if (rand(1, 100) > 50) { // 50% de chance de soltar algo
            // Solta Poção ou Arma
            if (rand(0, 1) === 0) {
                return new Pocao("Poção de Cura Básica", 0.5, "Cura", 25);
            } else {
                return new Arma("Adaga Enferrujada", 1.2, 5, "Curto Alcance", 10);
            }
        }
        return null;
    }

    // Getter para recompensaXP
    public function getRecompensaXP(): int {
        return $this->recompensaXP;
    }
}