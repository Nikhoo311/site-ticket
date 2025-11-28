<?php
session_start();


require_once 'class/Cuser.php';
require_once 'class/Cadministrator.php';

$oadministrator = unserialize($_SESSION['administrator']);


if(isset($_POST["updateLoginAdmin"]) && isset($_POST["updatePasswordAdmin"])) {
    $objAdministrator = new Cadministrators();
    $newLogin = htmlentities($_POST["updateLoginAdmin"]);
    $newPassword = htmlentities($_POST["updatePasswordAdmin"]);
    if($newLogin) {
        $objAdministrator->updateLogin($oadministrator->idUser, $newLogin);
        $success = "Informations modifiées";
    }
    if($newPassword) {
        $objAdministrator->updateMdp($oadministrator->idUser, $newPassword);
        $success = "Informations modifiées";
    }
    if(!$newLogin && !$newPassword) {
        $error = "Un champ minimum requis";
    }
}
    


if(isset($_SESSION['administrator'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/paneladmin.css">
    <title>Panel Administrateur</title>
</head>
<body>
    <?php require_once 'includes/navbar.php' ?>

    <div class="main-container">
        <div class="update-info-admin">
            <h2>Modification des informations administrateur</h2>
            <form action="" method="post">
                <label class="label-update" for="update-login">Login
                    <input class="input-update" id="update-login" name="updateLoginAdmin" type="text" placeholder="<?= $oadministrator->username ?>">
                </label>
                <label class="label-update" for="update-password">Mot de passe
                    <input class="input-update" id="update-password" name="updatePasswordAdmin" type="password" placeholder="***********">
                </label>
                <input class="btn-submit-update" type="submit" value="Modifier">
            </form>
            <?php
                if(isset($success)) { ?>
                    <div class="success"><?= $success ?></div>
                <?php
                }
                if(isset($error)) { ?>
                    <div class="error"><?= $error ?></div>
                <?php
                } ?>
        </div>
    </div>


    

</body>
</html>
<?php
} else {
    header("Location: index.php");
}
