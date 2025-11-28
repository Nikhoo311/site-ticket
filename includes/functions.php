<?php
    function getDateFrenchMonth($date) {
        $frenchMonth = [
            '01' => "Janvier",
            '02' => "Février",
            '03' => "Mars",
            '04' => "Avril",
            '05' => "Mai",
            '06' => "Juin",
            '07' => "Juillet",
            '08' => "Août",
            '09' => "Septembre",
            '10' => "Octobre",
            '11' => "Novembre",
            '12' => "Décembre"
        ];

        $splitedDate = explode('-', $date);
        $day = $splitedDate[2];
        $month = $splitedDate[1];
        $year = $splitedDate[0];
        return $day. " " . $frenchMonth[$month] . " " . $year;
    }

    function getDateFrenchFormat($date) {
        $date = date_create($date);
        return date_format($date, "d/m/Y");
    }
?>