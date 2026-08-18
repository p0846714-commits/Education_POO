<?php


class Responsable 
{

    public string $nom;
    public string $prenom;
    public string $numero;
    public string $adresse;

    public function __construct(string $nom, string $prenom, string $numero, string $adresse)
    {
        $this -> nom = $nom;
        $this -> prenom = $prenom;
        $this -> numero = $numero;
        $this -> adresse = $adresse;
    }
    
}

