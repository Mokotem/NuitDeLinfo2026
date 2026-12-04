
<?php
use NDI\Modele\Session;
 ?>

<nav>
    <div>
        <a href="?bro=home">Musée</a>
    </div>

    <div>
    <?php
    if (Session::getInstance()->estEnEscapeRoom())
    {
        echo "<a href='?bro=home&action=quitescape'>Quiter l'escape game</a>";
    }
    else
    {
        echo "<a href='?bro=home&action=escape'>Cyber Escape Challenge</a>";
    }
    ?>
    </div>
</nav>
<?php
if (Session::getInstance()->estEnEscapeRoom())
{
    include __DIR__."/timer.php";
}
?>
