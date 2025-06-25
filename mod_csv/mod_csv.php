<?php

include_once 'mod_csv/cont_csv.php';

class ModCsv{
    
    private $controleur;

    public function __construct() {
        $this->controleur = new ContCsv();
    }

    public function exec(){

       $this->controleur->exec();
    }

}

?>