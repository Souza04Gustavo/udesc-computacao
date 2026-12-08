<?php
require_once "conexao.php";

$sql = "SELECT
            p.id AS id_prece,
            u.id AS id_usuario,
            u.nome,
            u.email,
            u.nascimento,
            p.arma,
            p.deus,
            p.troca,
            p.descricao
        FROM prece p
        INNER JOIN usuario u ON p.fk_usuario = u.id
        ORDER BY p.id DESC";

$stmt = $pdo->query($sql);
$cadastros = $stmt->fetchAll();

function h($valor) {
    return htmlspecialchars(
        (string)($valor ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastros de Preces</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="registro">
        <h1>Cadastros de Preces</h1>

        <p><a href="pagina3.html">Novo cadastro</a></p>

        <?php if (empty($cadastros)): ?>
            <p>Nenhum cadastro encontrado.</p>
        <?php else: ?>

            <?php foreach ($cadastros as $c): ?>
                <section>
                    <h2>Prece #<?= h($c["id_prece"]) ?></h2>

                    <p><strong>Nome:</strong> <?= h($c["nome"]) ?></p>
                    <p><strong>E-mail:</strong> <?= h($c["email"]) ?></p>
                    <p><strong>Nascimento:</strong> <?= h($c["nascimento"]) ?></p>
                    <p><strong>Arma:</strong> <?= h($c["arma"]) ?></p>
                    <p><strong>Deus:</strong> <?= h($c["deus"]) ?></p>
                    <p><strong>Desejos:</strong> <?= h($c["troca"]) ?></p>
                    <p><strong>Mensagem:</strong> <?= nl2br(h($c["descricao"])) ?></p>

                    <p>
                        <a href="editar.php?id=<?= h($c["id_prece"]) ?>">
                            Alterar cadastro
                        </a>
                    </p>

                    <form action="excluir.php" method="post"
                          onsubmit="return confirm('Deseja excluir esta prece?');">
                        <input type="hidden" name="id"
                               value="<?= h($c["id_prece"]) ?>">
                        <button type="submit">Excluir cadastro</button>
                    </form>
                    <hr>
                </section>
            <?php endforeach; ?>

        <?php endif; ?>
    </main>
</body>
</html>