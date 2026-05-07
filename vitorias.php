<?php
// Carregar os dados de vitórias
if (file_exists('dados.json')) {
    $dados = json_decode(file_get_contents('dados.json'), true);
} else {
    $dados = [
        "9ANO" => 0,
        "1EM" => 0,
        "2EM" => 0,
        "3EM" => 0
    ];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificação das Vitórias</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Classificação das Turmas</h1>
    </header>

    <main>
        <table>
            <thead>
                <tr>
                    <th>Turma</th>
                    <th>Pontos</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Ordena as turmas por pontos (do maior para o menor)
                arsort($dados);
                foreach ($dados as $turma => $pontos): ?>
                    <tr>
                        <td><?= $turma ?></td>
                        <td><?= $pontos ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; 2026 Gincana Esportiva SENAI</p>
    </footer>
</body>
</html>