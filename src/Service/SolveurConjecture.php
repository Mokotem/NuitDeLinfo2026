<?php

namespace NDI\Service;

use NDI\Modele\Conjecture;

class SolveurConjecture
{
    public function resoudre(string $conjecture) : Conjecture
    {
        $code = base_convert(md5($conjecture), 16, 10);
        $num = intval(substr($code, 2, 1));
        if ($num % 2 == 0)
        {
            return Conjecture::Vrai;
        }
        else
        {
            return Conjecture::Fausse;
        }
    }
}