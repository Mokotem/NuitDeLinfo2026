<?php

namespace NDI\Controler;

use NDI\Modele\Conjecture;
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
        $solveur = new PuzzleEncryptage("salut","az");

        $code = $solveur->encrypt();

        $this->showp("salle1/salle1.php",
        [
            "code" => $code
        ]);
    }
    public function salle4()
    {
        $this->showp("salle4/salle4.php",
        []);
    }
}