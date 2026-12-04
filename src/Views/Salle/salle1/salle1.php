<?php



include __DIR__ . "/elementSalle1/bitcoin.php";

if (\NDI\Modele\Session::getInstance()->estEnEscapeRoom())
{
    include __DIR__ . "/puzzleSalle1/puzzleBitcoin.php";
}

