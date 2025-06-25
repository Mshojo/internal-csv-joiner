<?php
class Connexion{

    protected static $bdd;


    public static function initConnexion(){
        self::$bdd = new PDO('mysql:host=localhost;dbname=dutinfopw201617','root','');
    }

    public static function getBdd(){
        return self::$bdd;
    }
}