
<?php

use \NDI\Modele\Conjecture;

/**
 * @var Conjecture $resconjecture
 * @var string $conjecture
 */


$annee = 2034;
?>

<h1>
    <?=$annee?>
</h1>
<h2>
    Bienvenu dans le solveur de conjecture mathématique !!!
</h2>

<div class="line"></div>

<p>
    En <?=$annee?>, la scientifique Rio Futaba a inventé un algorithme
    permettant de vérifier n'importe quel conjecture mathématique.
</p>


<div class="centered flat">
    <p id="idconj" class="blockline">pas de conjecture</p>
</div>
<div id="resultatConjecture">
    <div id="textconjecture">

    </div>
</div>

<script src="web/scripts/codeSalle3.js"></script>
<form name="form1" action="?bro=salle&action=salle3" method="post">
    <div>
        <label for=""></label>
        <input required
               type="text"
               name="conjecture"
               placeholder="écrire une conjecture"
               max="128"
               value="<?=$resconjecture == Conjecture::Aucun ? '' : $conjecture?>"
        />
        <p id="idmessage"></p>
    </div>

    <p>
        Entrez n'importe quel conjecture dans le champ d'entrée, et
        l'algorithme vous dira si elle est vrai ou fausse.
    </p>
    <div>
        <button type="submit">Vérifier la conjecture</button>
    </div>
    <script>
        async function sleep(ms)
        {
            return new Promise((resolve) => setTimeout(resolve, ms));
        }

        async function main()
        {
            let conjecture = '<?=$conjecture?>';
            let resultat = '<?=$resconjecture->value?>';
            titleconjecture = document.getElementById("idconj");
            divresultat = document.getElementById("resultatConjecture");
            description = document.getElementById("textconjecture");

            if (resultat == "aucun")
            {
                description.innerHTML = "En attente d'une conjecture.";
                return;
            }

            description.innerHTML = "";
            titleconjecture.innerHTML = "résolution de la conjecture ...";

            await sleep(2000);

            titleconjecture.textContent = conjecture;
            divresultat.classList.add(resultat);

            if (resultat == "vrai")
            {
                description.innerHTML = "La conjecture est vrai !";
            }
            else
            {
                description.innerHTML = "La conjecture est fausse.";
            }
        }


        main();
    </script>

    <?php
    if (\NDI\Modele\Session::getInstance()->estEnEscapeRoom())
    {
        include __DIR__."/salle3injection.php";
    }
    ?>
</form>
<div class="blockline item">
    <img src="web/content/futaba1.png"/>
    <a href="https://x.com/futabadoodles/status/2123866291903897909?a=sQC6uBekdaS7ulAdl5Y&s=20">@futabadoodles</a>
</div>
