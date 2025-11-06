<?php

/* Classe Abstrata Personagem */

namespace app\Http\classes\RPG;

abstract class Personagens {
    protected string $nome;
    protected int $vida;
    protected int $forca;

    public function __construct(string $nome, int $vida, int $forca) {
        $this->nome = $nome;
        $this->vida = $vida;
        $this->forca = $forca;
    }

    // Método abstrato que deve ser implementado nas classes filhas
    abstract public function atacar(): string;

    /**
     * Calcula o dano recebido e verifica se o personagem foi derrotado.
     * @param int $dano A quantidade de dano a ser subtraída da vida.
     * @return string Uma mensagem sobre o resultado do dano.
     */
    public function receberDano(int $dano): string {
        $this->vida -= $dano;
        
        // Garante que a vida não seja negativa
        if ($this->vida < 0) {
            $this->vida = 0;
        }

        if ($this->vida <= 0) {
            return "O personagem " . $this->nome . " foi derrotado.";
        }
        return "O personagem " . $this->nome . " recebeu " . $dano . " de dano. Vida atual: " . $this->vida;
    }

    // Getters
    public function getNome(): string {
        return $this->nome;
    }

    public function getVida(): int {
        return $this->vida;
    }

    public function getForca(): int {
        return $this->forca;
    }
}