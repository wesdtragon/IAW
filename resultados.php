<?php 
require("funciones1.php");
require("funciones2.php");
require("funciones3.php");
#Se cargan los candidatos y se calculan los votos de cada uno
$candidatos = cargarCandidatos("candidatos.txt");
$totales = calcularTotales($candidatos,"recuento.txt");
$sumaTotal = 0;
#Se suman todos los votos para saber si ya se ha votado
foreach ($totales as $total) {
    $sumaTotal += $total;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados</title>
</head>
<body>
    <h1>Resultados del Consejo Escolar</h1>
<!-- Caso 1: no hay candidatos -->
    <?php if (empty($candidatos)) { ?>

        <p>No hay candidatos registrados: no pueden realizarse las votaciones.</p>
<!-- Caso 2: hay candidatos pero nadie tiene votos -->
    <?php } elseif ($sumaTotal === 0) { ?>

        <p>No se ha realizado todavía la votación.</p>
<!-- Caso 3: hay votos, se muestran la tabla y la lista -->
    <?php } else { ?>
<!-- Tabla con los votos de cada candidato, en el orden de candidatos.txt -->
    <table border="1">
    <tr>
        <th>Candidato</th>
        <th>Votos</th>
    </tr>
    <?php foreach ($candidatos as $dni => $nombre) { ?>
        <tr>
            <td><?= e($nombre) ?></td>
            <td><?= e($totales[$dni]) ?></td>
        </tr>
    <?php } ?>
    </table>
<!-- Se buscan los dos candidatos más votados -->    
    <?php $dos = dosMasVotados($totales); ?>
<!-- Si no hay segundo con votos, se avisa de que solo uno ha obtenido votos -->
    <?php if ($dos[1] === "") { ?>
        <p>Solo un candidato ha obtenido votos:</p>
    <?php } else { ?>
        <p>Los dos candidatos más votados son:</p>
    <?php } ?>
<!-- Lista numerada: los nombres salen de los DNI que devuelve la función -->   
    <ol>
        <li><?= e($candidatos[$dos[0]]) ?></li>
        <li><?php if ($dos[1] !== "") { echo e($candidatos[$dos[1]]); } ?></li>
    </ol>
    <?php } ?>
</body>
</html>