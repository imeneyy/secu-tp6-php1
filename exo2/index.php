<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring de serveurs</title>
</head>
<body>
    
<?php

//Tableau associatif - slide 64

$serveurs=[
    "api-01"=> ["cpu"=> 45,"ram"=> 60,"status"=> "online"],
    "api-02" => ["cpu" => 92, "ram" => 78, "status" => "online"],
    "db-prod" => ["cpu" => 70, "ram" => 95, "status" => "online"],
    "web-01" => ["cpu" => 30, "ram" => 40, "status" => "online"],
    "web-02" => ["cpu" => 55, "ram" => 65, "status" => "offline"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "online"]
];

//initialisation des variables
$total_online_servers=0;
$somme_scores=0;
$best_score=-1;
$best_serv="";

//tableau HTML

echo"<table id='table1' border='1'>";
echo"<tr>";
echo"<th>Serveur</th>";
echo"<th>CPU%</th>";
echo"<th>RAM%</th>";
echo"<th>Status</th>";
echo"<th>Score</th>";
echo"<th>Etat<th/>";
echo"<tr>";

//boucle foreach - slide 69

foreach($serveurs as $nom => $serveur){
    //recap des information du serveur
    $cpu=$serveur["cpu"];
    $ram=$serveur["ram"];
    $status=$serveur["status"];

//calcul du score - page 66
  
    $score=100-(($cpu+$ram)/2);

// inotialisation de l`etat de la couleur
$etat="";
$color="";

//conditions - slide 67

if($status=="offline") {
    $color="rgb(200,200,200)";
    } else if ($cpu > 85 || $ram > 90) {
        $color = "rgb(255,180,180)";
    }
    else if ($score >= 50) {
        $color = "rgb(180,255,180)";
    }
    else {
        $color = "rgb(255,220,150)";
    }
//determination de l`etat du serveur
    if ($cpu > 85 || $ram > 90) {
        $etat = "CRITIQUE";
    }
    else if ($score >= 50) {
        $etat = "OK";
    }
    else {
        $etat = "ATTENTION";
    }

//compter les serveurs online
if($status=="online") {
    $total_online_servers++;
}   
//calculer la somme des scores
$somme_scores+=$score;

//recherch du meilleur serveur
if($score > $best_score){
    $best_score=$score;
    $best_serv=$nom;
}
// Affichage de la ligne HTML
    echo "<tr class='row' style='background-color:$color'>";

    echo "<td class='serveur'>$nom</td>";
    echo "<td class='cpu'>$cpu</td>";
    echo "<td class='ram'>$ram</td>";
    echo "<td class='status'>$status</td>";
    echo "<td class='score'>$score</td>";
    echo "<td class='etat'>$etat</td>";

    echo "</tr>";
}

echo "</table>";

// Calcul de la moyenne des scores
$moy_scores = $somme_scores / count($serveurs);

?>

<h3>Resume</h3>

<p>
    Serveur online:
    <span id="total_onlin_servers">
        <?php echo $total_online_servers; ?> </span>
</p>

<p>
    Score moyen:
    <span id="moy_scores">
    <?php echo $moy_scores; ?> </span>
</p>

<p>
    Meilleur serveur:
    <span id="best_serv">
    <?php echo $best_serv ."(". $best_score .")"; ?> </span>   
</p>

</body>
</html>
