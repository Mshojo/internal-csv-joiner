<?php 

class ModeleCsv {

    private $dir = 'csv_stockage/';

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

    private function jointureInterne($table1, $table2, $col1, $col2) {
        $result = [];
        $index2 = [];
        foreach ($table2 as $r2) {
            $val = $r2[$col2];
            $index2[$val][] = $r2;
        }

        foreach ($table1 as $r1) {
            $val = $r1[$col1];
            if (isset($index2[$val])) {
                foreach ($index2[$val] as $r2) {
                    $result[] = array_merge($r1, $r2);
                }
            }
        }
        return $result;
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
        $result = $this->jointureInterne($result, $table2, $colsJointure[$i - 1], $colsJointure[$i]);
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

}