<?php
require_once 'Cdao.php';
require_once 'Cuser.php';

class Cadministrator extends Cuser {
    public $userType;
    function __construct($idUser, $lastname, $firstname, $username, $mail, $password, $salt) {
        parent::__construct($idUser, $lastname, $firstname, $username, $mail, $password, $salt);
        $this->userType = "administrator";
    }
}

class Cadministrators {
    public $ocollAdministrators;

    function __construct(){
        $this->ocollAdministrators = array();
        $dao = new Cdao();
        $requete = 'SELECT * FROM administrator a INNER JOIN user u ON a.id_administrator = u.id_user';
        $req = $dao->requete($requete);
        foreach($req as $oneAdmin){
            $oadmin = new Cadministrator($oneAdmin['id_user'], $oneAdmin['lastname'], $oneAdmin['firstname'], $oneAdmin['username'], $oneAdmin['mail'], $oneAdmin['password'], $oneAdmin['salt']);
            $this->ocollAdministrators[] = $oadmin;
        }
    }

    function updateMdp($adminId, $password) {
        $dao = new Cdao();
        $salt = random_bytes(16);
        $salt = bin2hex($salt);
        $passwordHashed = hash('sha512', $password.$salt);

        $requete = 'UPDATE user SET password = ?, salt = ? WHERE id_user = ?';
        $dao->update($requete, [$passwordHashed, $salt, $adminId]);
    }

    function updateLogin($adminId, $login) {
        $dao = new Cdao();
        $requete = 'UPDATE user SET username = ? WHERE id_user = ?';
        $dao->update($requete, [$login, $adminId]);
    }
}