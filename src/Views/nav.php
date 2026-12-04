
<?php
use NDI\Modele\Session;
 ?>

<nav>
    <div>
        <a href="?bro=home">Home</a>
    </div>

    <div>
        <a href="?bro=home&action=escape">Cyber Escape Challenge</a>
    </div>
<?php
if (Session::getInstance()->estEnEscapeRoom())
{
include __DIR__."/timer.php";
}
else
{

}
    echo "<a href='?bro=home&action=quitescape'>Quiter l'escape game</a>";
?>
</nav>
