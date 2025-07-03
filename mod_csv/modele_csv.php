<?php 
class ModeleCsv{

    private $dir = 'csv_stockage/';
    
    public function __construct() {
        Connexion::initConnexion();
        $this->bdd = Connexion::getBdd();
    }

    public function liste_fichier_csv_par_user(){
        $session_id = session_id(); 
        $dir = $this->dir; 

        $fileList = [];

        if (is_dir($dir)) {
            $files = scandir($dir);

            foreach ($files as $file) {
                // Vérifie si le nom commence par l'ID session et finit par .csv
                if (
                    pathinfo($file, PATHINFO_EXTENSION) === 'csv' &&
                    strpos($file, $session_id) === 0
                ) {
                    $fileList[] = $file;
                }
            }
        }

        return $fileList;
    }

    private function lireCSV($filePath) {
        $rows = [];
        $headers = [];
        if (($handle = fopen($filePath, "r")) !== false) {
            $headers = fgetcsv($handle, 1000, ";");
            while (($data = fgetcsv($handle, 1000, ";")) !== false) {
                $row = [];
                foreach ($headers as $i => $header) {
                    $row[$header] = $data[$i] ?? '';
                }
                $rows[] = $row;
            }
            fclose($handle);
        }
        return [$headers, $rows];
    }

 private function jointureInterne($table1, $table2, $cols1, $cols2) {
    $result = [];
    $index2 = [];

    // Construire l’index sur table2
    foreach ($table2 as $r2) {
        $val = $this->buildCompositeKey($r2, $cols2);
        $index2[$val][] = $r2;
    }

    // Pour chaque ligne de table1, on tente la jointure
    foreach ($table1 as $r1) {
        $val = $this->buildCompositeKey($r1, $cols1);
        if (isset($index2[$val])) {
            foreach ($index2[$val] as $r2) {
                $result[] = array_merge($r1, $r2);
            }
        }
    }

    return $result;
}


private function buildCompositeKey($row, $cols) {
    if (!is_array($cols)) {
        $cols = [$cols];
    }

    $keyParts = [];
    foreach ($cols as $col) {
$col = trim($col);
$keyParts[] = isset($row[$col]) ? trim($row[$col]) : '';
    }

    $key = implode('___', $keyParts);
    // DEBUG
    echo "<pre>KEY: " . $key . "</pre>";
    return $key;
}

    // Fonction publique pour faire la jointure et retourner le CSV en string
public function faireJointureEtRetournerCSV(array $colsJointure, array $colonnesASupprimer = []) {
        $files = $this->liste_fichier_csv_par_user();
        $colonnesAExclure = $colonnesASupprimer;    if (count($files) < 2) {
        throw new Exception("Il faut au moins 2 fichiers pour faire la jointure.");
    }

    if (count($colsJointure) < count($files)) {
        throw new Exception("Le nombre de colonnes de jointure doit correspondre au nombre de fichiers.");
    }

    // On charge le premier fichier
    list($headers, $result) = $this->lireCSV($this->dir . $files[0]);

    // On itère à partir du deuxième fichier
    for ($i = 1; $i < count($files); $i++) {
        list($headers2, $table2) = $this->lireCSV($this->dir . $files[$i]);
$colsGauche = $colsJointure[$i - 1];
$colsDroite = $colsJointure[$i];
$result = $this->jointureInterne($result, $table2, $colsGauche, $colsDroite);
    }

    // Préparer toutes les colonnes du résultat (unique)
    $allCols = [];
    foreach ($result as $r) {
        $allCols = array_merge($allCols, array_keys($r));
    }
    $allCols = array_unique($allCols);

    $allCols = array_filter($allCols, function($col) use ($colonnesAExclure) {
    return !in_array($col, $colonnesAExclure);
});


    // Générer CSV dans une variable tampon
    ob_start();
    $out = fopen('php://output', 'w');
    fputcsv($out, $allCols, ';');
    foreach ($result as $r) {
        $line = [];
        foreach ($allCols as $c) {
            $line[] = $r[$c] ?? '';
        }
        fputcsv($out, $line, ';');
    }
    fclose($out);
    return ob_get_clean();
}

    public function nombreFichiersCsvUtilisateur() {
    $session_id = session_id();
    $dir = $this->dir;

    $count = 0;

    if (is_dir($dir)) {
        $files = scandir($dir);

        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'csv' && strpos($file, $session_id) === 0) {
                $count++;
            }
        }
    }
    //echo $result;
if (empty($result)) {
    echo "Aucune correspondance trouvée entre les fichiers selon les colonnes de jointure choisies.";
    exit;
}

    return $count;
}

