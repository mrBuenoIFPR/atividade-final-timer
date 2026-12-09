<?php
require_once("util/Conexao.php");
require_once("modelo/Sessao.php");

class SessaoDAO
{

    public function inserir(Sessao $sessao): void
    {
        $sql = "INSERT INTO sessoes 
                    (nome, modalidade, data)
                VALUES (?, ?, ?)";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);

        $stm->execute(array(
            $sessao->getNome(),
            $sessao->getModalidade(),
            $sessao->getData()
        ));

        $sessao->setId((int) $conexao->lastInsertId());
    }

    public function listarTodos(): array
    {
        $sql = "SELECT * FROM sessoes";

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();

        $dados = $stm->fetchAll();

        $sessoes = $this->mapear($dados);

        return $sessoes;
    }

    public function buscarPorId(int $id): ?Sessao
    {
        $sql = "SELECT * FROM sessoes WHERE id = " . $id;

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();

        $dados = $stm->fetchAll();

        if(count($dados) == 0)
            return null;

        $sessoes = $this->mapear($dados);

        return $sessoes[0];
    }

    public function excluir(int $id): void
    {
        $sql = "DELETE FROM sessoes WHERE id =" . $id;

        $conexao = Conexao::getConexao();
        $comando = $conexao->prepare($sql);

        $comando = $conexao->prepare($sql);
        $comando->execute();
    }

    private function mapear(array $dados): array
    {
        $sessoes = array();

        foreach ($dados as $d) {
            $sessao = new Sessao(
                $d["nome"],
                $d["modalidade"],
                $d["data"]
            );

            $sessao->setId((int) $d["id"]);

            array_push($sessoes, $sessao);
        }

        return $sessoes;
    }
}
