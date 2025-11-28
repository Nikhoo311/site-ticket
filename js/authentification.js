let popUpLoginBackground = document.querySelector('.pop-up-login-background');
let popUpSigninBackground = document.querySelector('.pop-up-signin-background');
let btnLogin = document.querySelector('.btn-login');

if(btnLogin) {
    btnLogin.addEventListener('click', () => {
        popUpLoginBackground.style.display = "block";
        let closeLogin = document.querySelector('.close-login');
        let btnPopUpSignin = document.querySelector('.btn-pop-up-signin');
        let btnPopUplogin = document.querySelector('.btn-pop-up-login');
    
        btnPopUplogin.addEventListener('click', () => {
            //REQUETE AJAX CONNEXION
            $.ajax({
                url: "ajaxPHP/authentificationProcess.php",
                data: { login:         $('#login-login').val(),
                        passwordLogin: $('#password-login').val(),
                    },
                type: "POST",
                success: function(data) {
                    if(data != "OK") {
                        $('.errorMsg').show();
                        $('.errorMsg').html(data);
                    } else {
                        location.reload();
                    }
                }
            })
        })
    
        closeLogin.addEventListener('click', () => {
            popUpLoginBackground.style.display = "none";
        })
        btnPopUpSignin.addEventListener('click', () => {
            popUpLoginBackground.style.display = "none";
            popUpSigninBackground.style.display = "block";
            let closeSignin = document.querySelector('.close-signin');
            let btnPopUpLogin2 = document.querySelector('.btn-pop-up-login2');
            let btnPopUpSignin2 = document.querySelector('.btn-pop-up-signin2');
    
            btnPopUpSignin2.addEventListener('click', () => {
                //REQUETE AJAX Inscription
                $.ajax({
                    url: "ajaxPHP/authentificationProcess.php",
                    data: { login:           $('#login-signin').val(),
                            lastname:        $('#lastname-signin').val(),
                            firstname:       $('#firstname-signin').val(),
                            mail:            $('#mail-signin').val(),
                            password:        $('#password-signin').val(),
                            confirmPassword: $('#confirm-password-signin').val() 
                        },
                    type: "POST",
                    success: function(data) {
                        if(data == "OK") {
                            $('.successMsg').show();
                            $('.successMsg').html("Inscription réussi");
                            $('.pop-up-signin-container input').val('');
                        } else {
                            $('.errorMsg').show();
                            $('.errorMsg').html(data);
                        }
                    }
                })
            })
    
            closeSignin.addEventListener('click', () => {
                popUpSigninBackground.style.display = "none";
            })
            btnPopUpLogin2.addEventListener('click', () => {
                popUpSigninBackground.style.display = "none";
                popUpLoginBackground.style.display = "block";
            })
        })
    })
}