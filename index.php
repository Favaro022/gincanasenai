<?php
// Carregar os dados de vitórias (se existirem)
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
    <title>Gincana Esportiva SENAI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Gincana Esportiva SENAI</h1>
        <p>Cadastre o Jogo e Confira a Classificação</p>
    </header>

    <main>
        <section class="form-section">
            <h2>Cadastro de Jogo</h2>
            <form id="formCadastroJogo" action="registro.php" method="post">
                <div class="form-group">
                    <label for="equipe1">Escolha a Equipe 1:</label>
                    <select id="equipe1" name="equipe1" required>
                        <option value="9ANO">9° ANO</option>
                        <option value="1EM">1° EM</option>
                        <option value="2EM">2° EM</option>
                        <option value="3EM">3° EM</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="equipe2">Escolha a Equipe 2:</label>
                    <select id="equipe2" name="equipe2" required>
                        <option value="9ANO">9° ANO</option>
                        <option value="1EM">1° EM</option>
                        <option value="2EM">2° EM</option>
                        <option value="3EM">3° EM</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="modalidade">Modalidade:</label>
                    <input type="text" id="modalidade" name="modalidade" required>
                </div>

                <div class="form-group">
                    <label for="vencedor">Vencedor:</label>
                    <select id="vencedor" name="vencedor" required>
                        <option value="EQUIPE 1">Equipe 1</option>
                        <option value="EQUIPE 2">Equipe 2</option>
                    </select>
                </div>

                <button type="submit" class="btn">Cadastrar Jogo</button>
            </form>
        </section>

        <section class="classificacao">
            <h2>Classificação Atual</h2>
            <table>
                <thead>
                    <tr>
                        <th>Turma</th>
                        <th>Pontos</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dados as $turma => $pontos): ?>
                    <tr>
                        <td><?= $turma ?></td>
                        <td><?= $pontos ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Gincana Esportiva SENAI</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>