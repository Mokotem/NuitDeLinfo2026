<?php
use NDI\lib\Timer;
use NDI\Modele\Session;

?>

<div id="timer" data-tempsRestant="<?= Session::getInstance()->get(Timer::$nomCleTimespandFin)?>"></div>
