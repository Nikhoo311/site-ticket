<?php
require_once 'Cdao.php';
require_once 'Cteacher.php';
require_once 'Cadministrator.php';

class Cuser {
    public $idUser;
    public $lastname;
    public $firstname;
    public $username;
    public $mail;
    public $password;
    public $salt;

    function __construct($idUser, $lastname, $firstname, $username, $mail, $password, $salt) {
        $this->idUser = $idUser;
        $this->lastname = $lastname;
        $this->firstname = $firstname;
        $this->username = $username;
        $this->mail = $mail;
        $this->password = $password;
        $this->salt = $salt;
    }
}
class Cusers{
    public $ocollUsers;

    function __construct(){
        $this->ocollUsers = array();
        $dao = new Cdao();
        $requete = 'SELECT * FROM user';
        $req = $dao->requete($requete);
        foreach($req as $oneUser){
            $ouser = new Cuser($oneUser['id_user'], $oneUser['lastname'], $oneUser['firstname'], $oneUser['username'], $oneUser['mail'], $oneUser['password'], $oneUser['salt']);
            $this->ocollUsers[] = $ouser;
        }
    }

    function connectionVerif($username, $pswd) {
        $oprof = new Cteachers();
        $oadmin = new Cadministrators();
        $objetConnexion = null;

        foreach ($oadmin->ocollAdministrators as $unAdmin) {
            $hashedPassword = hash('sha512', $pswd . $unAdmin->salt);
            if ($unAdmin->username == $username && $unAdmin->password == $hashedPassword){
                $objetConnexion = $unAdmin;
            }
        }
        if($objetConnexion == null) {
            foreach ($oprof->ocollTeachers as $unProf) {
                $hashedPassword = hash('sha512', $pswd . $unProf->salt);
                if ($unProf->username == $username && $unProf->password == $hashedPassword){
                    $objetConnexion = $unProf;
                }
            }
        }
        return $objetConnexion;
    }

    function verifLogin($username) {
        $isUsed = false;

        foreach ($this->ocollUsers as $aUser) {
            if($aUser->username == $username) {
                $isUsed = true;
            }
        }

        return $isUsed;
    }

}
?>