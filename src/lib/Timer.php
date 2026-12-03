<?php
namespace NDI\lib;
use NDI\Modele\Session;
class Timer{
    private int $time;

    public static String $nomCleTimespandFin = "finTempsTimer";
    public function __construct(int $heures, int $minutes, int $seconds){
        $this->time = time() + $heures * 3600 + $minutes * 60 + $seconds;
    }

    public function applyTimer(){
        Session::getInstance()->set(self::$nomCleTimespandFin, $this->time);
    }

    public function __toString(){
        return $this->time;
    }

}