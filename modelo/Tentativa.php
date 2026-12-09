<?php

class Tentativa
{
    private ?int $id;
    private int $numero;
    private float $tempo;
    private string $penalidade;
    private string $scramble;

    public function __construct(int $numero, float $tempo, string $penalidade, string $scramble) {
        $this->id = null;
        $this->numero = $numero;
        $this->tempo = $tempo;
        $this->penalidade = $penalidade;
        $this->scramble = $scramble;
    }

    public function getTempoFinal(): float
    {
        if ($this->penalidade == "DNF") {
            return -1;
        }

        if ($this->penalidade == "+2") {
            return $this->tempo + 2;
        }

        return $this->tempo;
    }

    public function maisDois(string $penalidade): void
    {
        $this->penalidade = $penalidade;
    }

    public function isDNF(): bool
    {
        return $this->penalidade == "DNF";
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function setNumero(int $numero): self
    {
        $this->numero = $numero;
        return $this;
    }

    public function getTempo(): float
    {
        return $this->tempo;
    }

    public function setTempo(float $tempo): self
    {
        $this->tempo = $tempo;
        return $this;
    }

    public function getPenalidade(): string
    {
        return $this->penalidade;
    }

    public function setPenalidade(string $penalidade): self
    {
        $this->penalidade = $penalidade;
        return $this;
    }

    public function getScramble(): string
    {
        return $this->scramble;
    }

    public function setScramble(string $scramble): self
    {
        $this->scramble = $scramble;
        return $this;
    }
}
