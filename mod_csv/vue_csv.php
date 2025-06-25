<?php
class vueCsv
{
    public function __construct() {
        // constructeur vide
    }

 public function vue_ajouter_ressource($list_csv) {
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <script src="scriptJs/script.js"></script>
        <title>Mairie de Nanterre editeur csv</title>
        <link rel="icon" href="ressources/logo_Ville-de-Nanterre_bleu.jpg" type="image/jpg">
        <style>
            table {
                border-collapse: collapse;
                margin-bottom: 20px;
                width: 100%;
            }
            th, td {
                border: 1px solid black;
                padding: 8px;
                text-align: left;
            }
            th {
                background-color: #f2f2f2;
                cursor: pointer;
            }
            th.selected {
                background-color: #f99 !important;
                color: #900 !important;
            }
            td.selected {
                background-color: #fdd !important;
                color: #900 !important;
            }
            .table-container {
                display: flex;
                gap: 20px;
                flex-wrap: wrap;
            }
            .table-wrapper {
                padding: 10px;
                flex: 1 1 auto;
            }
            label, select {
                margin-bottom: 8px;
                display: block;
            }
        </style>
    </head>
    <body>

    <!-- Formulaire d'upload -->
    <form action="csv_file_processing/verif_file.php" method="POST" enctype="multipart/form-data">
        <input type="file" id="file_1" name="file_1" accept=".csv, text/csv" required />
        <br><br>
        <input type="submit" value="Importer le fichier">
    </form>

    <hr>

    <?php
    $dir = 'csv_stockage/';

    if (!empty($list_csv)) {
        // On ne commence QUE SI on a au moins 2 fichiers (pour jointure)
        $canDoJoin = count($list_csv) >= 2;

        // Si jointure possible, on ouvre un formulaire global pour les 2 menus de sélection colonnes
        if ($canDoJoin) {
            echo '<form method="POST" action="join_csv_simple.php">';
        }

        echo "<div class='table-container'>";

        // Affichage de chaque tableau + son menu déroulant au-dessus
        for ($i = 0; $i < count($list_csv); $i++) {
            $file = $list_csv[$i];
            $filePath = $dir . $file;

            echo "<div class='table-wrapper'>";

            $session_id = session_id();
            $display_name = str_replace($session_id . '_', '', $file);

            if ($canDoJoin /*&& $i < 2*/) {
                // Pour les 2 premiers fichiers, on affiche le menu de sélection au-dessus du tableau
                $headers = [];
                if (($handle = fopen($filePath, "r")) !== false) {
                    $headers = fgetcsv($handle, 1000, ";");
                    fclose($handle);
                }

                echo "<label for='col_fichier_$i'>Choisir colonne de jointure pour <strong>" . htmlspecialchars($display_name) . "</strong> :</label>";
              
                echo "<select name='col_fichier_$i' id='col_fichier_$i' required>";
                echo "<option value=''>-- Choisir une colonne --</option>";
                foreach ($headers as $col) {
                    echo "<option value='" . htmlspecialchars($col) . "'>" . htmlspecialchars($col) . "</option>";
                }
                echo "</select><br>";

                  if($i != 0 && $i != count($list_csv)-1){
                echo count($list_csv).": ICIIIII";

                echo "<select name='col_fichier_v2_$i' id='col_fichier_$i' required>";
                echo "<option value=''>-- Choisir une colonne --</option>";
                 foreach ($headers as $col) {
                    echo "<option value='" . htmlspecialchars($col) . "'>" . htmlspecialchars($col) . "</option>";
                }
                echo "</select><br>";

                }
            } else {
                // Si pas jointure ou fichier > 2, pas de menu
                echo "<h2>Fichier : " . htmlspecialchars($display_name) . "</h2>";
            }

            if (file_exists($filePath)) {
                echo "<table class='csv-table'>";

                if (($handle = fopen($filePath, "r")) !== false) {
                    $firstLine = true;
                    echo "<input type='hidden' name='colonnes_exclues' id='colonnes_exclues' value=''>";
                    while (($data = fgetcsv($handle, 1000, ";")) !== false) {
                        echo "<tr>";
                        foreach ($data as $index => $cell) {
                            if ($firstLine) {
                                echo "<th data-col='$index'>" . htmlspecialchars($cell) . "</th>";
                            } else {
                                echo "<td data-col='$index'>" . htmlspecialchars($cell) . "</td>";
                            }
                        }
                        echo "</tr>";
                        $firstLine = false;
                    }

                    fclose($handle);
                }

                echo "</table>";
            } else {
                echo "<p>Fichier introuvable : " . htmlspecialchars($file) . "</p>";
            }

            echo "</div>";
        }

        echo "</div>"; // fin table-container

        // Si jointure possible, on ferme formulaire avec bouton submit en bas
        if ($canDoJoin) {
           echo "<button class='download-csv-btn'>Télécharger ce CSV sans colonnes sélectionnées</button>";
            // echo '<br><button type="submit">Faire la jointure et télécharger CSV</button>';
            echo '</form>';
        }

    } else {
        echo "<p>Aucun fichier à afficher.</p>";
    }
    ?>

    </body>
    <footer>
        <p class="text-sm text-gray-400 text-center w-full">&copy; Mairie de Nanterre</p>
    </footer>
    </html>
    <?php
}
}
?>
