<?php
// MotaPrints Admin · inc/produto-funcoes.php
// Funções partilhadas pelas páginas de criar e editar produtos.
// Uso:  require __DIR__ . '/inc/produto-funcoes.php';

// Os materiais que existem: código (guardado na base) => nome (mostrado)
const MATERIAIS = ['petg' => 'PETG', 'pla' => 'PLA', 'tpu' => 'TPU'];

// Comprimento de um texto em caracteres (usa mbstring se estiver ativa, senão strlen)
function comprimento(string $texto): int
{
    return function_exists('mb_strlen') ? mb_strlen($texto) : strlen($texto);
}

// Lê um campo de texto do formulário. Se não existir (ou não for texto), devolve ''.
function campoTexto(array $origem, string $nome): string
{
    $valor = $origem[$nome] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

// Converte o texto de um número em número; aceita vírgula ou ponto.
// Devolve null se não for um número válido.
function lerNumero(string $texto): ?float
{
    $numero = filter_var(str_replace(',', '.', $texto), FILTER_VALIDATE_FLOAT);
    return $numero === false ? null : $numero;
}

// "Preto, Branco ,, Azul" -> "Preto,Branco,Azul"
function limparCores(string $texto): string
{
    $lista = [];
    foreach (explode(',', $texto) as $cor) {
        $cor = trim($cor);
        if ($cor !== '') {
            $lista[] = $cor;
        }
    }
    return implode(',', $lista);
}

// Dados de um produto novo: tudo vazio
function dadosVazios(): array
{
    return [
        'nome'           => '',
        'codigo'         => '',
        'categoria_id'   => '',
        'preco'          => '',
        'materiais'      => [],
        'cores'          => '',
        'foto'           => '',
        'descricao'      => '',
        'personalizavel' => false,
    ];
}

// Lê todos os campos do formulário (já limpos) a partir de $_POST
function lerFormulario(array $post): array
{
    // Só ficam os materiais que existem (ignora valores inventados)
    $materiais = [];
    $marcados = $post['materiais'] ?? [];
    if (is_array($marcados)) {
        foreach (array_keys(MATERIAIS) as $codigo) {
            if (in_array($codigo, $marcados, true)) {
                $materiais[] = $codigo;
            }
        }
    }

    return [
        'nome'           => campoTexto($post, 'nome'),
        'codigo'         => campoTexto($post, 'codigo'),
        'categoria_id'   => campoTexto($post, 'categoria_id'),
        'preco'          => campoTexto($post, 'preco'),
        'materiais'      => $materiais,
        'cores'          => limparCores(campoTexto($post, 'cores')),
        'foto'           => campoTexto($post, 'foto'),
        'descricao'      => campoTexto($post, 'descricao'),
        'personalizavel' => isset($post['personalizavel']),
    ];
}

// Valida o produto NO SERVIDOR (o HTML pode ser contornado). Devolve a lista de erros:
// vazia = tudo certo; senão, campo => mensagem.
//   $comCodigo     : false ao editar (o código não se altera, por isso não se valida)
//   $idsCategorias : os ids de categorias que existem na base
function validarProduto(array $dados, bool $comCodigo, array $idsCategorias): array
{
    $erros = [];

    // --- Nome ---
    if ($dados['nome'] === '') {
        $erros['nome'] = 'Indique o nome.';
    } elseif (comprimento($dados['nome']) > 80) {
        $erros['nome'] = 'O nome tem no máximo 80 caracteres.';
    }

    // --- Código (usado nos endereços: produto.html?id=...) ---
    if ($comCodigo) {
        if ($dados['codigo'] === '') {
            $erros['codigo'] = 'Indique o código.';
        } elseif (strlen($dados['codigo']) > 40) {
            $erros['codigo'] = 'O código tem no máximo 40 caracteres.';
        } elseif (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $dados['codigo'])) {
            $erros['codigo'] = 'Use só letras minúsculas sem acentos, algarismos e hífenes (ex.: porta-chaves-nome).';
        }
    }

    // --- Categoria: tem de existir ---
    if (!ctype_digit($dados['categoria_id']) || !in_array((int) $dados['categoria_id'], $idsCategorias, true)) {
        $erros['categoria_id'] = 'Escolha uma categoria.';
    }

    // --- Preço ---
    $preco = lerNumero($dados['preco']);
    if ($preco === null || $preco < 0 || $preco > 10000) {
        $erros['preco'] = 'O preço é um número entre 0 e 10 000 (ex.: 4,50).';
    }

    // --- Materiais: pelo menos um ---
    if (count($dados['materiais']) === 0) {
        $erros['materiais'] = 'Escolha pelo menos um material.';
    }

    // --- Cores ---
    if ($dados['cores'] === '') {
        $erros['cores'] = 'Indique pelo menos uma cor.';
    } elseif (comprimento($dados['cores']) > 150) {
        $erros['cores'] = 'As cores têm no máximo 150 caracteres.';
    }

    // --- Foto: caminho dentro de img/ e o ficheiro tem de existir ---
    if ($dados['foto'] === '') {
        $erros['foto'] = 'Indique a foto.';
    } elseif (!preg_match('/^img\/[A-Za-z0-9_.\-]+\.(jpg|jpeg|png|webp)$/i', $dados['foto'])) {
        $erros['foto'] = 'Use o formato img/nome-do-ficheiro.jpg (jpg, jpeg, png ou webp).';
    } elseif (!file_exists(__DIR__ . '/../../' . $dados['foto'])) {
        $erros['foto'] = 'Esse ficheiro não existe na pasta img/ do site. Coloque lá a imagem primeiro.';
    }

    // --- Descrição ---
    if ($dados['descricao'] === '') {
        $erros['descricao'] = 'Indique a descrição.';
    } elseif (comprimento($dados['descricao']) > 300) {
        $erros['descricao'] = 'A descrição tem no máximo 300 caracteres.';
    }

    return $erros;
}

// ---------- Apoio ao HTML do formulário ----------

// Classes do campo: borda vermelha quando tem erro.
function classesCampo(bool $temErro): string
{
    $base = 'w-full rounded border px-3 py-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600';
    return $base . ($temErro ? ' border-red-500 bg-red-50' : ' border-slate-300 bg-white');
}

// Mensagem de erro de um campo (ou nada).
function erroCampo(array $erros, string $campo): string
{
    if (!isset($erros[$campo])) {
        return '';
    }
    return '<p id="erro-' . $campo . '" class="mt-1 text-sm text-red-700">' . htmlspecialchars($erros[$campo]) . '</p>';
}

// Atributos de acessibilidade quando o campo tem erro.
function ariaErro(array $erros, string $campo): string
{
    return isset($erros[$campo]) ? 'aria-invalid="true" aria-describedby="erro-' . $campo . '"' : '';
}
