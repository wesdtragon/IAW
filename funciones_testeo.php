<?php
/* ====================================================================
 * funciones1.php
 *
 * [ENUNCIADO · 2 · Material de partida · fila funciones1.php]
 *   "Las funciones limpiar() y e() ya hechas. No modifiques esas
 *    funciones. Añade tus funciones debajo."
 *
 * [MANUAL · 7 · Funciones que devuelven true o false]
 *   "la función tiene un único return, al final: la variable empieza
 *    en false, solo pasa a true si todo sale bien... Escribiremos todas
 *    nuestras funciones así."
 *   -> TODAS las funciones propias de este fichero tienen un solo return.
 * ==================================================================== */


/* ====================================================================
 * FUNCIONES DADAS (no se modifican)
 * ==================================================================== */
function limpiar($campo) {
    $valor = '';
    if (isset($_POST[$campo]) && is_string($_POST[$campo])) {
        $valor = trim($_POST[$campo]);
    }
    return $valor;
}

function e($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}


/* ====================================================================
 * FUNCIONES PROPIAS
 * [ENUNCIADO · 6 · Funciones que debes programar]
 * ==================================================================== */

/**
 * validarDNI($dni)
 *
 * [ENUNCIADO · 6 · fila validarDNI]
 *   Recibe: un DNI o NIE ya sin espacios (limpiar() se aplica antes).
 *   Devuelve: true si es correcto y false si no.
 *
 * [ENUNCIADO · 4 · Cómo saber si un DNI o un NIE es correcto]
 *   Cada paso del apartado 4 está marcado abajo con su número.
 *
 * - global $cadenaLetraDNI: [ENUNCIADO · 2 · fila validar.php] obliga a
 *   usar esa variable, que está en validar.php. Una función no ve las
 *   variables de fuera y la firma solo admite $dni, así que se pide con
 *   global.
 * - Un único return al final con la variable $correcto
 *   ([MANUAL · 7]). Cada paso solo se hace si el anterior ha ido bien
 *   (ifs anidados).
 */
function validarDNI($dni) {
    global $cadenaLetraDNI;
    $correcto = false;

    // [ENUNCIADO · 4 · paso 1] "Pasa el texto a mayúsculas."
    //   -> así se admiten mayúsculas y minúsculas (ENUNCIADO · 3 · Campo dni)
    $dni = strtoupper($dni);

    // [ENUNCIADO · 4 · paso 2] "Comprueba que tiene 9 caracteres."
    if (strlen($dni) == 9) {

        // [ENUNCIADO · 4 · paso 3] "Si el primer carácter es X, Y o Z,
        //   cámbialo por 0, 1 o 2"
        //   substr($dni, 1, 7) son los 7 dígitos que siguen a la letra.
        $primera = $dni[0];
        if ($primera == 'X') {
            $numero = '0' . substr($dni, 1, 7);
        } elseif ($primera == 'Y') {
            $numero = '1' . substr($dni, 1, 7);
        } elseif ($primera == 'Z') {
            $numero = '2' . substr($dni, 1, 7);
        } else {
            $numero = substr($dni, 0, 8);
        }

        // [ENUNCIADO · 4 · paso 4] "Comprueba que los 8 primeros
        //   caracteres son todos dígitos."
        //   ctype_digit NO es una expresión regular (permitida).
        if (ctype_digit($numero)) {

            // [ENUNCIADO · 4 · paso 5] "Convierte esos 8 dígitos en un
            //   número y calcula el resto de dividirlo entre 23."
            $resto = (int) $numero % 23;

            // [ENUNCIADO · 4 · paso 6] "Busca ese resto como posición en
            //   la cadena $cadenaLetraDNI (la primera posición es la 0)"
            $letra = $cadenaLetraDNI[$resto];

            // [ENUNCIADO · 4 · paso 7] "El último carácter del texto debe
            //   ser la letra encontrada."
            if ($dni[8] == $letra) {
                $correcto = true;
            }
        }
    }
    return $correcto;
}

/**
 * sinDigitos($texto)
 *
 * [ENUNCIADO · 6 · fila sinDigitos]
 *   "true si el texto no tiene ningún dígito y false si tiene alguno.
 *    Debe recorrer el texto carácter a carácter"
 * [ENUNCIADO · 3 · Campo nombre · regla 3] "No contiene ningún dígito"
 *
 * - while con bandera $ok (como la Receta B del MANUAL · 8): en cuanto
 *   aparece un dígito, $ok pasa a false y el bucle se para.
 * - $texto[$i] es el carácter de la posición $i.
 * - Un único return al final ([MANUAL · 7]).
 */
function sinDigitos($texto) {
    $ok = true;
    $i = 0;
    while ($ok && $i < strlen($texto)) {
        if (ctype_digit($texto[$i])) {
            $ok = false;
        }
        $i++;
    }
    return $ok;
}

/**
 * sinPuntoYComa($texto)
 *
 * [ENUNCIADO · 6 · fila sinPuntoYComa]
 *   "true si el texto no contiene el carácter ; y false si lo contiene.
 *    Debe recorrer el texto carácter a carácter"
 * [ENUNCIADO · 3 · Campo nombre · regla 4] -> el ; es el delimitador
 *   del fichero; si se colase, la línea tendría un campo de más.
 *
 * Misma estructura que sinDigitos: bandera + while + un solo return.
 */
