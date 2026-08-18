<?php

class Classe 
  {

  public  string $nomClasse;
  public etablissement $etablissement_id;

  public function __construct(string $nomClasse, etablissement $etablissement_id)
  {

    $this -> nomClasse = $nomClasse;
    $this -> etablissement_id = $etablissement_id;

  }

  }  
