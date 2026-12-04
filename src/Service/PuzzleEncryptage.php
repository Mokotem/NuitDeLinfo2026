<?php

namespace NDI\Service;

class PuzzleEncryptage
{
    //chiffrement
    private $solution;
    private $cle;
    public function __construct($solution, $key)
    {
    $this->solution = $solution;
    }
    public function encrypt(){
        return str_shuffle($this->solution);
    }


}