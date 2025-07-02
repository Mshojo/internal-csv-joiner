<?php
session_start();
include_once 'mod_csv/modele_csv.php';

$modele = new ModeleCsv();

$listCol = [];
$nbFichiers = $modele->nombreFichiersCsvUtilisateur();

for ($i = 0; $i < $nbFichiers; $i++) {
    if ($i === 0 || $i === $nbFichiers - 1) {
        $key = 'col_fichier_' . $i;
        if (!isset($_POST[$key]) || empty($_POST[$key])) {
            die("La colonne de jointure pour le fichier $i n'a pas été sélectionnée.");
        }
        $listCol[] = [$_POST[$key]]; // forcé en tableau
    } else {
        $key = 'col_fichier_' . $i;
        if (!isset($_POST[$key]) || count($_POST[$key]) !== 2) {
            die("Deux colonnes de jointure sont requises pour le fichier $i.");
        }
        $listCol[] = $_POST[$key];
    }
}

$colonnesExclues = [];
if (!empty($_POST['colonnes_exclues'])) {
    $colonnesExclues = json_decode($_POST['colonnes_exclues'], true);
}

try {
    $csv = $modele->faireJointureEtRetournerCSV($listCol, $colonnesExclues);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="result_join.csv"');
    echo $csv;
    exit;
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>
    