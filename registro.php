<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebe os dados do formulário
    $equipe1 = $_POST['equipe1'];
    $equipe2 = $_POST['equipe2'];
    $modalidade = $_POST['modalidade'];
    $vencedor = $_POST['vencedor'];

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

    // Atualizar os pontos conforme o vencedor
    if ($vencedor === 'EQUIPE 1') {
        $dados[$equipe1] += 1;
    } else {
        $dados[$equipe2] += 1;
    }

    // Redirecionar para salvar os dados
    file_put_contents('dados.json', json_encode($dados));

    // Redireciona de volta para a página principal
    header('Location: index.php');
    exit;
} else {
    // Se não for um POST, redireciona para a página principal
    header('Location: index.php');
    exit;
}