function sinPuntoYComa($texto) {
    $ok = true;
    $i = 0;
    while ($ok && $i < strlen($texto)) {
        if ($texto[$i] == ';') {
            $ok = false;
        }
        $i++;
    }
    return $ok;
}

/**
 * dniRepetido($dni, $fichero)
 *
 * [ENUNCIADO · 6 · fila dniRepetido]
 *   "true si ese DNI/NIE ya aparece en alguna línea del fichero y false
 *    si no (o si el fichero no existe). Debe leer el fichero línea a
 *    línea"
 * [ENUNCIADO · 3 · Regla de candidatura repetida]
 *   "sin distinguir mayúsculas de minúsculas" y "Si candidatos.txt
 *    todavía no existe... la regla se cumple"
 * [MANUAL · 12] "dniRepetido -> Receta B y apartado 4.3 (file_exists).
 *   Qué posición del array de campos contiene el DNI/NIE"
 *
 * - file_exists() [MANUAL · 4.3]: si no existe, ni se intenta abrir y
 *   la función devuelve false (no hay candidaturas previas).
 * - fopen 'r' + fgets [MANUAL · 4.1]: lectura LÍNEA A LÍNEA de verdad.
 * - trim() [MANUAL · 9, "Al comparar nunca encuentra el valor"]: quita
 *   el salto de línea que trae fgets.
 * - explode(';') [MANUAL · 4.4]: el formato es
 *   nombre;dni;sector;detalle;fecha_hora -> el DNI está en $campos[1].
 * - strtoupper() en los dos lados: comparación sin distinguir
 *   mayúsculas/minúsculas (igual que la Receta B).
 * - Bandera $encontrado [MANUAL · 8 · Receta B]: el while se para en
 *   cuanto lo encuentra.
 * - fclose siempre que se ha abierto [ENUNCIADO · 10 · Definition of Done:
 *   "El fichero se cierra siempre después de abrirlo"].
 */
function dniRepetido($dni, $fichero) {
    $encontrado = false;

    if (file_exists($fichero)) {
        $f = @fopen($fichero, 'r');
        if ($f !== false) {
            while (!$encontrado && ($linea = fgets($f)) !== false) {
                $campos = explode(';', trim($linea));
                if (isset($campos[1]) && strtoupper($campos[1]) === strtoupper($dni)) {
                    $encontrado = true;
                }
            }
            fclose($f);
        }
    }
    return $encontrado;
}

/**
 * guardarCandidatura($datos, $fichero)
 *
 * [ENUNCIADO · 6 · fila guardarCandidatura]
 *   "true si la línea se ha escrito y false si no se ha podido abrir o
 *    escribir el fichero"
 * [MANUAL · 12] "guardarCandidatura -> Receta A y apartado 7. Los 5
 *   campos de la línea, el DNI/NIE en mayúsculas y la fecha y hora con date"
 *
 * $datos es un array asociativo con las claves nombre, dni, sector y
 * detalle (lo monta validar.php).
 *
 * [ENUNCIADO · 5 · Formato del fichero candidatos.txt]
 *   nombre;dni;sector;detalle;fecha_hora
 *   - implode(';', ...) [MANUAL · 5.2]: une los 5 campos y deja el ;
 *     aunque detalle esté vacío (padres -> "Luis Gil;X1234567L;padres;;...").
 *   - strtoupper($datos['dni']) [ENUNCIADO · 5]: "El DNI/NIE en mayúsculas"
 *   - date('Y-m-d H:i:s') [MANUAL · 5.3]: "año-mes-día horas:minutos:segundos"
 *   - PHP_EOL [MANUAL · 5.1]: "Cada línea termina con un salto de línea."
 *
 * - fopen modo 'a' [MANUAL · 3]: añade al final, crea el fichero si no
 *   existe ([ENUNCIADO · 2] "lo crea tu programa al guardar la primera
 *   candidatura") y NO borra las anteriores ([ENUNCIADO · 9 · HU3]).
 * - @fopen + comprobación !== false [MANUAL · 6]: si no se puede abrir,
 *   no se rompe el programa; se devuelve false y validar.php muestra
 *   el mensaje.
 * - fwrite también puede fallar [MANUAL · 6]: se comprueba su resultado.
 * - Estructura idéntica a la Receta A [MANUAL · 8] y a guardarApodo
 *   [MANUAL · 7]: $ok empieza en false y hay un único return.
 */
function guardarCandidatura($datos, $fichero) {
    $ok = false;

    $linea = implode(';', [
        $datos['nombre'],
        strtoupper($datos['dni']),
        $datos['sector'],
        $datos['detalle'],
        date('Y-m-d H:i:s')
    ]);

    $f = @fopen($fichero, 'a');
    if ($f !== false) {
        $escrito = fwrite($f, $linea . PHP_EOL);
        fclose($f);
        $ok = ($escrito !== false);
    }
    return $ok;
}
?>
