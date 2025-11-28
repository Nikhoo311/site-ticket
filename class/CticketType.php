<?php
require_once 'Cdao.php';
class CticketType {
    public $idType;
    public $libelle;
    
    function __construct($idType, $libelleTicket) {
        $this->idType = $idType;
        $this->libelle = $libelleTicket;
    }
}

class CticketTypes {
    public $ocollTicketTypes;

    function __construct(){
        $this->ocollTicketTypes = array();
        $dao = new Cdao();
        $requete = 'SELECT * FROM reporting_type';
        $req = $dao->requete($requete);
        foreach($req as $onetypeTicket){
            $otypeticket = new CticketType($onetypeTicket['id_type'], $onetypeTicket['label_type']);
            $this->ocollTicketTypes[] = $otypeticket;
        }
    }

    function getObjectTicketTypeById($idTicketType) {
        foreach($this->ocollTicketTypes as $aTicketType) {
            if($aTicketType->idType == $idTicketType) {
                return $aTicketType;
            }
        }
    }
}
?>