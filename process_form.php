<?php
// process_form.php
header('Content-Type: application/json');

// Caminho do arquivo onde os dados serão armazenados
$file = 'debug.txt';

// Lê o conteúdo JSON enviado pelo JavaScript
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Verifica se os dados obrigatórios foram enviados
if (!isset($data['nome'], $data['telefone'], $data['dezenas'], $data['data'])) {
    echo json_encode(['success' => false, 'message' => 'Dados incompletos.']);
    exit;
}

$nome = trim($data['nome']);
$telefone = preg_replace('/\D/', '', $data['telefone']); // mantém apenas números
$dezenas = $data['dezenas'];
$dataHora = $data['data'];

// Sanitização e validações básicas
if (strlen($nome) < 3) {
    echo json_encode(['success' => false, 'message' => 'Nome inválido.']);
    exit;
}
if (strlen($telefone) < 8) {
    echo json_encode(['success' => false, 'message' => 'Telefone inválido.']);
    exit;
}
if (!is_array($dezenas) || count($dezenas) !== 2) {
    echo json_encode(['success' => false, 'message' => 'Selecione exatamente 2 dezenas.']);
    exit;
}

// Carrega dezenas já ocupadas
$ocupadas = [];
if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $registro = json_decode($line, true);
        if (isset($registro['dezenas'])) {
            $ocupadas = array_merge($ocupadas, $registro['dezenas']);
        }
    }
}

// Verifica se alguma dezena já foi escolhida
foreach ($dezenas as $dezena) {
    if (in_array($dezena, $ocupadas)) {
        echo json_encode(['success' => false, 'message' => "A dezena $dezena já foi escolhida."]);
        exit;
    }
}

// Cria novo registro
$registro = [
    'nome' => $nome,
    'telefone' => $telefone,
    'dezenas' => $dezenas,
    'data' => $dataHora
];

// Salva no arquivo (uma linha por reserva)
$salvo = file_put_contents($file, json_encode($registro) . PHP_EOL, FILE_APPEND | LOCK_EX);

if ($salvo !== false) {
    echo json_encode(['success' => true, 'message' => 'Dezenas reservadas com sucesso!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao salvar os dados.']);
}
?>
