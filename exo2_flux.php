<?php

require_once 'config.php';

function mention($note) {
    if ($note >= 16) {
        return "Très bien";
    } elseif ($note >= 14) {
        return "Bien";
    } elseif ($note >= 12) {
        return "Assez bien";
    } elseif ($note > SEUIL) {
        return "Passable";
    } else {
        return "Ajourné";
    }
}

echo "<h3>Exercice 2.1 : Mentions</h3>";
echo "Note 17.5 : " . mention(17.5) . "<br>";
echo "Note 14 : " . mention(14) . "<br>";
echo "Note 11 : " . mention(11) . "<br>";
echo "Note 8 : " . mention(8) . "<br><hr>";


echo "<h3>Exercice 2.2 : Switch (Mois courant)</h3>";
$mois_courant = date("m");
$nom_mois = "";

switch ($mois_courant) {
    case '01': $nom_mois = "Janvier"; break;
    case '02': $nom_mois = "Février"; break;
    case '03': $nom_mois = "Mars"; break;
    case '04': $nom_mois = "Avril"; break;
    case '05': $nom_mois = "Mai"; break;
    case '06': $nom_mois = "Juin"; break;
    case '07': $nom_mois = "Juillet"; break;
    case '08': $nom_mois = "Août"; break;
    case '09': $nom_mois = "Septembre"; break;
    case '10': $nom_mois = "Octobre"; break;
    case '11': $nom_mois = "Novembre"; break;
    case '12': $nom_mois = "Décembre"; break;
    default: $nom_mois = "Mois inconnu";
}

echo "Le mois courant est : $nom_mois<br>";

echo "<hr>";


echo "<h3>Exercice 2.3 : Boucles</h3>";

echo "<b>1. Triangle d'étoiles :</b><br>";
for ($i = 1; $i <= 6; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "<br>";
}
echo "<br>";

echo "<b>2. Nombres de 0 à 20 (10 en gras avec while) :</b><br>";
$k = 0;
while ($k <= 20) {
    if ($k == 10) {
        echo "<b>$k</b> ";
    } else {
        echo "$k ";
    }
    $k += 2;
}
echo "<br><br>";

echo "<b>3. Nombres pairs de 0 à 10 :</b><br>";
for ($i = 0; $i <= 10; $i++) {
    if ($i % 2 != 0) {
        continue;
    }
    echo "$i ";
}
echo "<br><br>";

echo "<b>4. Test de break 2 :</b><br>";
$n = 1;
while (true) {
    switch ($n) {
        case 5:
            echo "At 5<br>";
            break;
        case 10:
            echo "At 10; quitting<br>";
            break 2;
    }
    $n++;
}
echo "<br>";

echo "<b>5. Même affichage avec do-while :</b><br>";
$m = 0;
do {
    if ($m == 10) {
        echo "<b>$m</b> ";
    } else {
        echo "$m ";
    }
    $m += 2;
} while ($m <= 20);
echo "<br>";