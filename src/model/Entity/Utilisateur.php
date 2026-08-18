<?php


class Utilisateur 
{
    public string $nom;
    public string $prenom;
    public string $login;
    public string $password;
    public Role   $role;

    public function __construct(string $nom, string $prenom, string $login, string $password, Role   $role)
    {
        
        $this -> nom = $nom;
        $this -> prenom = $prenom;
        $this -> login = $login;
        $this -> password = $password;
        $this -> role = $role;

    }
    
}
