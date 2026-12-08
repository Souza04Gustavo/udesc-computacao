<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Prece</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: #fdfaf5; padding: 40px; text-align: center;">

    <main class="registro" style="max-width: 600px; margin: 0 auto; text-align: left; border: 2px solid #b8860b;">
    <?php
        require_once "conexao.php";

        $erros = [];

        function test_input($data) {
            return trim((string)$data);
        }

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            exit("Acesse esta página enviando o formulário.");
        }

        $nome = test_input($_POST["usuario"] ?? "");
        $senha = (string)($_POST["senha"] ?? "");
        $email = test_input($_POST["email"] ?? "");
        $nascimento = test_input($_POST["nascimento"] ?? "");
        $arma = test_input($_POST["arma"] ?? "");
        $deus = test_input($_POST["deus_escolhido"] ?? "");
        $mensagem = test_input($_POST["mensagem"] ?? "");

        $desejos = [];

        foreach (["desejo1", "desejo2", "desejo3"] as $campo) {
            if (isset($_POST[$campo]) && is_string($_POST[$campo])) {
                $valor = trim($_POST[$campo]);

                if ($valor !== "") {
                    $desejos[] = $valor;
                }
            }
        }

        $troca = implode(", ", $desejos);

        // Validações dos campos obrigatórios
        if ($nome === "") $erros[] = "O nome é obrigatório.";
        if ($senha === "") $erros[] = "A senha é obrigatória.";
        if ($email === "") $erros[] = "O e-mail é obrigatório.";
        if ($nascimento === "") $erros[] = "A data de nascimento é obrigatória.";
        if ($arma === "") $erros[] = "Escolha sua arma.";
        if ($deus === "") $erros[] = "Escolha um deus.";
        if ($mensagem === "") $erros[] = "A mensagem é obrigatória.";

        // Validação dos tamanhos definidos no banco
        if (mb_strlen($nome) > 50) $erros[] = "O nome deve ter até 50 caracteres.";
        if (mb_strlen($email) > 50) $erros[] = "O e-mail deve ter até 50 caracteres.";
        if (mb_strlen($arma) > 20) $erros[] = "A arma deve ter até 20 caracteres.";
        if (mb_strlen($deus) > 20) $erros[] = "O deus deve ter até 20 caracteres.";
        if (mb_strlen($troca) > 80) $erros[] = "Os desejos juntos devem ter até 80 caracteres.";

        if ($senha !== "" && strlen($senha) > 72) {
            $erros[] = "A senha deve ter no máximo 72 bytes.";
        }

        if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erros[] = "Formato de e-mail inválido.";
        }

        // Validação real da data no formato AAAA-MM-DD
        if ($nascimento !== "") {
            $data = DateTime::createFromFormat('!Y-m-d', $nascimento);
            $dataValida = $data && $data->format('Y-m-d') === $nascimento;

            if (!$dataValida) {
                $erros[] = "Data de nascimento inválida.";
            } elseif ($nascimento > date("Y-m-d")) {
                $erros[] = "A data de nascimento não pode estar no futuro.";
            }
        }

        if (empty($erros)) {
            try {
                $pdo->beginTransaction();

                // Cadastra o usuário
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

                $sqlUsuario = "INSERT INTO usuario
                    (nome, senha, email, nascimento)
                    VALUES (:nome, :senha, :email, :nascimento)";

                $stmt = $pdo->prepare($sqlUsuario);
                $stmt->execute([
                    ":nome" => $nome,
                    ":senha" => $senhaHash,
                    ":email" => $email,
                    ":nascimento" => $nascimento
                ]);

                $idUsuario = $pdo->lastInsertId();

                // Cadastra a prece vinculada ao usuário
                $sqlPrece = "INSERT INTO prece
                    (arma, deus, troca, descricao, fk_usuario)
                    VALUES (:arma, :deus, :troca, :descricao, :fk_usuario)";

                $stmt = $pdo->prepare($sqlPrece);
                $stmt->execute([
                    ":arma" => $arma,
                    ":deus" => $deus,
                    ":troca" => $troca,
                    ":descricao" => $mensagem,
                    ":fk_usuario" => $idUsuario
                ]);

                $pdo->commit();

                echo "<h2>Prece cadastrada com sucesso!</h2>";
                echo "<p>Cadastro salvo no banco de dados.</p>";
                echo '<p><a href="pagina3.html">Fazer nova prece</a></p>';
                echo '<p><a href="listar.php">Ver cadastros efetuados</a></p>';

            } catch (PDOException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log($e->getMessage());
                echo "<h2>Não foi possível concluir o cadastro.</h2>";
                echo "<p>Verifique a conexão e a estrutura do banco.</p>";
            }
        } else {
            echo "<h2>Corrija os seguintes erros:</h2><ul>";

            foreach ($erros as $erro) {
                echo "<li>" . htmlspecialchars(
                    $erro,
                    ENT_QUOTES,
                    'UTF-8'
                ) . "</li>";
            }

            echo '</ul><p><a href="pagina3.html">Voltar ao formulário</a></p>';
        }
        ?>
    </main>
</body>
</html>