<?php
use NDI\lib\Timer;
use NDI\Modele\Session;

Timer::startTimer(0, 30, 0);
?>

<div id="timer" data-tempsRestant="<?= Session::getInstance()->get(Timer::$nomCleTimespandFin)?>"></div>
