<?php
// Lista as encomendas e permite mudar o estado (pendente, em_processo, feita).

require __DIR__ . '/inc/so-admin.php';

$paginaAtual = 'encomendas';

const ESTADOS = [
    'pendente'    => 'Pendente',
    'em_processo' => 'Em processo',
    'feita'       => 'Feita',
];

$flash     = $_SESSION['flash'] ?? '';
$flashErro = $_SESSION['flash_erro'] ?? '';
unset($_SESSION['flash'], $_SESSION['flash_erro']);

$encomendas = [];
$erroBd = '';

try {
    require __DIR__ . '/inc/ligacao.php';

    // --- POST: atualizar estado ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idTexto = $_POST['id'] ?? '';
        $estado  = $_POST['estado'] ?? '';

        if (is_string($idTexto) && ctype_digit($idTexto) && isset(ESTADOS[$estado])) {
            $update = $bd->prepare('UPDATE encomendas SET estado = :estado WHERE id = :id');
            $update->execute(['estado' => $estado, 'id' => (int) $idTexto]);
            $_SESSION['flash'] = 'Estado da encomenda #' . (int) $idTexto . ' atualizado.';
        } else {
            $_SESSION['flash_erro'] = 'Dados inválidos.';
        }

        header('Location: encomendas.php');
        exit;
    }

    // --- GET: listar encomendas ---
    $encomendas = $bd->query('SELECT * FROM encomendas ORDER BY id DESC')->fetchAll();
} catch (RuntimeException | PDOException $e) {
    $erroBd = 'Não foi possível ler a base de dados. ' . $e->getMessage();
}

function preco(float $valor): string
{
    return number_format($valor, 2, ',', ' ') . ' €';
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Encomendas · MotaPrints Admin</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased">

  <div class="md:grid md:min-h-screen md:grid-cols-[14rem_1fr]">

    <?php require __DIR__ . '/inc/menu.php'; ?>

    <main class="min-w-0 px-4 py-8 md:px-8">
      <p class="text-xs uppercase tracking-widest text-slate-500">Pedidos</p>
      <h1 class="text-3xl font-bold tracking-tight">Encomendas</h1>

      <?php if ($flash !== ''): ?>
        <p class="mt-6 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">
          <?= htmlspecialchars($flash) ?>
        </p>
      <?php endif; ?>
      <?php if ($flashErro !== ''): ?>
        <p class="mt-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
          <?= htmlspecialchars($flashErro) ?>
        </p>
      <?php endif; ?>

      <?php if ($erroBd !== ''): ?>
        <p class="mt-6 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
          <?= htmlspecialchars($erroBd) ?>
        </p>
      <?php elseif (count($encomendas) === 0): ?>
        <p class="mt-6 text-slate-600">Ainda não há encomendas.</p>
      <?php else: ?>
        <div class="mt-6 overflow-x-auto rounded-lg border border-slate-200 bg-white">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
              <tr>
                <th scope="col" class="px-4 py-3 font-medium">Cliente</th>
                <th scope="col" class="px-4 py-3 font-medium">Artigos</th>
                <th scope="col" class="px-4 py-3 text-right font-medium">Total</th>
                <th scope="col" class="px-4 py-3 font-medium">Estado</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
              <?php foreach ($encomendas as $enc): ?>
                <tr class="align-top hover:bg-slate-50">
                  <td class="px-4 py-3">
                    <?php if ($enc['ficheiro'] !== ''): ?>
                      <a href="ver-ficheiro.php?id=<?= (int) $enc['id'] ?>" target="_blank"
                         title="Abrir ficheiro enviado pelo cliente"
                         class="font-semibold text-blue-700 underline hover:text-blue-800">
                        <?= htmlspecialchars($enc['nome']) ?>
                      </a>
                    <?php else: ?>
                      <span class="font-semibold"><?= htmlspecialchars($enc['nome']) ?></span>
                    <?php endif; ?>
                    <p class="text-xs text-slate-500"><?= htmlspecialchars($enc['email']) ?></p>
                    <?php if ($enc['telefone'] !== ''): ?>
                      <p class="text-xs text-slate-500"><?= htmlspecialchars($enc['telefone']) ?></p>
                    <?php endif; ?>
                    <?php if ($enc['notas'] !== ''): ?>
                      <p class="mt-1 text-xs text-slate-600"><?= htmlspecialchars($enc['notas']) ?></p>
                    <?php endif; ?>
                  </td>

                  <td class="px-4 py-3 whitespace-pre-line text-slate-700"><?= htmlspecialchars($enc['artigos']) ?></td>

                  <td class="whitespace-nowrap px-4 py-3 text-right font-medium"><?= preco((float) $enc['total']) ?></td>

                  <td class="whitespace-nowrap px-4 py-3">
                    <form action="encomendas.php" method="post" class="flex items-center gap-2">
                      <input type="hidden" name="id" value="<?= (int) $enc['id'] ?>">
                      <select name="estado" aria-label="Estado da encomenda"
                              class="rounded border border-slate-300 bg-white px-2.5 py-1.5 text-sm">
                        <?php foreach (ESTADOS as $chave => $texto): ?>
                          <option value="<?= $chave ?>" <?= $enc['estado'] === $chave ? 'selected' : '' ?>>
                            <?= htmlspecialchars($texto) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit"
                              class="rounded bg-blue-700 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-800">
                        Guardar
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </main>
  </div>

</body>
</html>