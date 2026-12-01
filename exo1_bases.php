<?php

echo 'Hello PHP<br>';

$x = 10;
$_x = 20;
$Prix_HT = 100;
$état = "Actif";

$a = "premiere";
$A = "seconde";
echo "\$a = $a et \$A = $A (variables bien distinctes).<br><hr>";

require 'config.php';

echo "Établissement : " . ETABLISSEMENT . "<br>";
echo "Note minimum : " . NOTE_MIN . "<br>";
echo "Note maximum : " . NOTE_MAX . "<br>";
echo "Seuil : " . SEUIL . "<br>";

echo "Est-ce que SEUIL est définie ? " . (defined('SEUIL') ? 'Oui' : 'Non') . "<br>";
echo "Est-ce que INCONNUE est définie ? " . (defined('INCONNUE') ? 'Oui' : 'Non') . "<br>";

echo "<hr>";

$prix_ht = 60;
$tva = 20;
$prix_ttc = $prix_ht * (1 + $tva / 100);

echo "Le prix TTC du produit est de $prix_ttc €.<br><hr>";

$test = 42;
$test = (string) $test;
echo "1. Type après cast string : ";
var_dump($test); 
echo "<br>";

echo "2. Cast en booléens :<br>";
var_dump((bool) 0); echo " (0)<br>";
var_dump((bool) 0.0); echo " (0.0)<br>";
var_dump((bool) "0"); echo " (\"0\")<br>";
var_dump((bool) ""); echo " (\"\")<br>";
var_dump((bool) "abc"); echo " (\"abc\")<br>";
var_dump((bool) []); echo " ([])<br>";
var_dump((bool) null); echo " (null)<br>";

echo "3. Conversions numériques et logiques :<br>";
var_dump((int) 3.9); echo " -> (int) 3.9<br>";
var_dump((int) "12abc"); echo " -> (int) \"12abc\"<br>";
var_dump((float) "1.5e3"); echo " -> (float) \"1.5e3\"<br>";
var_dump((int) true); echo " -> (int) true<br>";

$dec = 255; 
$hex = 0xFF; 
$oct = 0377;
$bin = 0b11111111;
echo "4. Le nombre 255 en décimal ($dec), hexadécimal ($hex), octal ($oct) et binaire ($bin).<br><hr>";

$traitees = "égales à";
$ici = 2;

echo "1. Ahmed a dit: \"J'ai réussi\"<br>";
echo "2. Voulez-vous supprimer C:\\*.*?<br>";
echo '3. Ceci n\'affichera pas \n de nouvelle ligne (le \n doit apparaître tel quel)<br>';
echo '4. Les variables ne seront pas $traitees $ici (variables non interprétées)<br>';
echo "5. Les variables seront $traitees $ici (variables interprétées)<br>";

$chaine_etoiles = "*Bonjour les développeurs*";
$chaine_propre = trim($chaine_etoiles, "*");
echo "Chaîne nettoyée : $chaine_propre<br>";

echo "Affichage lettre par lettre :<br>";
for ($i = 0; $i < mb_strlen($chaine_propre); $i++) {
    echo mb_substr($chaine_propre, $i, 1) . "<br>";
}