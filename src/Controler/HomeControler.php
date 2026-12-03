<?php

namespace NDI\Controler;

use NDI\Controler\BaseControler;


class HomeControler extends BaseControler
{


    public function __construct()
    {
        parent::__construct("Home");
    }

    public function home()
    {
        $this->showp("homeView.php");
    }

    public function debugTimer(){
        $this->showp("TimerDebug.php");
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