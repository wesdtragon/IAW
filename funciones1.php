<?php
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
?>