<?php

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'agrolink_db';


$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die('Error de conexión: ' . $mysqli->connect_error);
}

// Función para sanear datos de entrada
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
