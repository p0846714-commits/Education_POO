<?php


class InscriptionModel 
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
                $this-> pdo = $pdo;


    }

    public function getAllInscription(){
        $sql="

            SELECT * FROM inscription;

        ";
    }


}
