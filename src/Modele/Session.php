<?php

namespace NDI\Modele;

use NDI\lib\Timer;
use NDI\Service\PuzzleEncryptage;

class Session
{
    private static ?Session $instance = null;

    /**
     * @throws \Exception
     */
    private function __construct()
    {
        if (session_start() === false) {
            throw new \Exception("La session n'a pas réussi à démarrer.");
        }

        if (!isset($_SESSION["lastConnexion"]) || time() - $_SESSION["lastConnexion"] > 14400)  // 4 heures
        {
            session_unset();
            $this->set("escape", false);

            $enc = new PuzzleEncryptage();
            $this->set("mdp1", $enc->motAleatoir());

            $code = rand(10000, 99999);
            $this->set("mdp2", $code);
        }

        $_SESSION["lastConnexion"] = time();
    }

    public function estEnEscapeRoom() : bool
    {
        return $this->get("escape");
    }

    public function startEscapeRoom()
    {
        $this->set("escape", true);
        Timer::getInstance()->reset();
    }

    public function timerFini()
    {
        return $this->estEnEscapeRoom()
            && Timer::timerFinished();
    }

    public static function getInstance() : Session
    {
        if (is_null(Session::$instance))
            Session::$instance = new Session();
        return Session::$instance;
    }

    public function has(string $nom) : bool
    {
        return isset($_SESSION[$nom]);
    }

    public function set(string $nom, $value) : void{
        $_SESSION[$nom] = $value;
    }

    public function get(string $nom){
        return $_SESSION[$nom] ?? null;
    }

    public function id() : int
    {
        return $_SESSION["idPlayer"] ?? -1;
    }

    public function destroy() : void
    {
        Cookie::supprimer(session_name(), "/"); // supprime le cookie de session
        session_unset();     // vide $_SESSION, equivalent à $_SESSION = []
        session_destroy();   // supprime les données de session stockées
        Session::$instance = null;
    }
}