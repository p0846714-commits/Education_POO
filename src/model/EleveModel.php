<?php



class EleveModel 
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
                $this-> pdo = $pdo;

    }

    public function getAllEleve(){
        $sql="

            SELECT * FROM eleves;

        ";
    }


}
