
<?php

// 1. Déclaration du tableau associatif multidimensionnel : Cours slide 64
$serveurs = array(

    "api-01" => array(
        "cpu" => 45,
        "ram" => 60,
        "status" => "1"
    ),

    "api-02" => array(
        "cpu" => 92,
        "ram" => 78,
        "status" => "1"
    ),

    "db-prod" => array(
        "cpu" => 70,
        "ram" => 95,
        "status" => "1"
    ),

    "web-01" => array(
        "cpu" => 30,
        "ram" => 40,
        "status" => "1"
    ),

    "web-02" => array(
        "cpu" => 55,
        "ram" => 65,
        "status" => "0"
    ),

    "cache-01" => array(
        "cpu" => 88,
        "ram" => 92,
        "status" => "1"
    )

);

// 2. Initialisation des variables statistiques
$total_online_servers = 0;
$total_scores = 0;
$best_score = -1;
$best_serv = "";

// 3. Début du document HTML
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>

<body>

    <h2>Monitoring de serveurs</h2>

    <!-- 4. Tableau HTML avec les identifiants demandés -->
    <table id="table1" border="1">

        <tr>
            <th>Serveur</th>
            <th>CPU%</th>
            <th>RAM%</th>
            <th>Status</th>
            <th>Score</th>
            <th>Etat</th>
        </tr>

        <?php

        // 5. Parcours des serveurs : Cours slide 69
        foreach ($serveurs as $nom => $infos)
        {

            $cpu = $infos["cpu"];
            $ram = $infos["ram"];
            $status = $infos["status"];

            // 6. Calcul du score : Cours slide 66
            $score = 100 - ($cpu + $ram) / 2;

            // 7. Comptage des serveurs online
            if ($status == "1") {
                $total_online_servers++;
            }

            // 8. Calcul de la somme des scores
            $total_scores = $total_scores + $score;

            // 9. Recherche du meilleur serveur
            if ($score > $best_score) {
                $best_score = $score;
                $best_serv = $nom;
            }

            // 10. Détermination de l'état : Cours slide 67
            if ($cpu > 85 || $ram > 90) {
                $etat = "CRITIQUE";
            }
            elseif ($score >= 50) {
                $etat = "OK";
            }
            else {
                $etat = "ATTENTION";
            }

            // 11. Détermination de la couleur : Cours slide 67
            if ($status == "0") {
                $couleur = "rgb(200,200,200)";
            }
            elseif ($cpu > 85 || $ram > 90) {
                $couleur = "rgb(255,180,180)";
            }
            elseif ($score >= 50) {
                $couleur = "rgb(180,255,180)";
            }
            else {
                $couleur = "rgb(255,220,150)";
            }

            // 12. Conversion du statut
            if ($status == "1") {
                $statusText = "online";
            }
            else {
                $statusText = "offline";
            }

        ?>

        <!-- 13. Affichage des informations du serveur -->
        <tr class="row"
            style="background-color: <?php echo $couleur; ?>;">

            <td class="serveur">
                <?php echo $nom; ?>
            </td>

            <td class="cpu">
                <?php echo $cpu; ?>
            </td>

            <td class="ram">
                <?php echo $ram; ?>
            </td>

            <td class="status">
                <?php echo $statusText; ?>
            </td>

            <td class="score">
                <?php echo $score; ?>
            </td>

            <td class="etat">
                <?php echo $etat; ?>
            </td>

        </tr>

        <?php
        }
        ?>

    </table>

    <?php

    // 14. Calcul du score moyen : Cours slide 65 (count)
    $moy_scores = $total_scores / count($serveurs);

    ?>

    <!-- 15. Affichage des statistiques -->
    <h3>Résumé</h3>

    <p>
        Total des serveurs online :
        <span id="total_online_servers">
            <?php echo $total_online_servers; ?>
        </span>
    </p>

    <p>
        Moyenne des scores :
        <span id="moy_scores">
            <?php echo $moy_scores; ?>
        </span>
    </p>

    <p>
        Meilleur serveur :
        <span id="best_serv">
            <?php echo $best_serv . " (" . $best_score . ")"; ?>
        </span>
    </p>

</body>
</html>
