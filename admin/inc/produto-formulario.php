<?php
// MotaPrints Admin · inc/produto-formulario.php
// O formulário do produto, partilhado por produto-novo.php e produto-editar.php.
//
// Quem o inclui tem de definir, antes do require:
//   $dados           os valores dos campos (array de dadosVazios() / lerFormulario())
//   $erros           os erros por campo (array)
//   $categorias      lista de categorias (id, nome)
//   $acaoForm        o endereço para onde o formulário envia
//   $textoBotao      o texto do botão de gravar
//   $codigoEditavel  true ao criar; false ao editar (o código fixa-se)
?>
<form action="<?= htmlspecialchars($acaoForm) ?>" method="post"
      class="mt-6 flex flex-col gap-6 rounded-lg border border-slate-200 bg-white p-4 sm:p-6">

  <fieldset class="flex flex-col gap-4">
    <legend class="mb-2 text-lg font-bold">Identificação</legend>

    <div>
      <label for="nome" class="mb-1 block text-sm font-medium">Nome</label>
      <input type="text" id="nome" name="nome" required maxlength="80"
             value="<?= htmlspecialchars($dados['nome']) ?>"
             class="<?= classesCampo(isset($erros['nome'])) ?>" <?= ariaErro($erros, 'nome') ?>>
      <?= erroCampo($erros, 'nome') ?>
    </div>

    <div>
      <?php if ($codigoEditavel): ?>
        <label for="codigo" class="mb-1 block text-sm font-medium">Código</label>
        <input type="text" id="codigo" name="codigo" required maxlength="40"
               pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="porta-chaves-nome"
               value="<?= htmlspecialchars($dados['codigo']) ?>"
               class="font-mono <?= classesCampo(isset($erros['codigo'])) ?>" <?= ariaErro($erros, 'codigo') ?>>
        <p class="mt-1 text-xs text-slate-500">Usado nos endereços. Só letras minúsculas sem acentos, algarismos e hífenes. Depois de criado, não se altera.</p>
        <?= erroCampo($erros, 'codigo') ?>
      <?php else: ?>
        <span class="mb-1 block text-sm font-medium">Código</span>
        <p class="rounded border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-slate-600"><?= htmlspecialchars($dados['codigo']) ?></p>
        <p class="mt-1 text-xs text-slate-500">O código não se altera, porque faz parte dos endereços e do carrinho.</p>
      <?php endif; ?>
    </div>

    <div>
      <label for="categoria_id" class="mb-1 block text-sm font-medium">Categoria</label>
      <select id="categoria_id" name="categoria_id" required
              class="<?= classesCampo(isset($erros['categoria_id'])) ?>" <?= ariaErro($erros, 'categoria_id') ?>>
        <option value="">Escolha uma categoria</option>
        <?php foreach ($categorias as $categoria): ?>
          <option value="<?= (int) $categoria['id'] ?>"
                  <?= (string) $categoria['id'] === $dados['categoria_id'] ? 'selected' : '' ?>><?= htmlspecialchars($categoria['nome']) ?></option>
        <?php endforeach; ?>
      </select>
      <?= erroCampo($erros, 'categoria_id') ?>
    </div>

    <div>
      <label for="descricao" class="mb-1 block text-sm font-medium">Descrição</label>
      <textarea id="descricao" name="descricao" required rows="4" maxlength="300"
                class="<?= classesCampo(isset($erros['descricao'])) ?>" <?= ariaErro($erros, 'descricao') ?>><?= htmlspecialchars($dados['descricao']) ?></textarea>
      <?= erroCampo($erros, 'descricao') ?>
    </div>
  </fieldset>

  <fieldset class="flex flex-col gap-4">
    <legend class="mb-2 text-lg font-bold">Venda</legend>

    <div class="sm:w-48">
      <label for="preco" class="mb-1 block text-sm font-medium">Preço (€)</label>
      <input type="text" inputmode="decimal" id="preco" name="preco" required
             pattern="[0-9]+([.,][0-9]{1,2})?" placeholder="4,50"
             value="<?= htmlspecialchars($dados['preco']) ?>"
             class="<?= classesCampo(isset($erros['preco'])) ?>" <?= ariaErro($erros, 'preco') ?>>
      <?= erroCampo($erros, 'preco') ?>
    </div>

    <div>
      <span class="mb-1 block text-sm font-medium">Materiais</span>
      <div class="flex flex-wrap gap-x-6 gap-y-2">
        <?php foreach (MATERIAIS as $codigoMaterial => $nomeMaterial): ?>
          <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="materiais[]" value="<?= $codigoMaterial ?>"
                   <?= in_array($codigoMaterial, $dados['materiais'], true) ? 'checked' : '' ?>
                   class="h-4 w-4 rounded border-slate-300 accent-blue-700">
            <?= $nomeMaterial ?>
          </label>
        <?php endforeach; ?>
      </div>
      <?= erroCampo($erros, 'materiais') ?>
    </div>

    <div>
      <label for="cores" class="mb-1 block text-sm font-medium">Cores</label>
      <input type="text" id="cores" name="cores" required maxlength="150"
             placeholder="Preto, Branco, Azul"
             value="<?= htmlspecialchars(str_replace(',', ', ', $dados['cores'])) ?>"
             class="<?= classesCampo(isset($erros['cores'])) ?>" <?= ariaErro($erros, 'cores') ?>>
      <p class="mt-1 text-xs text-slate-500">Separadas por vírgulas.</p>
      <?= erroCampo($erros, 'cores') ?>
    </div>

    <label class="flex items-start gap-2 text-sm">
      <input type="checkbox" name="personalizavel" value="1"
             <?= $dados['personalizavel'] ? 'checked' : '' ?>
             class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-blue-700">
      <span>O cliente escreve um nome ou texto (por exemplo, o porta-chaves com nome).</span>
    </label>
  </fieldset>

  <fieldset class="flex flex-col gap-4">
    <legend class="mb-2 text-lg font-bold">Foto</legend>
    <div>
      <label for="foto" class="mb-1 block text-sm font-medium">Caminho da foto</label>
      <input type="text" id="foto" name="foto" required maxlength="100"
             placeholder="img/porta_chaves_nome.jpg"
             value="<?= htmlspecialchars($dados['foto']) ?>"
             class="font-mono <?= classesCampo(isset($erros['foto'])) ?>" <?= ariaErro($erros, 'foto') ?>>
      <p class="mt-1 text-xs text-slate-500">A imagem tem de estar já na pasta img/ do site.</p>
      <?= erroCampo($erros, 'foto') ?>
    </div>
  </fieldset>

  <div class="flex items-center gap-4">
    <button type="submit"
            class="rounded bg-blue-700 px-4 py-2 font-medium text-white hover:bg-blue-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
      <?= htmlspecialchars($textoBotao) ?>
    </button>
    <a href="produtos.php" class="text-sm text-slate-600 hover:underline">Cancelar</a>
  </div>
</form>
