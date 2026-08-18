<?php

require_once dirname(__DIR__)."/Entity/Inscription.php";

//require_once dirname(__DIR__)."/src/core/Database.php";



class InscriptionRepository
{
    public static function getAllInscriptionsAndEleves(int $idAnnee): array
    {
        $sql = "select i.id, e.nomcomplet, e.matricule, c.nom as classe, r.nom as nomresponsable, r.prenom as prenomresponsable, r.numero ,et.nom as nometablissement, e.id as eleve_id, c.id as classe_id, r.id as responsable_id, et.id as etablissement_id
            from inscriptions i
            inner join eleves e on e.id = i.id_eleve
            inner join responsables r on r.id = e.id_responsable
            inner join classes c on c.id = i.id_classe
            inner join etablissements et on et.id = c.id_etablissement
            where i.id_annee = :idAnnee";


        $resultat = Database::executeQuery($sql, ["idAnnee" => $idAnnee], false);

        return $resultat;
    }
}
