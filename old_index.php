<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Mairie de Nanterre editeur csv</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js"></script>
  <link rel="icon" href="ressources/logo_Ville-de-Nanterre_bleu.jpg" type="image/jpg">

</head>
<body>

<form action="csv_file_processing/verif_file.php" method="POST" enctype="multipart/form-data">
<input type="file" id="file_1" name="file_1" accept=".csv, text/csv" />
<br><br>

<input type="submit" value="Télécharger le fichier">


<?php
$dir = 'csv_stockage/'; // Dossier contenant les CSV

// Vérifier si le dossier existe
if (is_dir($dir)) {
    // Scanner le dossier
    $files = scandir($dir);
    $firstLine = true;

    // Parcourir les fichiers
    foreach ($files as $file) {
        // Vérifier l'extension
        if (pathinfo($file, PATHINFO_EXTENSION) == 'csv') {
            echo "<h2>Fichier : $file</h2>";
            echo "<table border='1' cellpadding='5' cellspacing='0'>";

            // Ouvrir le fichier
            if (($handle = fopen($dir . $file, "r")) !== FALSE) {
                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    foreach ($data as $cell) {

                      if($firstLine){
                          echo "<tr>";
                          echo "<th>" . htmlspecialchars($cell) . "</th>";
                          echo "</tr>";

                        }

                        else{ 
                          echo "<tr>"; 
                          echo "<td>" . htmlspecialchars($cell) . "</td>";
                          echo "</tr>";

                        }
                      }
                    $firstLine = false; // On a passé l'en-tête
                }
                fclose($handle);
            }

            echo "</table><br>";
        }
    }
} else {
    echo "Le dossier spécifié n'existe pas.";
}
?>
</form>
</body>
</html>