<?php
session_start();
require_once 'class/CticketType.php';
require_once 'class/Cuser.php';
require_once 'class/Cadministrator.php';
require_once 'class/Cteacher.php';
require_once 'class/Cticket.php';
require_once 'includes/functions.php';

if(isset($_SESSION['administrator'])) {
    $oadministrator = unserialize($_SESSION['administrator']);
} else if(isset($_SESSION['teacher'])) {
    $oteacher = unserialize($_SESSION['teacher']);
}

$oticketTypes = new CticketTypes();
$oticket = new Ctickets();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-maintenance</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php require_once 'includes/navbar.php'; ?>

    <!-- PopUp Login -->
    <div class="pop-up-login-background">
        <div class="pop-up-login-container">
            <div class="pop-up-title-login">
                <h3>Connexion</h3>
                <i class="fa-solid fa-xmark close-login"></i>
            </div>
            <label for="login-login" class="label-login">
                <input id="login-login" type="text" placeholder="Login" required>
            </label>
            <label for="password-login" class="label-login">
                <input id="password-login" type="password" placeholder="Mot de passe" required>
            </label>
            <p class="errorMsg"></p>
            <button class="btn-pop-up-login">Se connecter</button>
            <button class="btn-pop-up-signin">S'inscire</button>
        </div>
    </div>

    <!-- PopUp SignIn -->
    <div class="pop-up-signin-background">
        <div class="pop-up-signin-container">
            <div class="pop-up-title-signin">
                <h3>Inscription</h3>
                <i class="fa-solid fa-xmark close-signin"></i>
            </div>
            <label for="lastname-signin" class="label-signin">
                <input id="lastname-signin" type="text" placeholder="Nom" required>
            </label>
            <label for="firstname-signin" class="label-signin">
                <input id="firstname-signin" type="text" placeholder="Prénom" required>
            </label>
            </label>
            <label for="login-signin" class="label-signin">
                <input id="login-signin" type="text" placeholder="Login" required>
            </label>
            <label for="mail-signin" class="label-signin">
                <input id="mail-signin" type="mail" placeholder="Mail" required>
            </label>
            <label for="password-signin" class="label-signin">
                <input id="password-signin" type="password" placeholder="Mot de passe" required>
            </label>
            <label for="confirm-password-signin" class="label-signin">
                <input id="confirm-password-signin" type="password" placeholder="Confirmation mot de passe" required>
            </label>
            <p class="successMsg"></p>
            <p class="errorMsg"></p>
            <button class="btn-pop-up-signin2">S'inscire</button>
            <button class="btn-pop-up-login2">Se connecter</button>
        </div>
    </div>

    <!-- PopUp Create ticket -->
    <div class="pop-up-add-ticket-background">
        <div class="pop-up-add-ticket-container">
            <div class="pop-up-title-add-ticket">
                <h3>Signalement d'une anomalie</h3>
                <i class="fa-solid fa-xmark close-ticket"></i>
            </div>
            <select id="select-ticket-type" class="input-create-ticket" required>
                <option selected disabled hidden>Type de problème</option>
                <?php
                foreach($oticketTypes->ocollTicketTypes as $aTicketType) {
                    echo '<option value="'.$aTicketType->idType.'">'.$aTicketType->libelle.'</option>';
                }
                ?>
            </select>
            <input id="input-classroom" class="input-create-ticket" type="text" placeholder="Salle">
            <textarea id="input-description" class="input-create-ticket" placeholder="Description détaillée du problème" resize="none"></textarea>
            <input id="input-idUser" type="text" value="<?= $oteacher->idUser ?>" hidden>
            <p class="successMsg"></p>
            <p class="errorMsg"></p>
            <button id="btn-reporting">Signaler</button>
        </div>
    </div>

    

    <div class="main-container">
        <div class="filter-container">

            <form action="" method="POST">
                <select name="isResolved">
                    <option selected hidden disabled>Choisir une liste</option>
                    <?php
                    $_SESSION['isResolved'] = 0;
                    if(isset($_POST['isResolved'])) {
                        $_SESSION['isResolved'] = $_POST['isResolved'];
                    }
                    if(isset($_SESSION['isResolved'])) { ?>
                    <option value="0" <?= $_SESSION['isResolved'] == 0 ? 'selected' : ''; ?> >Liste des signalements</option>
                    <option value="1" <?= $_SESSION['isResolved'] == 1 ? 'selected' : ''; ?>>Liste des signalements résolus</option>
                    <?php
                    } ?>
                </select>
                <select name="filter-ticket-type">
                    <option selected hidden disabled>Choisir un filtre</option>
                    <?php
                    foreach($oticketTypes->ocollTicketTypes as $aTicketType) {
                        echo '<option value="'.$aTicketType->idType.'">'.$aTicketType->libelle.'</option>';
                    }
                    ?>
                </select>
                <input class="btn-submit" type="submit" value="Valider">
            </form>

            <form action="" method="POST">
                <label class="label-input-search" for="submit-search">
                    <input name="text-input-search" class="input-search" type="text" placeholder="Rechercher dans le tableau">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input id="submit-search" type="submit" hidden>
                </label>
            </form>
        </div>
        <div class="tab-ticket-container">
            <?php
            $titleTab = "Liste des signalements";
            $ticketTabs = $oticket->getTabTicket($_SESSION['isResolved']);
            if(isset($_POST['isResolved'])) {
                $ticketTabs = $oticket->getTabTicket($_POST['isResolved']);
                if($_POST['isResolved'] == 1) {
                    $titleTab = "Liste des signalements résolus";
                }
            }
            if(isset($_POST['filter-ticket-type']) && isset($_POST['isResolved'])) {
                $ticketTabs = $oticket->sortTabByType($_POST['filter-ticket-type'], $_POST['isResolved']);
            }
            if(isset($_POST['text-input-search'])) {
                $textSearch = htmlspecialchars($_POST['text-input-search']);
                $ticketTabs = $oticket->searchInTab($textSearch, $_SESSION['isResolved']);
            }
            ?>

            <h3 class="title-tab"><?= $titleTab ?> 
                <?php
                if(isset($_SESSION['teacher'])) { ?>
                    <button id="btn-open-reporting">Signaler une anomalie</button>
                <?php
                } ?>
            </h3>
            <table>
                <thead>
                    <th>No</th>
                    <th>Nom (mail)</th>
                    <th>Type</th>
                    <th>Salle</th>
                    <th>Description</th>
                    <th>Date du signalement</th>
                    <th>Priorité</th>
                    <?php 
                    if(isset($_SESSION['administrator'])) { ?>
                        <th>Cloture</th>
                    <?php
                    } else { ?>
                        <th>Date de cloture</th>
                    <?php
                    } ?>
                    
                    <th>Remarque</th>
                </thead>
                <tbody>
                    <?php
                    if($ticketTabs) {
                        foreach($ticketTabs as $aTicket) { ?>
                        <tr>
                            <td><?= $aTicket->idTicket ?></td>
                            <td><?= $aTicket->oteacher->lastname." ".$aTicket->oteacher->firstname ?> <br> <?= $aTicket->oteacher->mail ?></td>
                            <td class="td-center"><?= $aTicket->oticketType->libelle ?></td>
                            <td class="td-center"><?= $aTicket->classroom ?></td>
                            <td><?= nl2br($aTicket->description) ?></td>
                            <td class="td-center"><?= getDateFrenchFormat($aTicket->reportingDate) ?></td>
                            <?php
                            if(isset($_SESSION['administrator'])) { ?>
                                <td class="td-center"><input class="checked-isPriority" data-id-ticket="<?= $aTicket->idTicket ?>" <?= $aTicket->isPriority ? 'checked': ''; ?> type="checkbox"></td>
                                <td class="td-center"><input class="checked-closingDate" data-id-ticket="<?= $aTicket->idTicket ?>" <?= $aTicket->closingDate ? 'checked' : ''; ?> type="checkbox"></td>
                                <td><textarea class="remark-ticket" data-id-ticket="<?= $aTicket->idTicket ?>" placeholder="Saisir une remarque"><?= $aTicket->remark ? $aTicket->remark : ''; ?></textarea></td>
                            <?php
                            } else { ?>
                                <td class="td-center"><?= $aTicket->isPriority ? 'Oui' : 'Non' ; ?></td>
                                <td class="td-center"><?= $aTicket->closingDate ? $aTicket->closingDate : 'X';?></td>
                                <td class="<?= $aTicket->remark ? '' : 'td-center' ?>"><?= $aTicket->remark ? nl2br($aTicket->remark) : 'X'; ?></td>
                            <?php
                            } ?>
                        </tr>
                    <?php
                        }
                    } else {
                        $emptyTab = "Aucun signalement";
                    } ?>
                </tbody>
            </table>
        </div>
        <?php
        if(isset($emptyTab)) { ?>
            <div class="empty-tab-container"><?= $emptyTab ?></div>
        <?php
        } ?>
    </div>
    <script
    src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
    crossorigin="anonymous"></script>
    <script src="js/authentification.js"></script>
    <script src="js/reportingTicket.js"></script>
    <script src="js/table.js"></script>
</body>
</html>