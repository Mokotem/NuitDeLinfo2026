<?php
namespace NDI\lib;
use NDI\Modele\Session;
class Timer
{
    private static Timer $instance;
    private int $tempsRestantInitial;
    private int $dateFin;
    public static string $nomCleTimespandFin = "finTempsTimer";

    public static function getInstance(): Timer
    {
        if (!isset(self::$instance)) {
            self::startTimer(0, 10, 0);
        }
        return self::$instance;
    }

    public static function startTimer(int $heures, int $minutes, int $seconds): void
    {
        self::$instance = new Timer($heures, $minutes, $seconds);
    }

    public static function timerFinished(): bool
    {
        return Session::getInstance()->get(Timer::$nomCleTimespandFin) - time() <= 0;
    }

    public function reset()
    {
        $this->dateFin = time() + $this->tempsRestantInitial;
        Session::getInstance()->set(self::$nomCleTimespandFin, $this->dateFin);
    }

    private function __construct(int $heures, int $minutes, int $seconds)
    {
        $this->tempsRestantInitial = $heures * 3600 + ($minutes * 60) + $seconds;
        $this->reset();
    }

    public function __toString() : string
    {
        return $this->dateFin;
    }
}