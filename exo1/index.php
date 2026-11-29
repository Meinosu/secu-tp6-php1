
<?php

// 1. Déclaration du tableau associatif : Cours slide 64
$etudiantsNote = array(
    "JOHN" => 9,
    "BOB" => 15.5,
    "RAYANE" => 7,
    "ROSIE" => 13
);

// 2. Déclaration de la fonction : Cours slide 71
function estAdmissible($note)
{
    if ($note >= 10) {
        return true;
    }
    else {
        return false;
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Etudiants - Notes</title>
</head>

<body>

    <h2>Liste des étudiants et leurs notes</h2>

    <!-- Tableau HTML avec identifiant demandé dans le TP -->
    <table id="table1" border="1">

        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>

        <?php

        // 3. Parcours du tableau associatif : Cours slide 69
        foreach ($etudiantsNote as $nom => $note)
        {

            // 4. Vérification de l'admissibilité : Cours slide 67
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";
            }
            else {
                $couleur = "rgb(251,173,173)";
            }

        ?>

        <!-- 5. Affichage de chaque étudiant -->
        <tr class="row"
            style="background-color: <?php echo $couleur; ?>;">

            <td class="etud">
                <?php echo $nom; ?>
            </td>

            <td class="note">
                <?php echo $note; ?>
            </td>

        </tr>

        <?php
        }
        ?>

    </table>

</body>
</html>
