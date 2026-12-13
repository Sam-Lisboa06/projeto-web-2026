<?php
// MotaPrints Admin · produto-novo.php · Produtos: CRIAR
//
// O que esta página faz:
// - GET: mostra o formulário vazio.
// - POST: valida no servidor TUDO o que o HTML já valida (o HTML pode ser contornado).
//   Erros junto a cada campo; os valores escritos voltam ao formulário.
// - Sem erros: INSERT com prepared statement.
//   O código é UNIQUE na base: se já existir, o INSERT falha com PDOException
//   (SQLSTATE 23000) e mostramos o erro no campo. Quem garante a regra é a base.
// - Depois de gravar: PRG (Post/Redirect/Get). Guarda a mensagem na sessão
//   e redireciona para produtos.php, que a mostra uma vez. Assim o F5 não volta a inserir.

require __DIR__ . '/inc/so-admin.php';
require __DIR__ . '/inc/produto-funcoes.php';

$paginaAtual = 'produtos';

$dados      = dadosVazios();
$erros      = [];
$erroBd     = '';
$categorias = [];

try {
    require __DIR__ . '/inc/ligacao.php';
    $categorias = $bd->query('SELECT id, nome FROM categorias ORDER BY nome')->fetchAll();
} catch (RuntimeException | PDOException $e) {
    $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $erroBd === '') {
    $dados         = lerFormulario($_POST);
    $idsCategorias = array_map('intval', array_column($categorias, 'id'));
    $erros         = validarProduto($dados, true, $idsCategorias);

    if (count($erros) === 0) {
        try {
            $sql = 'INSERT INTO produtos (codigo, nome, categoria_id, preco, materiais, cores, foto, descricao, personalizavel)
                    VALUES (:codigo, :nome, :categoria_id, :preco, :materiais, :cores, :foto, :descricao, :personalizavel)';
            $consulta = $bd->prepare($sql);
            $consulta->execute([
                'codigo'         => $dados['codigo'],
                'nome'           => $dados['nome'],
                'categoria_id'   => (int) $dados['categoria_id'],
                'preco'          => lerNumero($dados['preco']),
                'materiais'      => implode(',', $dados['materiais']),
                'cores'          => $dados['cores'],
                'foto'           => $dados['foto'],
                'descricao'      => $dados['descricao'],
                'personalizavel' => $dados['personalizavel'] ? 1 : 0,
            ]);

            $_SESSION['flash'] = 'Produto "' . $dados['nome'] . '" criado.';
            header('Location: produtos.php');
            exit;
        } catch (PDOException $e) {
            // 23000 = violação de uma restrição; aqui só pode ser o código repetido (UNIQUE).
            if ($e->getCode() === '23000') {
                $erros['codigo'] = 'Já existe um produto com o código "' . $dados['codigo'] . '".';
            } else {
                $erroBd = 'Não foi possível gravar o produto. ' . $e->getMessage();
            }
        }
    }
}

// Variáveis do formulário (inc/produto-formulario.php)
$acaoForm       = 'produto-novo.php';
$textoBotao     = 'Criar produto';
$codigoEditavel = true;
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Novo produto · MotaPrints Admin</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased">

  <div class="md:grid md:min-h-screen md:grid-cols-[14rem_1fr]">

    <?php require __DIR__ . '/inc/menu.php'; ?>

    <main class="min-w-0 px-4 py-8 md:px-8">
      <div class="max-w-2xl">

        <p class="text-xs uppercase tracking-widest text-slate-500">Criar</p>
        <h1 class="text-3xl font-bold tracking-tight">Novo produto</h1>
        <p class="mt-1"><a href="produtos.php" class="text-sm text-blue-700 hover:underline">← Voltar aos produtos</a></p>

        <?php if ($erroBd !== ''): ?>
          <p class="mt-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            <?= htmlspecialchars($erroBd) ?>
          </p>
        <?php elseif (count($erros) > 0): ?>
          <p class="mt-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
            O produto não foi gravado. Corrija os campos assinalados.
          </p>
        <?php endif; ?>

        <?php if ($erroBd === '' || count($categorias) > 0): ?>
          <?php require __DIR__ . '/inc/produto-formulario.php'; ?>
        <?php endif; ?>

      </div>
    </main>
  </div>

</body>
</html>
