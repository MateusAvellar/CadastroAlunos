<?php
$arquivo = "alunos.txt";
$alunos = [];

if (file_exists($arquivo)) {
    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    // Remove o cabeçalho "nome;matricula;curso"
    if (!empty($linhas) && str_starts_with(strtolower($linhas[0]), 'nome;')) {
        array_shift($linhas);
    }

    foreach ($linhas as $linha) {
        $dados = explode(";", $linha);
        if (count($dados) >= 3) {
            $alunos[] = [
                'nome' => $dados[0],
                'matricula' => $dados[1],
                'curso' => $dados[2]
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alunos</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #dcdfe6;
            text-align: left;
        }
        th {
            background-color: #f4f6f9;
            color: #2c3e50;
        }
        .btn-voltar {
            display: inline-block;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-voltar:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container" style="max-width: 600px;">
        <h1>Alunos Cadastrados</h1>

        <?php if (empty($alunos)): ?>
            <p class="subtitulo" style="margin-top: 15px;">Nenhum aluno cadastrado no momento.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Matrícula</th>
                        <th>Curso</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alunos as $aluno): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($aluno['nome']); ?></td>
                            <td><?php echo htmlspecialchars($aluno['matricula']); ?></td>
                            <td><?php echo htmlspecialchars($aluno['curso']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <a href="incluir_aluno.php" class="btn-voltar">← Cadastrar novo aluno</a>
    </div>

</body>
</html>