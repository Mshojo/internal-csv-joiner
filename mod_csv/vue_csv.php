<?php
class vueCsv
{
    public function __construct() {}

    public function vue_ajouter_ressource($list_csv) {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <script src="scriptJs/script.js"></script>
            <link rel="stylesheet" href="../style/styles.css">
            <title>Mairie de Nanterre éditeur CSV</title>
            <link rel="icon" href="ressources/logo_Ville-de-Nanterre_bleu.jpg" type="image/jpg">
            <style>
                table { border-collapse: collapse; margin-bottom: 20px; width: 100%; }
                th, td { border: 1px solid black; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; cursor: pointer; }
                th.selected, td.selected { background-color: #fdd; color: #900; }
                .table-container { display: flex; gap: 20px; flex-wrap: wrap; }
                .table-wrapper { padding: 10px; flex: 1 1 auto; }
                label, select { margin-bottom: 8px; display: block; }
            </style>
        </head>
        <body>

        <!-- Formulaire d'import simple -->
        <form action="csv_file_processing/verif_file.php" method="POST" enctype="multipart/form-data">
            <input type="file" id="file_1" name="file_1" accept=".csv, text/csv" required />
            <br><br>
            <input type="submit" value="Importer le fichier">
        </form>

        <hr>

        <?php
        $dir = 'csv_stockage/';

        if (!empty($list_csv)) {
            $canDoJoin = count($list_csv) >= 2;

            if ($canDoJoin) {
                // Formulaire pour la jointure avec id et champ caché unique
                echo '<form id="joinForm" method="POST" action="index.php?module=csv&action=jointure">';
                echo '<input type="hidden" name="colonnes_exclues" id="colonnes_exclues" value="">';
            }

            echo "<div class='table-container'>";

            for ($i = 0; $i < count($list_csv); $i++) {
                $file = $list_csv[$i];
                $filePath = $dir . $file;

                echo "<div class='table-wrapper'>";

                $session_id = session_id();
                $display_name = str_replace($session_id . '_', '', $file);

                echo "<h3>" . htmlspecialchars($display_name) . "</h3>";

                if ($canDoJoin) {
                    $headers = [];
                    if (($handle = fopen($filePath, "r")) !== false) {
                        $headers = fgetcsv($handle, 1000, ";");
                        fclose($handle);
                    }

                    // Sélection des colonnes pour jointure
                    if ($i == 0 || $i == count($list_csv) - 1) {
                        echo "<label for='col_fichier_{$i}'>Colonne de jointure :</label>";
                        echo "<select name='col_fichier_{$i}' id='col_fichier_{$i}' required>";
                        echo "<option value=''>-- Choisir une colonne --</option>";
                        foreach ($headers as $col) {
                            echo "<option value='" . htmlspecialchars($col) . "'>" . htmlspecialchars($col) . "</option>";
                        }
                        echo "</select><br>";
                    } else {
                        echo "<label for='col_fichier_{$i}_1'>Colonne de jointure 1 :</label>";
                        echo "<select name='col_fichier_{$i}[]' id='col_fichier_{$i}_1' required>";
                        echo "<option value=''>-- Choisir une colonne --</option>";
                        foreach ($headers as $col) {
                            echo "<option value='" . htmlspecialchars($col) . "'>" . htmlspecialchars($col) . "</option>";
                        }
                        echo "</select><br>";

                        echo "<label for='col_fichier_{$i}_2'>Colonne de jointure 2 :</label>";
                        echo "<select name='col_fichier_{$i}[]' id='col_fichier_{$i}_2' required>";
                        echo "<option value=''>-- Choisir une colonne --</option>";
                        foreach ($headers as $col) {
                            echo "<option value='" . htmlspecialchars($col) . "'>" . htmlspecialchars($col) . "</option>";
                        }
                        echo "</select><br>";
                    }

                    // Table associée à ce fichier (une fois)
                    echo "<input type='hidden' name='tables[]' value='" . htmlspecialchars($display_name) . "'>";
                }

                // Affichage du contenu CSV
                if (file_exists($filePath)) {
                    echo "<table class='csv-table'>";
                    if (($handle = fopen($filePath, "r")) !== false) {
                        $firstLine = true;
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

                echo "</div>"; // .table-wrapper
            }

            echo "</div>"; // .table-container

            if ($canDoJoin) {
                echo "<button type='button' id='downloadBtn'>Télécharger CSV après jointure</button>";
                echo "</form>";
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
