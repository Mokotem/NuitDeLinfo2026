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
        if ($this->checkTimer())
        {
            return;
        }

        $this->showp("homeView.php");
    }

    public function escape()
    {
        if ($this->checkTimer())
        {
            return;
        }
        Session::getInstance()->startEscapeRoom();
        $this->defaultAction();
    }

    public function codecyber()
    {
        if ($this->checkTimer())
        {
            return;
        }
        $code = $_POST["code"];

        if ($code == Session::getInstance()->get("mdp1")."73422")
        {
            Session::getInstance()->destroy();
            $this->showp("codebon.php");
        }
        else
        {
            $this->showp("codepasbon.php");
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