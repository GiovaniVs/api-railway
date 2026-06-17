<?php

header('Content-Type: application/json');

$numero1 = $_GET["numero1"] ?? 0;
$numero2 = $_GET["numero2"] ?? 0;

$resultado = $numero1 + $numero2;

echo json_encode([
    "numero1" => $numero1,
    "numero2" => $numero2,
    "resultado" => $resultado
]);