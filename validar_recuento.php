<?php
#Valida y guarda el recuento enviado desde recuento.php
require "funciones1.php";
require "funciones2.php";
#Si se entra sin enviar el formulario, se muestra el formulario
if (empty($_POST)) {
    include "recuento.php";
} else {
#Sectores en el orden en que se guardan en el fichero
    $sectores = ["alumnos","profesores","padres"];
    $candidatos = cargarCandidatos("candidatos.txt");
    $dni = limpiar($_POST["dni"]);
    $votos = [];
#Recoge los votos de cada sector, que se llaman igual que su campo
    foreach ($sectores as $sector) {
        $votos[$sector] = limpiar($_POST[$sector]);
    }
#Las 3 reglas del DNI, en orden. Si una falla, no se comprueban las siguientes
    $errores = [];
    if ($dni === "") {
        $errores[] = "Debes elegir un candidato.";
    } elseif (!array_key_exists(strtoupper($dni), $candidatos)) {
        $errores[] = "El DNI/NIE <<".$dni.">> no corresponde a ningún candidato registrado.";
    } elseif (tieneRecuento($dni, "recuento.txt")) {
        $errores[] = "El DNI/NIE <<".$dni.">> ya tiene un recuento registrado.";
    }
#Voto vacío = 0. Si no, debe ser un entero válido
    foreach ($sectores as $sector) {
        if ($votos[$sector] === "") {
            $votos[$sector] = 0;
        } elseif (!soloDigitos($votos[$sector])) {
            $errores[] = "Los votos de ".$sector." <<".$votos[$sector].">> no son un número entero válido.";
        }
    }
#Solo se guarda si no hay ningún error de validación
    $guardado = false;
    if (empty($errores)) {
        $guardado = guardarRecuento($dni, $votos["alumnos"], $votos["profesores"], $votos["padres"], "recuento.txt");
    }
/*
\BLOQUES HTML/
Caso 1: errores de validación 
Caso 2: error al guardar 
Caso 3: recuento válido y guardado
*/
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del recuento</title>
</head>
<body>

<?php if (!empty($errores)) { ?>

    <h1>Recuento NO válido</h1>
    <?php foreach ($errores as $error) { ?>
        <p><?= e($error) ?></p>
    <?php } ?>

<?php } elseif (!$guardado) { ?>

    <h1>Recuento NO guardado</h1>
    <p>No se ha podido guardar el recuento. Inténtalo más tarde.</p>

<?php } else { ?>

    <h1>Recuento válido</h1>
    <p><?= e($candidatos[strtoupper($dni)]) ?> (<?= e(strtoupper($dni)) ?>)</p>
    <?php foreach ($sectores as $sector) { ?>
        <p><?= e(ucfirst($sector)) ?>: <?= e((int)$votos[$sector]) ?></p>
    <?php } ?>
    <p>Recuento guardado</p>
    <p><a href="recuento.php">Volver al formulario</a></p>

<?php } ?>

</body>
</html>
<?php } ?>