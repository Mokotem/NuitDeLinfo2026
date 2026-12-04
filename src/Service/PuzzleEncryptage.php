<?php

namespace NDI\Service;

class PuzzleEncryptage
{
    //chiffrement
    private array $mots;
    public function __construct()
    {
        $this->mots = [
            "Bitcoin",
            "pseudonyme",
            "blockchain",
            "transactions",
            "mineurs",
            "utilisateur",
            "futaba"
        ];
    }

    public function motAleatoir() : string
    {
        return $this->mots[rand(0, count($this->mots) - 1)];
    }

    public function encrypt(string $truc)
    {
        return str_shuffle($truc);
    }
}