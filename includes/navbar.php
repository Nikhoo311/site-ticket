<header>
    <div class="navbar-logo-container">
        <a class="navbar-links" href="index.php"><img src="images/logo-carriat.png" alt="Logo carriat"></a>
    </div>
    <div class="navbar-title-container">
        <h3><a class="navbar-links" href="index.php">e-maintenance</a></h3>
    </div>
    <div class="navbar-login-container">
        <?php
        if(isset($_SESSION['administrator'])) { ?>
            <p class="welcome-text">Connecté en tant qu'administrateur </p>
            <div class="navbar-items-container">
                <a class="btn-panel" href="panelAdmin.php">Admin</a>
            </div>
            <?php
        } else if(isset($_SESSION['teacher'])) { ?>
            <p class="welcome-text">Bonjour, <?= $oteacher->lastname." ".$oteacher->firstname ?></p>
            <?php
        }
        if(isset($_SESSION['administrator']) || isset($_SESSION['teacher'])) { ?>
            <a href="ajaxPHP/logoutProcess.php" class="btn-logout">Déconnexion</a>
            <?php
        } else { ?>
            <button class="btn-login">Connexion</button>
            <?php
        } ?>
    </div>
</header>