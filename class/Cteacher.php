<?php

require_once 'Cdao.php';
require_once 'Cuser.php';

class Cteacher extends Cuser {
    public $userType;
    function __construct($idUser, $lastname, $firstname, $username, $mail, $password, $salt) {
        parent::__construct($idUser, $lastname, $firstname, $username, $mail, $password, $salt);
        $this->userType = "teacher";
    }
}

class Cteachers {
    public $ocollTeachers;

    function __construct(){
        $this->ocollTeachers = array();
        $dao = new Cdao();
        $requete = 'SELECT * FROM teacher t INNER JOIN user u ON t.id_teacher = u.id_user';
        $req = $dao->requete($requete);
        foreach($req as $oneTeacher){
            $oteacher = new Cteacher($oneTeacher['id_user'], $oneTeacher['lastname'], $oneTeacher['firstname'], $oneTeacher['username'], $oneTeacher['mail'], $oneTeacher['password'], $oneTeacher['salt']);
            $this->ocollTeachers[] = $oteacher;
        }
    }

    function signInTeacher($username, $lastname, $firstname, $mail, $password) {
        $salt = random_bytes(16);
        $salt = bin2hex($salt);
        $passwordHashed = hash('sha512', $password.$salt);

        $dao = new Cdao();
        $request = 'INSERT INTO `user`(lastname, firstname, username, mail, password, salt) VALUES (?, ?, ?, ?, ?, ?)';
        $dao->insertExecute($request, [$lastname, $firstname, $username, $mail, $passwordHashed, $salt]);

        $lastId = $this->getLastIdUser();
        $request = 'INSERT INTO `teacher`(id_teacher) VALUES (?)';
        $dao->insertExecute($request, [$lastId]);
    }

    function getLastIdUser() {
        $tab = [];
        $ouser = new Cusers();
        foreach($ouser->ocollUsers as $oneUser) {
            array_push($tab, $oneUser->idUser);
        }
        return max($tab);
    }

    function getObjectProfById($idUser) {
        foreach($this->ocollTeachers as $aTeacher) {
            if($aTeacher->idUser == $idUser) {
                return $aTeacher;
            }
        }
    }
}