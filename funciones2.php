<?php
function soloDigitos($texto){
    if ($texto == "") {
        return false;
    }
    for ($i=0; $i < strlen($texto) ; $i++) { 
        if (!is_numeric($texto[$i])) {
            return false;
        }
    }
    return true;
}


?>