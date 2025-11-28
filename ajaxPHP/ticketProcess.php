<?php
require_once '../class/Cticket.php';
// Process create ticket
if(isset($_POST['idUser']) && isset($_POST['reportingType']) && isset($_POST['classroom']) && isset($_POST['description']) && isset($_POST['sendReporting'])) {
    if(!empty($_POST['reportingType']) && !empty($_POST['classroom']) && !empty($_POST['description'])) {
        $idUser = htmlentities($_POST['idUser']);
        $reportingType = htmlentities($_POST['reportingType']);
        $classroom = htmlentities($_POST['classroom']);
        $description = htmlentities($_POST['description']);
        $oticket = new Ctickets();

        $oticket->createTicket($idUser, $reportingType, $classroom, $description);
        echo "OK";

    } else {
        echo "Champs incomplet";
    }
}

// Process update isPriority ticket
if(isset($_POST['idTicket']) && isset($_POST['isPriority'])) {
    $oticket = new Ctickets();
    $oticket->updatePriority($_POST['idTicket'], $_POST['isPriority']);
}

// Process update closingDate ticket
if(isset($_POST['idTicket']) && isset($_POST['closingDate']) && isset($_POST['isResolved'])) {
    $oticket = new Ctickets();
    if($_POST['closingDate'] == 0) {
        $_POST['closingDate'] = NULL;
    }
    $oticket->updateClosingDate($_POST['idTicket'], $_POST['closingDate'], $_POST['isResolved']);
}

if(isset($_POST['dataIdTicket']) && isset($_POST['dataValue'])) {
    $oticket = new Ctickets();
    $idTicket = htmlentities($_POST['dataIdTicket']);
    $dataRemark = htmlentities($_POST['dataValue']);
    $oticket->updateRemark($idTicket, $dataRemark);
}