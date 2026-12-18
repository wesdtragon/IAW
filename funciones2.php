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
    $a_candidatos=[];
    if (file_exists($fichero)) {
    $candidatos=fopen($fichero, "r");
        if ($candidatos) {
            while (($linea = fgets($candidatos)) !== false){
                $linea = trim($linea);
                if ($linea === "") {
                    continue;
                }
                $campos=explode(";", $linea);
                if (count($campos) < 2) {
                    continue;
                }
                $a_candidatos[strtoupper($campos[1])] = $campos[0];
            }
            fclose($candidatos);
        }
    }
    return $a_candidatos;
}

function tieneRecuento ($dni, $fichero){
    if (!file_exists($fichero)) {
        return false;
    }
    $recuento = fopen($fichero, "r");
    while (($linea = fgets($recuento)) !== false) {
        $linea = trim($linea);
        $campos = explode(";", $linea);
        if (strtoupper($campos[0]) === strtoupper($dni)) {
            fclose($recuento);
            return true;
        }
    }
    fclose($recuento);
    return false;
}

function guardarRecuento ($dni, $alumnos, $profesores, $padres, $fichero){
# si fopen falla, PHP además muestra un aviso en pantalla. para ocultarlo poner @
    $grecuento = @fopen($fichero, "a");
    if (!$grecuento) {
        return false;
    }
    $linea = strtoupper($dni).";alumnos:".(int)$alumnos.";profesores:".(int)$profesores.";padres:".(int)$padres."\n";
#fwrite sirve para escribir texto dentro de un fichero que ya abierto con fopen
    $ok=fwrite($grecuento, $linea);
    fclose($grecuento);
    if ($ok !== false) {
        return true;
    }else {
        return false;
    }
}



?>