<?php
require_once __DIR__ . '/dao/FRIERENDAO.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $dao = new FRIERENDAO();
    // Executa a exclusão no banco de dados pelo ID da magia
    $sucesso = $dao->delete($id);

    // Redireciona de volta para a página de consulta com uma mensagem na URL
    if ($sucesso) {
        header("Location: consulta.php?msg=deleted");
    } else {
        header("Location: consulta.php?msg=error");
    }
    exit;
} else {
    // Se tentarem acessar a página sem passar um ID, volta para a consulta
    header("Location: consulta.php");
    exit;
}