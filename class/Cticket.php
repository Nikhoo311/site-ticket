<?php
require_once 'Cdao.php';
require_once 'Cuser.php';
require_once 'Cteacher.php';
require_once 'CticketType.php';
class Cticket {
    public $idTicket;
    public $oteacher;
    public $oticketType;
    public $classroom;
    public $description;
    public $reportingDate;
    public $closingDate;
    public $remark;
    public $isPriority;
    public $isResolved;
    
    function __construct($idTicket, $oteacher, $oticketType, $classroom, $description, $reportingDate, $closingDate, $remark, $isPriority, $isResolved) {
        $this->idTicket = $idTicket;
        $this->oteacher = $oteacher;
        $this->oticketType = $oticketType;
        $this->classroom = $classroom;
        $this->description = $description;
        $this->reportingDate = $reportingDate;
        $this->closingDate = $closingDate;
        $this->remark = $remark;
        $this->isPriority = $isPriority;
        $this->isResolved = $isResolved;
    }
}

class Ctickets {
    public $ocollTickets;

    function __construct(){
        $this->ocollTickets = array();
        $dao = new Cdao();
        $oteacher = new Cteachers();
        $oticketType = new CticketTypes();
        $requete = 'SELECT * FROM ticket';
        $req = $dao->requete($requete);
        foreach($req as $oneTicket) {
            $objectTeacher = $oteacher->getObjectProfById($oneTicket['id_user']);
            $objectTicketType = $oticketType->getObjectTicketTypeById($oneTicket['id_type']);
            $oticket = new Cticket($oneTicket['id_ticket'], $objectTeacher, $objectTicketType, $oneTicket['classroom'], $oneTicket['description'], $oneTicket['reporting_date'], $oneTicket['closing_date'], $oneTicket['remark'], $oneTicket['priority'], $oneTicket['resolved']);
            $this->ocollTickets[] = $oticket;
        }
    }


    function createTicket($idUser, $idType, $classroom, $description) {
        $odao = new Cdao();
        $query = 'INSERT INTO ticket (id_user, id_type, classroom, description, reporting_date) VALUES (?, ?, ?, ?, NOW())';
        $odao->insertExecute($query, [$idUser, $idType, $classroom, $description]);
    }

    function updateClosingDate($idTicket, $closingDate, $isResolved) {
        $odao = new Cdao();
        $query = 'UPDATE ticket SET closing_date = ?, resolved = ? WHERE id_ticket = ?';
        $odao->update($query, [$closingDate, $isResolved ,$idTicket]);
    }

    function updateRemark($idTicket, $remark) {
        $odao = new Cdao();
        $query = 'UPDATE ticket SET remark = ? WHERE id_ticket = ?';
        $odao->update($query, [$remark, $idTicket]);
    }

    function updatePriority($idTicket, $priorityState) {
        $odao = new Cdao();
        $query = 'UPDATE ticket SET priority = ? WHERE id_ticket = ?';
        $odao->update($query, [$priorityState, $idTicket]);
    }

    function updateResolved($idTicket, $resolvedState) {
        $odao = new Cdao();
        $query = 'UPDATE ticket SET resolved = ? WHERE id_ticket = ?';
        $odao->update($query, [$resolvedState, $idTicket]);
    }

    function getTabTicket($isResolved) {
        $ticketTabs = [];
        foreach($this->ocollTickets as $aTicket) {
            if($aTicket->isResolved == $isResolved) {
                array_push($ticketTabs, $aTicket);
            }
        }
        return array_reverse($ticketTabs);
    }

    function sortTabByType($idType, $isResolved) {
        $ticketTabs = [];
        foreach($this->ocollTickets as $aTicket) {
            if($aTicket->oticketType->idType == $idType && $aTicket->isResolved == $isResolved) {
                array_push($ticketTabs, $aTicket);
            }
        }
        return array_reverse($ticketTabs);
    }

    function searchInTab(string $textSearch, $isResolved) {
        $ticketTabs = [];
        foreach($this->ocollTickets as $aTicket) {
            if((stristr($aTicket->idTicket, $textSearch) && $aTicket->isResolved == $isResolved)  || 
                (stristr($aTicket->oteacher->lastname, $textSearch) && $aTicket->isResolved == $isResolved) ||
                (stristr($aTicket->oteacher->firstname, $textSearch) && $aTicket->isResolved == $isResolved) ||
                (stristr($aTicket->oteacher->mail, $textSearch) && $aTicket->isResolved == $isResolved) ||
                (stristr($aTicket->oticketType->libelle, $textSearch) && $aTicket->isResolved == $isResolved) || 
                (stristr($aTicket->classroom, $textSearch) && $aTicket->isResolved == $isResolved) || 
                (stristr($aTicket->description, $textSearch) && $aTicket->isResolved == $isResolved) || 
                (stristr($aTicket->reportingDate, $textSearch) && $aTicket->isResolved == $isResolved) ||
                (stristr($aTicket->closingDate, $textSearch) && $aTicket->isResolved == $isResolved) ||
                (stristr($aTicket->remark, $textSearch)) && $aTicket->isResolved == $isResolved) {
                array_push($ticketTabs, $aTicket);
            }
        }
        return array_reverse($ticketTabs);
    }
}
?>