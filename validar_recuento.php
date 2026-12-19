<?php
require "funciones1.php";
require "funciones2.php";

if (empty($_POST)) {
    include "recuento.php";
}else {
    $sectores = ["alumnos","profesores","padres"];
    $candidatos = cargarCandidatos("candidatos.txt");
    $dni = limpiar($_POST["dni"]);
    $votos = [];
    foreach ($sectores as $sector) {
        $votos[$sector] = limpiar($_POST[$sector]);
    }
}





?>