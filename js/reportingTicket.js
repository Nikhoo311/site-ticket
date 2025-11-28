let btnOpenReporting = document.getElementById('btn-open-reporting');
let popUpAddTicketBackground = document.querySelector('.pop-up-add-ticket-background');
let closeTicket = document.querySelector('.close-ticket');
let inputCreateTicket = document.querySelectorAll('.input-create-ticket');

if(btnOpenReporting) {
    btnOpenReporting.addEventListener('click', () => {
        popUpAddTicketBackground.style.display = "block";
        let btnSendReporting = document.getElementById('btn-reporting');
    
        btnSendReporting.addEventListener('click', () => {
            $.ajax({
                url: "ajaxPHP/ticketProcess.php",
                data: { idUser:         $('#input-idUser').val(),
                        reportingType : $('#select-ticket-type').val(),
                        classroom:      $('#input-classroom').val(),
                        description:    $('#input-description').val(),
                        sendReporting:  true },
                type: "POST",
                success: function(data) {
                    if(data != "OK") {
                        $('.errorMsg').show();
                        $('.errorMsg').html(data);
                        setTimeout(() => {
                            $('.errorMsg').hide();
                        }, 4000);
                    } else {
                        $('.successMsg').show();
                        $('.successMsg').html("Signalement envoyé");
                        inputCreateTicket[0].value = "Type de problème";
                        for (let i = 1; i < inputCreateTicket.length; i++) {
                            inputCreateTicket[i].value = '';
                        }
                        setTimeout(() => {
                            $('.successMsg').hide();
                        }, 4000);
                    }
                }
            })
        })
    })
}

closeTicket.addEventListener('click', () => {
    popUpAddTicketBackground.style.display = "none";

    inputCreateTicket[0].value = "Type de problème";
    for (let i = 1; i < inputCreateTicket.length; i++) {
        inputCreateTicket[i].value = '';
    }
})

/*Administrator Checkbox/Input*/
let checkedIsPriority = document.querySelectorAll('.checked-isPriority');
let checkedClosingDate = document.querySelectorAll('.checked-closingDate');


for (let i = 0; i < checkedIsPriority.length; i++) {
    checkedIsPriority[i].addEventListener('click', () => {
        let isPriority = 0;
        let idTicket = checkedIsPriority[i].dataset.idTicket;
        if(checkedIsPriority[i].checked) {
            isPriority = 1;
        }
        $.ajax({
            url: "ajaxPHP/ticketProcess.php",
            data: { idTicket: idTicket,
                    isPriority: isPriority },
            type: "POST",
            success: function(data) {

            }
        })
    })
}

for (let i = 0; i < checkedClosingDate.length; i++) {
    checkedClosingDate[i].addEventListener('click', () => {
        let formattedDate = 0;
        let isResolved = 0;
        let idTicket = checkedClosingDate[i].dataset.idTicket;
        if(checkedClosingDate[i].checked) {
            let currentDate = new Date();
            formattedDate = currentDate.toISOString().split('T')[0];
            isResolved = 1;
        }
        $.ajax({
            url: "ajaxPHP/ticketProcess.php",
            data: { idTicket: idTicket,
                    closingDate: formattedDate,
                    isResolved: isResolved },
            type: "POST",
            success: function(data) {

            }
        })
    })
}

let remarkTicket = document.querySelectorAll(".remark-ticket");

for (let i = 0; i < remarkTicket.length; i++) {
    remarkTicket[i].addEventListener('change', () => {
        if(remarkTicket[i].value != "") {
            let dataIdTicket = remarkTicket[i].dataset.idTicket;

            $.ajax({
                url: "ajaxPHP/ticketProcess.php",
                data: { dataIdTicket: dataIdTicket,
                        dataValue: remarkTicket[i].value },
                type: "POST",
                success: function() {

                }
            })
        }
    })
}