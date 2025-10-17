<?php
// painel.php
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
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Reservas - Rifa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }

        header {
            background: #4CAF50;
            color: white;
            text-align: center;
            padding: 15px 0;
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 30px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e6ffe6;
        }

        .dezenas {
            font-weight: bold;
            color: #333;
        }

        .vazio {
            text-align: center;
            color: #888;
            padding: 20px;
        }

        .refresh {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            float: right;
        }

        .refresh:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <header>Painel de Reservas - Rifa</header>

    <div class="container">
        <button class="refresh" onclick="window.location.reload()">🔄 Atualizar</button>
        <h2>Lista de Participantes</h2>

        <?php if (count($dados) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>Dezenas Escolhidas</th>
                        <th>Data/Hora</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dados as $i => $registro): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($registro['nome']) ?></td>
                            <td><?= htmlspecialchars($registro['telefone']) ?></td>
                            <td class="dezenas"><?= implode(', ', $registro['dezenas']) ?></td>
                            <td><?= htmlspecialchars($registro['data']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="vazio">Nenhuma reserva registrada ainda.</p>
        <?php endif; ?>
    </div>
</body>
</html>
