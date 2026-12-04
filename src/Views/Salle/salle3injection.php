<?php
/**
 * @var string $conjecture;
 */
?>

<div class="escape">
    <h2>Cyber Escape Challenge </h2>
    <p>
        En inspectant le code de cette page web, vous vous rendez compte qu'il existe une injection javascript:
    </p>
    <xmp>
        let conjecture = '<?=htmlspecialchars($conjecture)?>';
    </xmp>
    <p>
        où <strong><?=htmlspecialchars($conjecture)?></strong> est le champ à remplir.
    </p>
    <p>
        En écoutant les discussions lors de la nuit de l'info,
        vous êtes au courrant de l'existance d'une variable 'codeSuperSecret'
        qui est dans la meme portée que l'injection.
    </p>
    <p>
        <strong>Pour obtenir le code de la salle 3:</strong>
    </p>
    <ul>
        <li>Exploiter l'injection pour accéder à la variable
            <strong>codeSuperSecret</strong> et l'afficher.</li>
    </ul>
    <p>aide: vous vouvez utiliser la fonction 'afficher()'</p>
</div>