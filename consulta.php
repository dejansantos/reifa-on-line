<?php
// consulta.php
header('Content-Type: application/json; charset=utf-8');

$file = 'debug.txt';
$dados = [];

if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $registro = json_decode($line, true);
        if ($registro) {
            $dados[] = $registro;
        }
    }
}

// Garante que o JSON seja um array completo (com colchetes [])
echo json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
