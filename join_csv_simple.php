<?php
session_start();
include_once 'mod_csv/modele_csv.php';

if (!isset($_POST['col_fichier_0']) || !isset($_POST['col_fichier_1'])) {
    die("Colonnes de jointure non définies.");
}
$modele = new ModeleCsv();
/*$col1 = $_POST['col_fichier_0'];
$col2 = $_POST['col_fichier_1'];
*/
$listCol = [];
$nbFichiers = $modele->nombreFichiersCsvUtilisateur();

for ($i = 0; $i < $nbFichiers; $i++) {
    $key = 'col_fichier_' . $i;
    if (isset($_POST[$key]) && !empty($_POST[$key])) {
        $listCol[] = $_POST[$key];
    } else {
        die("La colonne de jointure pour le fichier $i n'a pas été sélectionnée.");
    }
}

$colonnesExclues = [];
if (!empty($_POST['colonnes_exclues'])) {
    $colonnesExclues = json_decode($_POST['colonnes_exclues'], true);
}


try {
    $csv = $modele->faireJointureEtRetournerCSV($listCol,$colonnesExclues);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="result_join.csv"');
    echo $csv;
    exit;

} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}

?>