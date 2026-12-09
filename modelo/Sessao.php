<?php
require_once("modelo/Tentativa.php");
require_once("modelo/Stats.php");

class Sessao
{
    private ?int $id;
    private string $nome;
    private string $modalidade;
    private string $data;
    private array $tentativas;
    private ?Stats $stats;

    public function __construct(string $nome, string $modalidade, string $data)
    {
        $this->id = null;
        $this->nome = $nome;
        $this->modalidade = $modalidade;
        $this->data = $data;
        $this->tentativas = [];
        $this->stats = null;
    }

    public function adicionarTentativa(Tentativa $tentativa): void
    {
        $this->tentativas[] = $tentativa;
    }

    public function removerTentativa(int $indice): void
    {
        if (isset($this->tentativas[$indice])) {
            unset($this->tentativas[$indice]);
            $this->tentativas = array_values($this->tentativas);
        }
    }

    public function getTentativas(): array
    {
        return $this->tentativas;
    }

    public function finalizarSessao(): void
    {
        $this->stats = new Stats($this->tentativas);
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

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): self
    {
        $this->nome = $nome;
        return $this;
    }

    public function getModalidade(): string
    {
        return $this->modalidade;
    }

    public function setModalidade(string $modalidade): self
    {
        $this->modalidade = $modalidade;
        return $this;
    }

    public function getData(): string
    {
        return $this->data;
    }

    public function setData(string $data): self
    {
        $this->data = $data;
        return $this;
    }

    public function getStats(): ?Stats
    {
        return $this->stats;
    }

    public function setStats(?Stats $stats): self
    {
        $this->stats = $stats;
        return $this;
    }
}
