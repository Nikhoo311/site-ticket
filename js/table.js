document.addEventListener("DOMContentLoaded", function() {

    let table = document.querySelector(".tab-ticket-container");

    labels = Array.from(table.querySelectorAll('th')).map(function(th) {
        return th.innerText;
    })

    table.querySelectorAll("td").forEach((td, i) => {
        td.setAttribute("data-label", labels[i % labels.length]);
    })

})