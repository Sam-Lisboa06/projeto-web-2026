<?php
// Recebe o formulário do carrinho, valida o ficheiro (máx. 5 MB),
// guarda o ficheiro em admin/uploads/ e grava a encomenda na base de dados.

const MAX_FICHEIRO = 5 * 1024 * 1024; // 5 MB
const EXTENSOES    = ['stl', 'obj', '3mf', 'png', 'jpg', 'jpeg', 'pdf'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: carrinho.html');
    exit;
}

$erros = [];
$nomeFicheiroGuardado = '';

// Se o ficheiro ultrapassar o limite do servidor, $_POST chega vazio
if (empty($_POST) && empty($_FILES)) {
    $erros[] = 'O ficheiro enviado é demasiado grande.';
} else {
    $nome     = trim((string) ($_POST['nome'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $telefone = trim((string) ($_POST['telefone'] ?? ''));
    $notas    = trim((string) ($_POST['notas'] ?? ''));
    $itens    = json_decode((string) ($_POST['itens'] ?? '[]'), true);

    if (strlen($nome) < 2) {
        $erros[] = 'Indique o seu nome.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Indique um email válido.';
    }
    if (!is_array($itens) || count($itens) === 0) {
        $erros[] = 'O carrinho está vazio.';
    }

    // --- Validar ficheiro (se foi enviado) ---
    $temFicheiro = isset($_FILES['ficheiro']) && $_FILES['ficheiro']['error'] !== UPLOAD_ERR_NO_FILE;
    if ($temFicheiro) {
        $erroUpload = $_FILES['ficheiro']['error'];
        $tamanho    = $_FILES['ficheiro']['size'];
        $extensao   = strtolower(pathinfo($_FILES['ficheiro']['name'], PATHINFO_EXTENSION));

        if ($erroUpload === UPLOAD_ERR_INI_SIZE || $erroUpload === UPLOAD_ERR_FORM_SIZE || $tamanho > MAX_FICHEIRO) {
            $erros[] = 'O ficheiro ultrapassa o limite de 5 MB.';
        } elseif ($erroUpload !== UPLOAD_ERR_OK) {
            $erros[] = 'Erro ao enviar o ficheiro.';
        } elseif (!in_array($extensao, EXTENSOES, true)) {
            $erros[] = 'Formato não permitido (use STL, OBJ, 3MF, PNG, JPG ou PDF).';
        }
    }

    // --- Gravar ficheiro e encomenda na base de dados ---
    if (count($erros) === 0) {
        try {
            require __DIR__ . '/bd/ligacao.php';

            // 1. Guardar ficheiro na pasta restrita admin/uploads/
            if ($temFicheiro) {
                $pasta = __DIR__ . '/admin/uploads';
                if (!is_dir($pasta)) {
                    mkdir($pasta, 0755, true);
                }
                $nomeFicheiroGuardado = time() . '_' . preg_replace('/[^A-Za-z0-9_.\-]/', '_', basename($_FILES['ficheiro']['name']));
                move_uploaded_file($_FILES['ficheiro']['tmp_name'], $pasta . '/' . $nomeFicheiroGuardado);
            }

            // 2. Calcular total com os preços reais da base de dados e montar lista de artigos
            $stmtProd = $bd->prepare('SELECT nome, preco FROM produtos WHERE codigo = :codigo');
            $linhasArtigos = [];
            $total = 0.0;

            foreach ($itens as $item) {
                $codigo = (string) ($item['id'] ?? '');
                $qtd    = (int) ($item['quantidade'] ?? 0);
                if ($codigo === '' || $qtd < 1) {
                    continue;
                }

                $stmtProd->execute(['codigo' => $codigo]);
                $prod = $stmtProd->fetch();
                if (!$prod) {
                    continue;
                }

                $total += (float) $prod['preco'] * $qtd;
                $detalhe = $qtd . 'x ' . $prod['nome'] . ' (' . strtoupper($item['material'] ?? '') . ', ' . ($item['cor'] ?? '');
                if (!empty($item['texto'])) {
                    $detalhe .= ', texto: ' . $item['texto'];
                }
                $linhasArtigos[] = $detalhe . ')';
            }

            if (count($linhasArtigos) === 0) {
                throw new RuntimeException('Não há produtos válidos no carrinho.');
            }

            // 3. Inserir na tabela encomendas
            $sql = 'INSERT INTO encomendas (nome, email, telefone, notas, artigos, total, ficheiro)
                    VALUES (:nome, :email, :telefone, :notas, :artigos, :total, :ficheiro)';
            $consulta = $bd->prepare($sql);
            $consulta->execute([
                'nome'     => $nome,
                'email'    => $email,
                'telefone' => $telefone,
                'notas'    => $notas,
                'artigos'  => implode("\n", $linhasArtigos),
                'total'    => $total,
                'ficheiro' => $nomeFicheiroGuardado,
            ]);
        } catch (RuntimeException | PDOException $e) {
            $erros[] = 'Não foi possível registar a encomenda: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Encomenda · MotaPrints</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased">
  <main class="mx-auto max-w-xl px-4 py-12">
    <?php if (count($erros) > 0): ?>
      <div class="rounded-lg border border-red-200 bg-white p-6">
        <h1 class="text-2xl font-bold text-red-700">Não foi possível concluir</h1>
        <ul class="mt-4 list-disc pl-5 text-sm text-red-800">
          <?php foreach ($erros as $erro): ?>
            <li><?= htmlspecialchars($erro) ?></li>
          <?php endforeach; ?>
        </ul>
        <a href="carrinho.html" class="mt-6 inline-block rounded bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">
          Voltar ao carrinho
        </a>
      </div>
    <?php else: ?>
      <div class="rounded-lg border border-green-200 bg-white p-6">
        <h1 class="text-2xl font-bold text-green-800">Encomenda registada!</h1>
        <p class="mt-2 text-slate-600">
          Obrigado, <strong><?= htmlspecialchars($nome) ?></strong>. O teu pedido ficou registado como <strong>Pendente</strong>.
        </p>
        <a href="catalogo.php" class="mt-6 inline-block rounded bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
          Voltar ao catálogo
        </a>
      </div>
      <script>localStorage.removeItem('carrinho');</script>
    <?php endif; ?>
  </main>
</body>
</html>