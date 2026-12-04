
<h1>
    Musée des inventions
</h1>

<div class="line"></div>

<section>
    <h2>
        Salle 1
    </h2>
    <a href="?bro=salle&num=1">
        2006 - 2015: Le Bitcoin
    </a>
</section>

<div class="line"></div>

<section>
    <h2>
        Salle 3
    </h2>
    <a href="?bro=salle&num=3">
        2036 - 2046: Résolveur De conjecture mathématique
    </a>
</section>
<div class="line"></div>

<section>
    <h2>
        Salle 4
    </h2>
    <a href="?bro=salle&num=4">
        2026 - 2035: L'ultra prédicteur de lancer de dé.
    </a>
</section>

<div class="line"></div>

<?php

if (\NDI\Modele\Session::getInstance()->estEnEscapeRoom())
{
    include __DIR__."/escapeInput.php";
}

?>

