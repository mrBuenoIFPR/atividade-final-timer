<?php
require_once("Scramble.php");

class Scramble4x4 extends Scramble
{

    public function __construct()
    {
        $moves = [
            "U", "U'", "U2",
            "D", "D'", "D2",
            "R", "R'", "R2",
            "L", "L'", "L2",
            "F", "F'", "F2",
            "B", "B'", "B2",
            "Uw", "Uw'", "Uw2",
            "Dw", "Dw'", "Dw2",
            "Rw", "Rw'", "Rw2",
            "Lw", "Lw'", "Lw2",
            "Fw", "Fw'", "Fw2",
            "Bw", "Bw'", "Bw2"
        ];

        parent::__construct($moves, rand(40, 48));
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

        foreach ($scramble as $s) {
            $resultado .= $s . " ";
        }

        return trim($resultado);
    }
}