public function deleteFilePerUser(){
    
   $files = $this->liste_fichier_csv_par_user();
   $dir = 'csv_stockage/';


    foreach ($files as $file) {
        $filePath = $dir . $file;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

}

public function load_file_in_bd() {
    $files = $this->liste_fichier_csv_par_user();
    $session_id = session_id();
    $dir = $this->dir;
    $pdo = $this->bdd;

    foreach ($files as $file) {
        $filePath = $dir . $file;
        if (!file_exists($filePath)) continue;

        $handle = fopen($filePath, "r");
        if (!$handle) continue;

        $headers = fgetcsv($handle, 1000, ";");
        if (!$headers) continue;

        // Nom de table sans session ID
        $tableName = preg_replace('/[^a-zA-Z0-9_]/', '_', strtolower(str_replace($session_id . '_', '', pathinfo($file, PATHINFO_FILENAME))));
        $tableName = substr($tableName, 0, 64);

        // Supprimer table existante
        $pdo->exec("DROP TABLE IF EXISTS `$tableName`");

        // Créer table
        $cols = [];
        foreach ($headers as $col) {
            $colClean = preg_replace('/[^a-zA-Z0-9_]/', '_', strtolower($col));
            $cols[] = "`$colClean` TEXT";
        }

        $sql = "CREATE TABLE `$tableName` (" . implode(", ", $cols) . ")";
        $pdo->exec($sql);

        // Préparer insert
        $insertCols = array_map(function ($col) {
            return "`" . preg_replace('/[^a-zA-Z0-9_]/', '_', strtolower($col)) . "`";
        }, $headers);
        $placeholders = implode(",", array_fill(0, count($headers), "?"));
        $insertSQL = "INSERT INTO `$tableName` (" . implode(",", $insertCols) . ") VALUES ($placeholders)";
        $stmt = $pdo->prepare($insertSQL);

        while (($row = fgetcsv($handle, 1000, ";")) !== false) {
            $stmt->execute($row);
        }

        fclose($handle);
    }
}
public function executerJointureEtTelechargerCSV() {
    $dir = 'csv_stockage/';
    $tables = $_POST['tables'];
   
    $colonnesExclues = json_decode($_POST['colonnes_exclues'], true); // true pour obtenir un tableau associatif
     //echo $colonnesExclues;
    $table_aliases = [];
    $selects = [];
    $sql = "";

    foreach ($tables as $i => $fileName) {
        $tableName = preg_replace('/[^a-zA-Z0-9_]/', '_', strtolower(str_replace(session_id() . '_', '', pathinfo($fileName, PATHINFO_FILENAME))));
        $filePath = $dir . session_id() . '_' . $fileName;

        if (($handle = fopen($filePath, "r")) !== false) {
            $headers = fgetcsv($handle, 1000, ";");
            fclose($handle);

            $safeHeaders = array_map(function ($h) {
                return preg_replace('/[^a-zA-Z0-9_]/', '_', $h);
            }, $headers);

            foreach ($safeHeaders as $col) {
                if(!in_array($col, $colonnesExclues)){
                $selects[] = "$tableName.`$col`";
                }
            }

            $table_aliases[] = $tableName;
        }
    }

    $sql .= "SELECT " . implode(", ", $selects) . " FROM " . $table_aliases[0];

    for ($i = 1; $i < count($table_aliases); $i++) {
        $leftTable = $table_aliases[$i - 1];
        $rightTable = $table_aliases[$i];

        $colLeft = $_POST["col_fichier_" . ($i - 1)];
        $colRight = $_POST["col_fichier_" . $i];

        if (is_array($colLeft)) $colLeft = $colLeft[1] ?? $colLeft[0];
        if (is_array($colRight)) $colRight = $colRight[0];

        $colLeft = preg_replace('/[^a-zA-Z0-9_]/', '_', $colLeft);
        $colRight = preg_replace('/[^a-zA-Z0-9_]/', '_', $colRight);

        $sql .= " JOIN $rightTable ON $leftTable.`$colLeft` = $rightTable.`$colRight`";
    }
//    echo $sql;
    // Exécute la requête
    $stmt = $this->bdd->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // Forcer téléchargement CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="jointure_result.csv"');

    $output = fopen('php://output', 'w');
    if (count($rows) > 0) {
        fputcsv($output, array_keys($rows[0]), ';');
        foreach ($rows as $row) {
            fputcsv($output, $row, ';');
        }
    }
    
    fclose($output);
    exit; // Très important pour ne rien afficher après
    
}


}