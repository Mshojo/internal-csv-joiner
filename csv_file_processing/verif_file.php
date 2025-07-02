<?php
session_start();


$file_name = basename($_FILES['file_1']['name']);
$file_type = $_FILES['file_1']['type'];
$extension = pathinfo($file_name, PATHINFO_EXTENSION);

$uploadDir = __DIR__ . '/../csv_stockage/';
$uploadFile = $uploadDir  . session_id(). "_". $file_name;


if(strtolower($extension) != "csv"){
    echo " mauvais format de fichier";
}else {
    echo "fichier valide ". $file_type;
}



// Déplacement du fichier uploadé
            if (move_uploaded_file($_FILES['file_1']['tmp_name'], $uploadFile)) {
                //header("Location: ../../../index.php?module=ressource&action=insertionfile&file=" . urlencode($pathFile) . "&idProjet=" . $idProjet . '&filename=' . $fileName . '&miseEnAvant=' . $miseEnAvant . '&lienVideo=' . urlencode($lienVideo));
                header("Location: ../index.php?module=csv&action=loadFileInBd");
                exit;
            } else {
                echo 'Erreur lors de l\'upload du fichier.';
            }
        
    


?>