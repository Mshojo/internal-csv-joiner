<?php
class Site extends VueGenerique{
    private $module;

    public function __construct(){
        $utilisateur_trouve = true; // Remplace ça par ta vérification réelle

        if ($utilisateur_trouve) {
        // Génère un ID unique (ex: UUID simplifié ou ID de BDD)
        $session_id = session_id(); // Identifiant unique de session
        echo "Connexion réussie. ID utilisateur : " . session_id();
        } else {
         echo "Identifiants incorrects.";
        }
        $this->module = isset($_GET['module']) ? $_GET['module'] : "csv";
    }


    public function exec(){
        $moduleClass = "Mod" . ucfirst($this->module);

        if (in_array($this->module, ['csv'])) {

            include_once "mod_{$this->module}/mod_{$this->module}.php";
        } else {
            echo "Module introuvable.";
            return;
        }

       /* if ($this->module === 'csv') {
            header('Location: index.php?module=csv');
            exit();
        }*/

        $module = new $moduleClass();
        ob_start();        
        echo  "<br>".$this->module;

        $module->exec();
        $contenuModule = ob_get_clean();

        if ($this->module === 'csv') {
            echo $contenuModule;
        } else {
           
            $this->header();

            echo $contenuModule;
            //$this->footer();
        }
    }


    public function header(){
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
        <meta charset="utf-8">
        <title>Mairie de Nanterre editeur csv</title>
        <link rel="stylesheet" href="style.css">
        <script src="script.js"></script>
        <link rel="icon" href="ressources/logo_Ville-de-Nanterre_bleu.jpg" type="image/jpg">

        </head>

    <?php
    }


    public function footer(){
        ?>
        </main>
        <footer class="bg-gray-600 border-t shadow-sm py-6">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-center">
                <!-- Texte du copyright -->
                <p class="text-sm text-gray-400 text-center w-full">
                    &copy; Mairie de nanterre
                </p>

                <!-- Liens supplémentaires -->
                <nav class="flex flex-wrap items-center justify-center space-x-4 mt-4">
                    <a href="#" class="text-sm text-gray-400 hover:text-blue-500 hover:underline">Mentions légales</a>
                    <a href="#" class="text-sm text-gray-400 hover:text-blue-500 hover:underline">Politique de confidentialité</a>
                    <a href="#" class="text-sm text-gray-400 hover:text-blue-500 hover:underline">Contact</a>
                </nav>
            </div>
        </footer>

        </body>
        </html>
        <?php
    }

    }
?>