<?php
#Formulario de recuento. Muestra un desplegable con los candidatos de candidatos.txt y un campo de votos por sector
require "funciones1.php";
require "funciones2.php";
$candidatos = cargarCandidatos("candidatos.txt");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuento</title>
</head>
<body>
    <h1>Recuento de Votos</h1>
<?php #Si no hay candidatos, no se muestra el formulario ?>
    <?php if (empty($candidatos)) { ?>

        <p>Todavía no hay candidatos registrados.</p>

    <?php } else { ?>

        <form method="post" action="validar_recuento.php">

            <p>
                <label for="dni">Candidato</label>
                <select name="dni" id="dni">
                    <option value="">-- Elige un candidato --</option>
<?php #Una opción por candidato: el valor enviado es el DNI y el texto es nombre y DNI?>
                    <?php foreach ($candidatos as $dni => $nombre) { ?>
<?php #Todo texto que viene del fichero se escribe con e()?>
                        <option value="<?= e($dni) ?>"><?= e($nombre) ?> (<?= e($dni) ?>)</option>
                    <?php } ?>
                </select>
            </p>

            <p>
                <label for="alumnos">alumnos</label>
                <input type="number" name="alumnos" id="alumnos" value="0">
            </p>

            <p>
                <label for="profesores">profesores</label>
                <input type="number" name="profesores" id="profesores" value="0">
            </p>

            <p>
                <label for="padres">padres</label>
                <input type="number" name="padres" id="padres" value="0">
            </p>

            <p>
                <button type="submit">Enviar recuento</button>
            </p>

        </form>

    <?php } ?>
</body>
</html>