<?php
/*Calcula los votos totales de cada candidato
Recibe los candidatos y el fichero de recuentos
Devuelve un array: clave = DNI, valor = total de votos*/
function calcularTotales($candidatos,$fichero){
$totales = [];

#Todos empiezan con 0 votos
foreach ($candidatos as $dni => $nombre) {
    $totales [$dni] = 0;
}

#Solo se lee si el fichero existe
if (file_exists($fichero)) {
    $fo = fopen($fichero, "r");
    if ($fo !== false){

        #Se lee línea a línea
        while (($linea = fgets($fo)) !== false) {
            $linea = trim($linea);

            #Se saltan las líneas vacías
            if ($linea === "") {
                continue;
            }

            #Se separa el DNI de los votos
            $campos = explode(";", $linea);

            #Si el DNI no es de un candidato, se ignora
            if (array_key_exists($campos[0],$totales)) {
                
            #Se suman los votos de los tres sectores
                for ($i = 1; $i <= 3; $i++) {
                    $partes = explode(":", $campos[$i]);
                    $totales[$campos[0]] += (int)$partes[1];
                }
            }
        }
        fclose($fo);
    }
}
return $totales;
}
?>