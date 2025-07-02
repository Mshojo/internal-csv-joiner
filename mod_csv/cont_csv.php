<?php
include_once 'modele_csv.php';
include_once 'vue_csv.php';

class ContCsv {
    private $modele;
    private $vue;
    private $action;

    public function __construct() {
        $this->modele = new ModeleCsv();
        $this->vue = new VueCsv();

        // Récupérer l'action depuis GET, par défaut 'vueUpload'
        $this->action = isset($_GET['action']) ? $_GET['action'] : "vueUpload";
    }

    public function exec() {
        switch ($this->action) {
            case "vueUpload": 
                $this->controller_vue_upload();
                break;
            // Ajoute d'autres actions si besoin
            case "fileDeleteBySession": 
                $this->controllerFileBySession();
            break;
            case "loadFileInBd": // <-- ajout ici
                $this->controllerLoadFileInBd();
                break;
            case "jointure": // <-- ajout ici
                echo "uiefoz";
                $this->jointureSql();
                break;
            default:
                // Optionnel: afficher une erreur ou la vue par défaut
                $this->controller_vue_upload();
                break;
        }
    }

    public function controller_vue_upload() {
        // Affiche la vue en envoyant la liste des fichiers CSV du user
        $list_csv = $this->controller_get_csv();
        $this->vue->vue_ajouter_ressource($list_csv);
    }

    public function controller_get_csv() {
        return $this->modele->liste_fichier_csv_par_user();
    }

     public function controllerFileBySession() {
        return $this->modele->deleteFilePerUser();
    }

      public function jointureSql() {
        return $this->modele->jointureSql();
    }

    public function controllerLoadFileInBd() {
    $this->modele->load_file_in_bd();
    // Redirection ou vue de confirmation
    header("Location: index.php?module=csv");
    exit;
    }
}
?>
