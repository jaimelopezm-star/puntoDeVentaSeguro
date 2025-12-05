<?php

class Conexion{

    // public static function conectar(){

    //     $link = new PDO(
    //         "mysql:host=45.55.94.11;dbname=demopv_cp",
    //         "root",
    //         "PPCDSALVJSMBD#1"
    //     );


    //     //Lo que venga con caracteres latinos los podamos usar sin problema 
    //     $link->exec("set names utf8");

    //     return $link;
    // }

    // public static function conectar(){

    //     $link = new PDO(
    //         "mysql:host=45.55.94.11;dbname=marymar_cp",
    //         "root",
    //         "PPCDSALVJSMBD#1"
    //     );


    //     //Lo que venga con caracteres latinos los podamos usar sin problema 
    //     $link->exec("set names utf8");

    //     return $link;
    // }
    
    

    public static function conectar(){

        $link = new PDO(
            "mysql:host=localhost;dbname=puntodeventa_cp", 
            "root", 
            ""
        );

        #Lo que venga con caracteres latinos los podamos usar sin problema 
        $link->exec("set names utf8");

        return $link;
    }
    


    public static function close(){}
}