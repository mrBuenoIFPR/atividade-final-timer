<?php
require_once("modelo/Tentativa.php");

class Stats
{
    private ?float $pb;
    private ?float $mediaSimples;
    private ?float $ao5;
    private ?float $ao12;

    public function __construct(array $tentativas = [])
    {
        $this->pb = null;
        $this->mediaSimples = null;
        $this->ao5 = null;
        $this->ao12 = null;

        $this->atualizarEstatisticas($tentativas);
    }

    public function calcularPB(array $tentativas): ?float
    {
        $tempos = [];
        foreach ($tentativas as $tentativa) {
            if (!$tentativa->isDNF()) {
                $tempos[] = $tentativa->getTempoFinal();
            }
        }

        if (count($tempos) == 0) {
            return null;
        }
        return min($tempos);
    }

    public function calcularMediaSimples(array $tentativas): ?float
    {
        $tempos = [];
        foreach ($tentativas as $tentativa) {
            if (!$tentativa->isDNF()) {
                $tempos[] = $tentativa->getTempoFinal();
            }
        }

        if (count($tempos) == 0) {
            return null;
        }
        return array_sum($tempos) / count($tempos);
    }

    public function calcularAo5(array $tentativas): ?float
    {
        if (count($tentativas) < 5) {
            return null;
        }

        return $this->calcularMediaComCortes(
            array_slice($tentativas, -5)
        );
    }

    public function calcularAo12(array $tentativas): ?float
    {
        if (count($tentativas) < 12) {
            return null;
        }

        return $this->calcularMediaComCortes(
            array_slice($tentativas, -12)
        );
    }

    private function calcularMediaComCortes(array $tentativas): ?float
    {
        $tempos = [];
        foreach ($tentativas as $tentativa) {
            if ($tentativa->isDNF()) {
                $tempos[] = INF;
            } else {
                $tempos[] = $tentativa->getTempoFinal();
            }
        }

        sort($tempos);
        array_shift($tempos);
        array_pop($tempos);

        if (in_array(INF, $tempos)) {
            return null;
        }
        return array_sum($tempos) / count($tempos);
    }

    public function atualizarEstatisticas(array $tentativas): void
    {
        $this->pb = $this->calcularPB($tentativas);
        $this->mediaSimples = $this->calcularMediaSimples($tentativas);
        $this->ao5 = $this->calcularAo5($tentativas);
        $this->ao12 = $this->calcularAo12($tentativas);
    }

    public function getPB(): ?float
    {
        return $this->pb;
    }

    public function setPB(?float $pb): self
    {
        $this->pb = $pb;
        return $this;
    }

    public function getMediaSimples(): ?float
    {
        return $this->mediaSimples;
    }

    public function setMediaSimples(?float $mediaSimples): self
    {
        $this->mediaSimples = $mediaSimples;
        return $this;
    }

    public function getAo5(): ?float
    {
        return $this->ao5;
    }

    public function setAo5(?float $ao5): self
    {
        $this->ao5 = $ao5;
        return $this;
    }

    public function getAo12(): ?float
    {
        return $this->ao12;
    }

    public function setAo12(?float $ao12): self
    {
        $this->ao12 = $ao12;
        return $this;
    }
}
