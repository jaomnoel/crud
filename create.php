<?php
require_once __DIR__ . '/dao/FRIERENDAO.php';
require_once __DIR__ . '/model/FRIEREN.php';

// Mensagem de feedback para mostrar após o formulário ser enviado
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Coleta os dados enviados pelo formulário
    $nomeMagia        = $_POST['nome_magia'] ?? '';
    $efeitoPratico    = $_POST['efeito_pratico'] ?? '';
    $localEncontrado  = $_POST['local_encontrado'] ?? '';
    $raridadeLivro    = $_POST['raridade_livro'] ?? '';
    $paginas          = (int)($_POST['paginas'] ?? 0);
    $utilidadeCombate = (bool)($_POST['utilidade_combate'] ?? 0);

    // Cria o objeto com os dados preenchidos
    $feitico = new FRIEREN(null, $nomeMagia, $efeitoPratico, $localEncontrado, $raridadeLivro, $paginas, $utilidadeCombate);

    // Salva no banco de dados e recebe o ID gerado
    $dao = new FRIERENDAO();
    $id = $dao->create($feitico);

    if ($id) {
        $mensagem = "Magia cadastrada com sucesso no Grimório! ID: $id";
    } else {
        $mensagem = "Erro ao registrar a magia.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Magia - Grimório</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="wrap">

        <!-- Link para voltar à lista de magias -->
        <a class="top-link" href="consulta.php">📋 Ver todas as magias (Consulta)</a>

        <!-- Caixa principal do formulário -->
        <div class="card">

            <h2>Registrar Nova Magia</h2>

            <!-- Linha decorativa abaixo do título -->
            <hr class="divider">

            <!-- Exibe mensagem de sucesso ou erro após envio -->
            <?php if ($mensagem): ?>
                <p class="feedback-msg"><?= htmlspecialchars($mensagem) ?></p>
            <?php endif; ?>

            <form method="post">

                <div class="label">Nome da Magia:</div>
                <input class="field" type="text" name="nome_magia" required placeholder="Ex: Zoltraak" />

                <div class="label">Efeito Prático:</div>
                <textarea class="field" name="efeito_pratico" required placeholder="Descreva o que a magia faz..."></textarea>

                <div class="label">Local Encontrado:</div>
                <input class="field" type="text" name="local_encontrado" placeholder="Ex: Região de Sueden" />

                <div class="label">Raridade do Livro:</div>
                <select class="field" name="raridade_livro">
                    <option value="Lendário">Lendário</option>
                    <option value="Épico">Épico</option>
                    <option value="Raro">Raro</option>
                    <option value="Comum">Comum</option>
                </select>

                <div class="label">Número de Páginas:</div>
                <input class="field" type="number" name="paginas" min="1" placeholder="Ex: 54" />

                <div class="label">Serve para combate?</div>
                <select class="field" name="utilidade_combate">
                    <option value="1">Sim</option>
                    <option value="0">Não</option>
                </select>

                <button type="submit" class="btn">Adicionar ao Grimório</button>

            </form>
        </div>
    </div>
</body>
</html>