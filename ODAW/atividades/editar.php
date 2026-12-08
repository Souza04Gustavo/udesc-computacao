<?php
require_once "conexao.php";

function h($valor) {
    return htmlspecialchars((string)($valor ?? ""), ENT_QUOTES, "UTF-8");
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $nascimento = trim($_POST["nascimento"] ?? "");
    $arma = trim($_POST["arma"] ?? "");
    $deus = trim($_POST["deus"] ?? "");
    $troca = trim($_POST["troca"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");

    $data = DateTime::createFromFormat("!Y-m-d", $nascimento);

    if (
        !$id || $nome === "" || mb_strlen($nome) > 50 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        mb_strlen($email) > 50 ||
        !$data || $data->format("Y-m-d") !== $nascimento ||
        $nascimento > date("Y-m-d") ||
        $arma === "" || mb_strlen($arma) > 20 ||
        $deus === "" || mb_strlen($deus) > 20 ||
        mb_strlen($troca) > 80 || $descricao === ""
    ) {
        exit("Dados inválidos. Volte e confira os campos.");
    }

    try {
        $pdo->beginTransaction();

        $sql = "SELECT fk_usuario FROM prece WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $prece = $stmt->fetch();

        if (!$prece) {
            throw new RuntimeException("Cadastro não encontrado.");
        }

        $sql = "UPDATE usuario
                SET nome = ?, email = ?, nascimento = ?
                WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $nome, $email, $nascimento, $prece["fk_usuario"]
        ]);

        $sql = "UPDATE prece
                SET arma = ?, deus = ?, troca = ?, descricao = ?
                WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$arma, $deus, $troca, $descricao, $id]);

        $pdo->commit();

        header("Location: listar.php");
        exit;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($e->getMessage());
        http_response_code(500);
        exit("Não foi possível alterar o cadastro.");
    }
}

if (!$id) {
    exit("ID inválido.");
}

$sql = "SELECT p.id AS id_prece, u.nome, u.email, u.nascimento,
               p.arma, p.deus, p.troca, p.descricao
        FROM prece p
        JOIN usuario u ON p.fk_usuario = u.id
        WHERE p.id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$c = $stmt->fetch();

if (!$c) {
    exit("Cadastro não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Alterar Prece</title>
</head>
<body>
    <h1>Alterar cadastro</h1>

    <form method="post" action="editar.php">
        <input type="hidden" name="id" value="<?= h($c["id_prece"]) ?>">

        <label>Nome:
            <input type="text" name="nome" maxlength="50"
                   value="<?= h($c["nome"]) ?>" required>
        </label><br>

        <label>E-mail:
            <input type="email" name="email" maxlength="50"
                   value="<?= h($c["email"]) ?>" required>
        </label><br>

        <label>Nascimento:
            <input type="date" name="nascimento"
                   max="<?= date("Y-m-d") ?>"
                   value="<?= h($c["nascimento"]) ?>" required>
        </label><br>

        <label>Arma:
            <input type="text" name="arma" maxlength="20"
                   value="<?= h($c["arma"]) ?>" required>
        </label><br>

        <label>Deus escolhido:
            <input type="text" name="deus" maxlength="20"
                   value="<?= h($c["deus"]) ?>" required>
        </label><br>

        <label>Desejos:
            <input type="text" name="troca" maxlength="80"
                   value="<?= h($c["troca"]) ?>">
        </label><br>

        <label>Mensagem:
            <textarea name="descricao" required><?= h($c["descricao"]) ?></textarea>
        </label><br>

        <button type="submit">Salvar alterações</button>
    </form>

    <p><a href="listar.php">Voltar aos cadastros</a></p>
</body>
</html>