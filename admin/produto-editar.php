<?php
// MotaPrints Admin · produto-editar.php?id=3 · Produtos: EDITAR
//
// O que esta página faz:
// - Lê o id do endereço e procura o produto na base (se não existir, volta à lista).
// - GET: mostra o formulário já preenchido com os dados do produto.
// - POST: valida no servidor e faz UPDATE com prepared statement.
// - O código NÃO se altera (faz parte dos endereços e do carrinho): mostra-se, mas não se grava.
// - Depois de gravar: PRG (mensagem flash e redirecionamento para produtos.php).

require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/inc/produto-funcoes.php';

$paginaAtual = 'produtos';

// --- 1. O id do endereço tem de ser um número ---
$idTexto = $_GET['id'] ?? '';
if (!is_string($idTexto) || !ctype_digit($idTexto)) {
    $_SESSION['flash_erro'] = 'Produto inválido.';
    header('Location: produtos.php');
    exit;
}
$id = (int) $idTexto;

$dados      = dadosVazios();
$erros      = [];
$erroBd     = '';
$categorias = [];
$produto    = null;

// --- 2. Ler o produto e as categorias ---
try {
    require __DIR__ . '/inc/ligacao.php';

    $consulta = $bd->prepare('SELECT * FROM produtos WHERE id = :id');
    $consulta->execute(['id' => $id]);
    $produto = $consulta->fetch();

    $categorias = $bd->query('SELECT id, nome FROM categorias ORDER BY nome')->fetchAll();
} catch (RuntimeException | PDOException $e) {
    $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
}

// Sem erro de base e sem produto: não existe
if ($erroBd === '' && !$produto) {
    $_SESSION['flash_erro'] = 'Esse produto não existe.';
    header('Location: produtos.php');
    exit;
}

// --- 3. Preencher o formulário com o que está na base ---
if ($produto) {
    $dados = [
        'nome'           => $produto['nome'],
        'codigo'         => $produto['codigo'],
        'categoria_id'   => (string) $produto['categoria_id'],
        'preco'          => number_format((float) $produto['preco'], 2, ',', ''),
        'materiais'      => explode(',', $produto['materiais']),
        'cores'          => $produto['cores'],
        'foto'           => $produto['foto'],
        'descricao'      => $produto['descricao'],
        'personalizavel' => (int) $produto['personalizavel'] === 1,
    ];
}

// --- 4. Gravar ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $erroBd === '') {
    $dados           = lerFormulario($_POST);
    $dados['codigo'] = $produto['codigo']; // o código nunca vem do formulário

    $idsCategorias = array_map('intval', array_column($categorias, 'id'));
    $erros         = validarProduto($dados, false, $idsCategorias);

    if (count($erros) === 0) {
        try {
            $sql = 'UPDATE produtos
                    SET nome = :nome, categoria_id = :categoria_id, preco = :preco,
                        materiais = :materiais, cores = :cores, foto = :foto,
                        descricao = :descricao, personalizavel = :personalizavel
                    WHERE id = :id';
            $consulta = $bd->prepare($sql);
            $consulta->execute([
                'nome'           => $dados['nome'],
                'categoria_id'   => (int) $dados['categoria_id'],
                'preco'          => lerNumero($dados['preco']),
                'materiais'      => implode(',', $dados['materiais']),
                'cores'          => $dados['cores'],
                'foto'           => $dados['foto'],
                'descricao'      => $dados['descricao'],
                'personalizavel' => $dados['personalizavel'] ? 1 : 0,
                'id'             => $id,
            ]);

            $_SESSION['flash'] = 'Produto "' . $dados['nome'] . '" atualizado.';
            header('Location: produtos.php');
            exit;
        } catch (PDOException $e) {
            $erroBd = 'Não foi possível gravar o produto. ' . $e->getMessage();
        }
    }
}

// Variáveis do formulário (inc/produto-formulario.php)
$acaoForm       = 'produto-editar.php?id=' . $id;
$textoBotao     = 'Guardar alterações';
$codigoEditavel = false;
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar produto · MotaPrints Admin</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased">

  <div class="md:grid md:min-h-screen md:grid-cols-[14rem_1fr]">

    <?php require __DIR__ . '/inc/menu.php'; ?>

    <main class="min-w-0 px-4 py-8 md:px-8">
      <div class="max-w-2xl">

        <p class="text-xs uppercase tracking-widest text-slate-500">Editar</p>
        <h1 class="text-3xl font-bold tracking-tight">Editar produto</h1>
        <p class="mt-1"><a href="produtos.php" class="text-sm text-blue-700 hover:underline">← Voltar aos produtos</a></p>

        <?php if ($erroBd !== ''): ?>
          <p class="mt-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            <?= htmlspecialchars($erroBd) ?>
          </p>
        <?php elseif (count($erros) > 0): ?>
          <p class="mt-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            As alterações não foram gravadas. Corrija os campos assinalados.
          </p>
        <?php endif; ?>

        <?php if ($produto): ?>
          <?php require __DIR__ . '/inc/produto-formulario.php'; ?>
        <?php endif; ?>

      </div>
    </main>
  </div>

</body>
</html>
