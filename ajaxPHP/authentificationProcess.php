<?php
require_once '../class/Cuser.php';
if(isset($_POST['login']) && isset($_POST['lastname']) && isset($_POST['firstname']) && isset($_POST['mail']) && isset($_POST['password']) && isset($_POST['confirmPassword'])) {
    if(!empty($_POST['login']) && !empty($_POST['lastname']) && !empty($_POST['firstname']) && !empty($_POST['mail']) && !empty($_POST['password']) && !empty($_POST['confirmPassword'])) {
        $lastname = htmlentities($_POST['lastname']);
        $firstname = htmlentities($_POST['firstname']);
        $login = htmlentities($_POST['login']);
        $mail = htmlentities($_POST['mail']);

        $ouser = new Cusers();
        $loginIsUsed = $ouser->verifLogin($login);

        if(!$loginIsUsed) {
            if(filter_var($mail, FILTER_VALIDATE_EMAIL)) {
                $password = htmlentities($_POST['password']);
                $confirmPassword = htmlentities($_POST['confirmPassword']);
                if($password == $confirmPassword) {
                    require_once '../class/Cteacher.php';
                    $oteacher = new Cteachers();
                    $oteacher->signInTeacher($login, $lastname, $firstname, $mail, $password);
                    echo "OK";
                } else {
                    echo "Les deux mots de passe ne correspondent pas";
                }
            } else {
                echo "Email non valide";
            }
        } else {
            echo "Login déjà utilisé";
        }
    } else {
        echo "Champs incomplets";
    }
}

session_start();
if(isset($_POST['login']) && isset($_POST['passwordLogin'])) {
    if(!empty($_POST['login']) && !empty($_POST['passwordLogin'])) {
        $login = htmlentities($_POST['login']);
        $passwordLogin = htmlentities($_POST['passwordLogin']);
        require_once '../class/Cuser.php';
        $ouser = new Cusers();
        $objectUser = $ouser->connectionVerif($login, $passwordLogin);
        if($objectUser) {
            if($objectUser->userType == "administrator") {
                $_SESSION['administrator'] = serialize($objectUser);
                echo "OK";
            } else {
                $_SESSION['teacher'] = serialize($objectUser);
                echo "OK";
            }
        } else {
            echo "Login / Mot de passe incorect";
        }
        
    } else {
        echo "Champs incomplets";
    }
}