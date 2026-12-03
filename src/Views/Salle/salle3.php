
<?php

use \NDI\Modele\Conjecture;

/**
 * @var Conjecture $conjecture
 * @var string $nomConjecture
 */
?>

<h1>
    Bienvenu dans le solveur de conjecture mathématique !!!
</h1>

<div class="line"></div>

<p>
    En 2034, la scientifique Rio Futaba a inventé un algorithme
    permettant de vérifier n'importe quel conjecture mathématique.
</p>


<div id="resultatConjecture" class="<?=$conjecture->name?>">
    <div>
    <?php
    if ($conjecture == Conjecture::Vrai)
    {
        echo "La conjecture est vrai !";
    }
    else if ($conjecture == Conjecture::Fausse)
    {
        echo "La conjecture est fausse.";
    }
    else
    {
        echo "En attente d'une conjecture.";
    }
    ?>
    </div>
</div>

<form name="form1" action="?bro=salle&action=salle3" method="post">
    <div>
        <label for=""></label>
        <input required
               type="text"
               name="conjecture"
               placeholder="écrire une conjecture"
               max="128"
               value="<?=$conjecture == Conjecture::Aucun ? '' : $nomConjecture?>"
        />
    </div>

    <div>
        <button type="submit">Vérifier la conjecture</button>
    </div>
</form>
<p>
    Entrez n'importe quel conjecture dans le champ d'entrée, et
    l'algorithme vous dira si elle est vrai ou fausse.
</p>
