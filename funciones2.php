<?php
function soloDigitos($texto){
    if ($texto === "") {
        return false;
    }
    for ($i=0; $i < strlen($texto) ; $i++) { 
        if (!is_numeric($texto[$i])) {
            return false;
        }
    }
    return true;
}

function cargarCandidatos($fichero){
    if (file_exists($fichero)) {
    $candidatos=fopen($fichero, "r");
        if ($candidatos) {
            while (($linea = fgets($candidatos)) !== false){
                trim($linea) = $linea;
                if ($linea === "") {
                    continue;
                }
                $campos=explode(";", $linea);
                $a_candidatos[$campos[1]];
            }
        }
        fclose($candidatos);
    }
    $a_candidatos=[];
    return $a_candidatos;
}


?>