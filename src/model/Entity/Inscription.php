<?php


class Inscription 
{

    public Eleve $eleve_id;
    public classe $classe;
    public Utilisateur $utilisateur;

    public function __construct(Eleve $eleve_id, classe $classe, Utilisateur $utilisateur)
    {

        $this -> eleve_id = $eleve_id;


    }
   
}
