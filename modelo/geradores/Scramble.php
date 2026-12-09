<?php

abstract class Scramble
{
    protected array $movimentos;
    protected int $qtdMoves;

    public function __construct(array $movimentos, int $qtdMoves)
    {
        $this->movimentos = $movimentos;
        $this->qtdMoves = $qtdMoves;
    }

    abstract public function gerarScramble(): string;

    protected function selectMoves(): string
    {
        $indice = array_rand($this->movimentos);

        return $this->movimentos[$indice];
    }

    protected function validarMove(string $movimento, ?string $anterior): bool
    {
        if ($anterior == null) {
            return true;
        }

        $faceAtual = substr($movimento, 0, 1);
        $faceAnterior = substr($anterior, 0, 1);

        return $faceAtual != $faceAnterior;
    }

    public function getMovimentos(): array
    {
        return $this->movimentos;
    }

    public function getqtdMoves(): int
    {
        return $this->qtdMoves;
    }

    public function setqtdMoves(int $qtdMoves): self
    {
        $this->qtdMoves = $qtdMoves;
        return $this;
    }
}
