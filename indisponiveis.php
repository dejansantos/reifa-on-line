<?php
// indisponiveis.php
header('Content-Type: application/json');

$file = 'debug.txt';
$indisponiveis = [];

if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $registro = json_decode($line, true);
        if (isset($registro['dezenas'])) {
            $indisponiveis = array_merge($indisponiveis, $registro['dezenas']);
        }
    }
}

// Remove duplicatas e ordena
$indisponiveis = array_values(array_unique($indisponiveis));
sort($indisponiveis);

echo json_encode($indisponiveis);
?>
