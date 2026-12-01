<?php

require_once 'config.php';
require_once 'exo2_flux.php';

$notes = [
    "Mohamed" => 16, "Ahmed" => 14, "Hind" => 13, "Aicha" => 15,
    "Samir" => 13, "Zakaria" => 13, "Rafik" => 10, "Ilham" => 9,
    "Hamza" => 7, "Sami" => 7, "Noura" => 14
];

$modules = ["Programmation Web", "Structures de Données", "Algorithmique"];

echo "<h3>Exercice 3.1 : Affichage des modules</h3>";
echo "Affichage avec foreach :<br>";
foreach ($modules as $module) {
    echo "- $module<br>";
}

echo "Affichage par accès direct aux indices :<br>";
echo "Module 1 : {$modules[0]}<br>";
echo "Module 2 : {$modules[1]}<br>";
echo "Module 3 : {$modules[2]}<br><hr>";


echo "<h3>Exercice 3.2 : Tableau HTML des notes</h3>";
?>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Nom</th>
        <th>Note</th>
        <th>Mention</th>
    </tr>
    <?php foreach ($notes as $nom => $note): ?>
        <?php 
            $mention_texte = mention($note);
            // Si la note est inférieure à SEUIL, la ligne s'affiche en rouge
            $style = ($note < SEUIL) ? 'style="color: red;"' : '';
        ?>
        <tr <?php echo $style; ?>>
            <td><?php echo htmlspecialchars($nom); ?></td>
            <td><?php echo $note; ?></td>
            <td><?php echo $mention_texte; ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<hr>

<?php
echo "<h3>Exercice 3.3 : Statistiques</h3>";

$somme = 0;
$nombre_apprenants = 0;
$meilleure_note = -INF;
$pire_note = INF;

foreach ($notes as $note) {
    $somme += $note;
    $nombre_apprenants++;
    if ($note > $meilleure_note) {
        $meilleure_note = $note;
    }
    if ($note < $pire_note) {
        $pire_note = $note;
    }
}
$moyenne = $somme / $nombre_apprenants;

echo "Calcul manuel -> Somme : $somme | Moyenne : " . round($moyenne, 2) . " | Max : $meilleure_note | Min : $pire_note<br>";

$verif_somme = array_sum($notes);
$verif_count = count($notes);
$verif_moyenne = $verif_somme / $verif_count;
$verif_max = max($notes);
$verif_min = min($notes);

echo "Vérification natives -> Somme : $verif_somme | Moyenne : " . round($verif_moyenne, 2) . " | Max : $verif_max | Min : $verif_min<br>";

$effectifs = [];
foreach ($notes as $note) {
    $m = mention($note);
    if (!isset($effectifs[$m])) {
        $effectifs[$m] = 0;
    }
    $effectifs[$m]++;
}

echo "<b>Effectifs par mention :</b><br>";
foreach ($effectifs as $mention_nom => $count) {
    echo "- $mention_nom : $count apprenant(s)<br>";
}
echo "<hr>";


echo "<h3>Exercice 3.4 : Tris du tableau des notes</h3>";

function afficher_tableau($tab) {
    foreach ($tab as $k => $v) {
        echo "$k => $v<br>";
    }
    echo "<br>";
}

echo "<b>1. Tri par noms croissants (ksort) :</b><br>";
$notes_ksort = $notes;
ksort($notes_ksort);
afficher_tableau($notes_ksort);

echo "<b>2. Tri par notes décroissantes (arsort) :</b><br>";
$notes_arsort = $notes;
arsort($notes_arsort);
afficher_tableau($notes_arsort);

echo "<b>3. Tri par noms décroissants (krsort) :</b><br>";
$notes_krsort = $notes;
krsort($notes_krsort);
afficher_tableau($notes_krsort);

echo "<b>4. Tri par notes croissantes (asort) :</b><br>";
$notes_asort = $notes;
asort($notes_asort);
afficher_tableau($notes_asort);

echo "<hr>";

echo "<h3>Exercice 3.5 : Opérateurs de tableaux</h3>";
$a = ["x" => 1, "y" => 2];
$b = ["y" => 2, "x" => 1];

$union = $a + $b;
$egalite = ($a == $b);
$identite = ($a === $b);

echo "<b>\$a + \$b :</b><br>";
print_r($union);
echo "<br><b>\$a == \$b :</b> " . ($egalite ? 'true' : 'false') . "<br>";
echo "<b>\$a === \$b :</b> " . ($identite ? 'true' : 'false') . "<br>";
