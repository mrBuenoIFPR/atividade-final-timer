<?php
require_once("util/Conexao.php");
require_once("modelo/Tentativa.php");

class TentativaDAO
{

    public function inserir(Tentativa $tentativa, int $sessaoId): void
    {
        $sql = "INSERT INTO tentativas
                    (sessao_id, numero, tempo, penalidade, scramble)
                VALUES (?, ?, ?, ?, ?)";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);

        $stm->execute(array(
            $sessaoId,
            $tentativa->getNumero(),
            $tentativa->getTempo(),
            $tentativa->getPenalidade(),
            $tentativa->getScramble()
        ));

        $tentativa->setId((int) $conexao->lastInsertId());
    }

    public function listarPorSessao(int $sessaoId): array
    {
        $sql = "SELECT * FROM tentativas WHERE sessao_id = " . $sessaoId;

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();

        $dados = $stm->fetchAll();

        $tentativas = $this->mapear($dados);

        return $tentativas;
    }

    public function buscarPorId(int $id): ?Tentativa
    {
        $sql = "SELECT * FROM tentativas WHERE id = " . $id;

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();

        $dados = $stm->fetchAll();

        if(count($dados) == 0)
            return null;

        $tentativas = $this->mapear($dados);

        return $tentativas[0];
    }

    public function excluir(int $id): void
    {
        $sql = "DELETE FROM tentativas WHERE id = :id";

        $conexao = Conexao::getConexao();
        $comando = $conexao->prepare($sql);

        $comando->bindValue(":id", $id, PDO::PARAM_INT);
        $comando->execute();
    }

    private function mapear(array $dados): array
    {
        $tentativas = array();

        foreach ($dados as $dado) {
            $tentativa = new Tentativa(
                (int) $dado["numero"],
                (float) $dado["tempo"],
                $dado["penalidade"],
                $dado["scramble"]
            );

            $tentativa->setId((int) $dado["id"]);

            array_push($tentativas, $tentativa);
        }

        return $tentativas;
    }
}
