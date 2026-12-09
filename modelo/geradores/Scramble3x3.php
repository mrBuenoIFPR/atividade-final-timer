<?php
require_once("Scramble.php");

class Scramble3x3 extends Scramble
{

    public function __construct()
    {
        $moves = [
            "U", "U'", "U2", 
            "D", "D'", "D2", 
            "R", "R'", "R2",
            "L", "L'", "L2", 
            "F", "F'", "F2",
            "B", "B'", "B2"
        ];

        parent::__construct($moves, rand(18, 22));
    }

    public function gerarScramble(): string
    {
        $scramble = [];
        $anterior = null;

        while (count($scramble) < $this->qtdMoves) {
            $move = $this->selectMoves();

            if ($this->validarMove($move, $anterior)) {
                $scramble[] = $move;
                $anterior = $move;
            }
        }

        $resultado = "";

        foreach ($scramble as $move) {
            $resultado .= $move . " ";
        }

        return trim($resultado);
    }
}
