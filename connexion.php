<?php
class Connexion{

    protected static $bdd;


    public static function initConnexion(){
        self::$bdd = new PDO('mysql:host=localhost;dbname=projet_csv','root','');
    }

    public static function getBdd(){
        return self::$bdd;
    }
}