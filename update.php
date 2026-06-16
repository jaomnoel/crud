<?php
require_once __DIR__ . '/dao/FRIERENDAO.php';
require_once __DIR__ . '/model/FRIEREN.php';

$dao = new FRIERENDAO();
$mensagem = '';

// Pega o ID da magia enviado pela URL (ex: update.php?id=3)
$id = $_GET['id'] ?? 0;

// Busca a magia no banco pelo ID
$feitico = $dao->readById($id);

// Se não encontrar, exibe mensagem e para a execução
if (!$feitico) {
    die("Magia não encontrada no Grimório. <a href='consulta.php'>Voltar à lista</a>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Atualiza o objeto com os novos dados vindos do formulário
    $feitico->setNomeMagia($_POST['nome_magia'] ?? '');
    $feitico->setEfeitoPratico($_POST['efeito_pratico'] ?? '');
    $feitico->setLocalEncontrado($_POST['local_encontrado'] ?? '');
    $feitico->setRaridadeLivro($_POST['raridade_livro'] ?? '');
    $feitico->setPaginas((int)($_POST['paginas'] ?? 0));
    $feitico->setUtilidadeCombate((bool)($_POST['utilidade_combate'] ?? 0));

    // Salva as alterações no banco
    if ($dao->update($feitico)) {
        $mensagem = "Magia atualizada com sucesso no Grimório!";
        // Recarrega os dados do banco para exibir os valores atualizados no formulário
        $feitico = $dao->readById($id);
    } else {
        $mensagem = "Erro ao atualizar a magia.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Magia - Grimório</title>
    <!-- Usa o mesmo estilo do create.php, não precisa de arquivo separado -->
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="wrap">

        <!-- Link para voltar à lista de magias -->
        <a class="top-link" href="consulta.php">📋 Ver todas as magias (Consulta)</a>

        <!-- Caixa principal do formulário -->
        <div class="card">

            <h2>Editar Magia</h2>

            <!-- Linha decorativa abaixo do título -->
            <hr class="divider">

            <!-- Exibe mensagem de sucesso ou erro após salvar -->
            <?php if ($mensagem): ?>
                <p class="feedback-msg"><?= htmlspecialchars($mensagem) ?></p>
            <?php endif; ?>

            <!-- value="..." preenche cada campo com os dados atuais do banco -->
            <form method="post">

                <div class="label">Nome da Magia:</div>
                <input class="field" type="text" name="nome_magia" required
                    value="<?= htmlspecialchars($feitico->getNomeMagia()) ?>" />

                <div class="label">Efeito Prático:</div>
                <textarea class="field" name="efeito_pratico" required><?= htmlspecialchars($feitico->getEfeitoPratico()) ?></textarea>

                <div class="label">Local Encontrado:</div>
                <input class="field" type="text" name="local_encontrado"
                    value="<?= htmlspecialchars($feitico->getLocalEncontrado()) ?>" />

                <div class="label">Raridade do Livro:</div>
                <select class="field" name="raridade_livro">
                    <!-- selected marca a opção que já está salva no banco -->
                    <option value="Lendário"  <?= $feitico->getRaridadeLivro() === 'Lendário' ? 'selected' : '' ?>>Lendário</option>
                    <option value="Épico"     <?= $feitico->getRaridadeLivro() === 'Épico'    ? 'selected' : '' ?>>Épico</option>
                    <option value="Raro"      <?= $feitico->getRaridadeLivro() === 'Raro'     ? 'selected' : '' ?>>Raro</option>
                    <option value="Comum"     <?= $feitico->getRaridadeLivro() === 'Comum'    ? 'selected' : '' ?>>Comum</option>
                </select>

                <div class="label">Número de Páginas:</div>
                <input class="field" type="number" name="paginas" min="1"
                    value="<?= $feitico->getPaginas() ?>" />

                <div class="label">Serve para combate?</div>
                <select class="field" name="utilidade_combate">
                    <option value="1" <?= $feitico->getUtilidadeCombate() == 1 ? 'selected' : '' ?>>Sim</option>
                    <option value="0" <?= $feitico->getUtilidadeCombate() == 0 ? 'selected' : '' ?>>Não</option>
                </select>

                <button type="submit" class="btn">Salvar Alterações</button>

            </form>
        </div>
    </div>
</body>
</html>