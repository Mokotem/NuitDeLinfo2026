<?php

namespace NDI\Controler;

use NDI\Controler\BaseControler;
use NDI\Modele\Session;


class HomeControler extends BaseControler
{
    public function __construct()
    {
        parent::__construct("Home");
    }

    public function home()
    {
        if (Session::getInstance()->timerFini())
        {
            $this->showp("../endings/badInding.php");
            return;
        }

        $this->showp("homeView.php");
    }

    public function escape()
    {
        Session::getInstance()->startEscapeRoom();
        $this->defaultAction();
    }

    public function codecyber()
    {
        $code = $_POST["code"];

        if ($code == "1234")
        {
            $this->showp("codepasbon.php");
        }
        else
        {
            $this->showp("codebon.php");
        }
    }

    public function quitescape()
    {
        Session::getInstance()->destroy();
        $this->defaultAction();
    }

    /**
     * @inheritDoc
     */
    public function defaultAction()
    {
        $this->home();
    }
}

?>