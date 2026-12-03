<?php

namespace NDI\Service;

use NDI\Modele\Conjecture;

class SolveurConjecture
{
    public function resoudre(string $conjecture) : Conjecture
    {
        $code = hexdec(hash("sha256", $conjecture));
        if ($code % 2 < 0.5)
        {
            return Conjecture::Vrai;
        }
        else
        {
            return Conjecture::Fausse;
        }
    }
}