
-- três tabelas: 
--   categorias - motas, carros, porta-chaves
--   produtos   - os artigos do catálogo
--   encomendas
--
-- cada produto pertence a 1 categoria (relação 1:N).
-- a FOREIGN KEY garante que essa categoria existe.

-- apagar primeiro a tabela que depende da outra
DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS encomendas;

CREATE TABLE categorias (
  id      INTEGER PRIMARY KEY AUTOINCREMENT,
  codigo  TEXT NOT NULL UNIQUE,   -- usado nos endereços e filtros: catalogo.php?categoria=motas
  nome    TEXT NOT NULL
);

CREATE TABLE produtos (
  id             INTEGER PRIMARY KEY AUTOINCREMENT,
  codigo         TEXT    NOT NULL UNIQUE,   -- usado nos endereços: produto.php?id=porta-chaves-nome
  nome           TEXT    NOT NULL,
  categoria_id   INTEGER NOT NULL REFERENCES categorias(id),
  preco          REAL    NOT NULL CHECK (preco >= 0),
  materiais      TEXT    NOT NULL,          -- lista separada por vírgulas: 'petg' ou 'petg,pla'
  cores          TEXT    NOT NULL,          -- lista separada por vírgulas: 'Preto,Branco,Azul'
  foto           TEXT    NOT NULL,          -- caminho a partir da raiz: img/porta_chaves_nome.jpg
  descricao      TEXT    NOT NULL,
  personalizavel INTEGER NOT NULL DEFAULT 0 CHECK (personalizavel IN (0, 1)),  -- 1 = o cliente escreve um nome ou texto
  criado_em      TEXT    NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE encomendas (
  id        INTEGER PRIMARY KEY AUTOINCREMENT,
  nome      TEXT    NOT NULL,
  email     TEXT    NOT NULL,
  telefone  TEXT    NOT NULL DEFAULT '',
  notas     TEXT    NOT NULL DEFAULT '',
  artigos   TEXT    NOT NULL,
  total     REAL    NOT NULL CHECK (total >= 0),
  ficheiro  TEXT    NOT NULL DEFAULT '',
  estado    TEXT    NOT NULL DEFAULT 'pendente' CHECK (estado IN ('pendente', 'em_processo', 'feita')),
  criado_em TEXT    NOT NULL DEFAULT (datetime('now'))
);
