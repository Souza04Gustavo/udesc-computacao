<?php
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Método não permitido.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("ID inválido.");
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        "SELECT fk_usuario FROM prece WHERE id = ?"
    );
    $stmt->execute([$id]);
    $prece = $stmt->fetch();

    if (!$prece) {
        throw new RuntimeException("Cadastro não encontrado.");
    }

    $idUsuario = $prece["fk_usuario"];

    $stmt = $pdo->prepare("DELETE FROM prece WHERE id = ?");
    $stmt->execute([$id]);

    // Apaga o usuário apenas se nenhuma outra prece o utilizar.
    $stmt = $pdo->prepare(
        "DELETE FROM usuario
         WHERE id = ?
         AND NOT EXISTS (
             SELECT 1 FROM prece WHERE fk_usuario = ?
         )"
    );
    $stmt->execute([$idUsuario, $idUsuario]);

    $pdo->commit();

    header("Location: listar.php");
    exit;

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());
    http_response_code(500);
    exit("Não foi possível excluir o cadastro.");
}
?>