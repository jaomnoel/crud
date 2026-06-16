<?php
// Importa a DAO e a Model para buscar as magias no banco
require_once __DIR__ . '/dao/FRIERENDAO.php';
require_once __DIR__ . '/model/FRIEREN.php';

$dao = new FRIERENDAO();

// Busca todas as magias cadastradas no banco
$listaMagias = $dao->readAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Grimório - Magias Catalogadas</title>
    <link rel="stylesheet" href="consulta_estilo.css">
</head>
<body>
    <div class="wrap">

        <!-- Título da página -->
        <h2>📜 Grimórios Catalogados</h2>

        <!-- Linha decorativa abaixo do título -->
        <hr class="divider">

        <!-- Link para ir à página de cadastro -->
        <a class="top-link" href="create.php">➕ Cadastrar Nova Magia</a>

        <!-- Verifica se há magias cadastradas para exibir a tabela -->
        <?php if (!empty($listaMagias)): ?>
            <div class="card-table-container">
                <!-- table-responsive permite rolagem horizontal em telas pequenas -->
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome da Magia</th>
                                <th>Efeito Prático</th>
                                <th>Local Encontrado</th>
                                <th>Raridade</th>
                                <th>Páginas</th>
                                <th>Combate?</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Percorre a lista e cria uma linha por magia -->
                            <?php foreach ($listaMagias as $magia): ?>
                                <tr>
                                    <td><?= $magia->getId() ?></td>
                                    <td><?= htmlspecialchars($magia->getNomeMagia()) ?></td>
                                    <td><?= htmlspecialchars($magia->getEfeitoPratico()) ?></td>
                                    <td><?= !empty($magia->getLocalEncontrado()) ? htmlspecialchars($magia->getLocalEncontrado()) : '✨ Desconhecido' ?></td>
                                    <td><?= htmlspecialchars($magia->getRaridadeLivro()) ?></td>
                                    <td><?= $magia->getPaginas() ?></td>
                                    <td><?= $magia->getUtilidadeCombate() == 1 ? '⚔️ Sim (1)' : '🛡️ Não (0)' ?></td>
                                    <td>
                                        <!-- Passa o ID na URL para o update e delete saberem qual magia editar/apagar -->
                                        <a href="update.php?id=<?= $magia->getId() ?>">✏️ Editar</a>
                                        <a href="delete.php?id=<?= $magia->getId() ?>" class="btn-delete"
                                           onclick="return confirm('Tem certeza que deseja apagar esta magia do grimório?')">
                                           ❌ Excluir
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <!-- Mensagem exibida quando não há nenhuma magia no banco -->
            <p class="empty-msg">Nenhum grimório encontrado no banco de dados.</p>
        <?php endif; ?>

    </div>
</body>
</html>