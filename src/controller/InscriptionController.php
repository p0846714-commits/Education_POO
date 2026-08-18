<?php


require_once dirname(__DIR__)."/model/Entity/Inscription.php";
require_once dirname(__DIR__)."/model/Repository/InscriptionModel.php";
require_once dirname(__DIR__)."/view/Inscription.html.php";

require_once dirname(__DIR__)."/core/Debug.php";




class EleveController
{

    public function index() {
        $eleves = InscriptionRepository::getAllInscriptionsAndEleves(2);

        Debug::dd($eleves);
    }
}
