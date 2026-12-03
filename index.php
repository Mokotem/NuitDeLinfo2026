<?php

$ESCAPE = true;

require_once __DIR__ . "/src/lib/Psr4AutoloaderClass.php";

use NDI\lib\Psr4AutoloaderClass;

$loader = new Psr4AutoloaderClass(false);
$loader->register();
$loader->addNamespace("NDI", __DIR__ . "/src");

use NDI\Controler\BaseControler;
use NDI\Service\Errors\GGCError;

set_time_limit(10);

BaseControler::call($_GET["bro"] ?? null, $_GET["action"] ?? null);

