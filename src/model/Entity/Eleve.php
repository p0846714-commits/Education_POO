<?php


class Eleve 
{

    public  string $nom ; 
    public  string $prenom;
    public  string $ref;
    public  string $numero;
    public  string $adresse;



  public function __construct(string $nom ,string $prenom, string $ref,string $numero,  string $adresse )
  {

          $this -> nom = $nom;
          $this -> prenom = $prenom;
          $this -> ref = $ref;
          $this -> numero =$numero;
          $this -> adresse = $adresse;
    
  }
  
}