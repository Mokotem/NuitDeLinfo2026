<?php

namespace NDI\Controler;

use NDI\Modele\Conjecture;
use NDI\Modele\Session;
use NDI\Service\PuzzleEncryptage;
use NDI\Service\SolveurConjecture;

class SalleControler extends BaseControler
{
    public function __construct()
    {
        parent::__construct("Salle");
    }

    public function defaultAction()
    {
        if (Session::getInstance()->timerFini())
        {
            $this->showp("../endings/badInding.php");
            return;
        }

        if (isset($_GET["num"]))
        {
            switch ($_GET["num"])
            {
                case "1":
                    $this->salle1();
                    return;
                case "2":
                    return;
                case "3":
                    $this->salle3();
                    return;
                case "4":
                    $this->salle4();
                    return;
            }
        }
        else
        {
            parent::call("home");
        }
    }

    public function salle3()
    {
        if (Session::getInstance()->timerFini())
        {
            $this->showp("../endings/badInding.php");
            return;
        }

        $conjecture = Conjecture::Aucun;
        $nom = "";
        if (isset($_POST["conjecture"]))
        {
            $nom = $_POST["conjecture"];
            $resolv = new SolveurConjecture();
            $conjecture = $resolv->resoudre($nom);
        }

        $this->showp("salle3/salle3.php",
        [
            "resconjecture" => $conjecture,
            "conjecture" => $nom
        ]);
    }

    private function salle1()
    {
        if (Session::getInstance()->timerFini())
        {
            $this->showp("../endings/badInding.php");
            return;
        }

        $solveur = new PuzzleEncryptage("salut","az");

        $this->showp("salle1/salle1.php",
        [

        ]);
    }
    public function salle4()
    {
        $this->showp("salle4/salle4.php",
        []);
    }
}