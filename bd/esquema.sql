-- MotaPrints · Estrutura da base de dados (SQLite)
--
-- Duas tabelas:
--   categorias → motas, carros, porta-chaves
--   produtos   → os artigos do catálogo
--
-- Cada produto pertence a UMA categoria (relação 1:N).
-- A FOREIGN KEY garante que essa categoria existe.

-- Apagar primeiro a tabela que depende da outra
DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS categorias;

CREATE TABLE categorias (
  id      INTEGER PRIMARY KEY AUTOINCREMENT,
  codigo  TEXT NOT NULL UNIQUE,   -- usado nos endereços e filtros: catalogo.html?categoria=motas
  nome    TEXT NOT NULL
);

CREATE TABLE produtos (
  id             INTEGER PRIMARY KEY AUTOINCREMENT,
  codigo         TEXT    NOT NULL UNIQUE,   -- usado nos endereços: produto.html?id=porta-chaves-nome
  nome           TEXT    NOT NULL,
  categoria_id   INTEGER NOT NULL REFERENCES categorias(id),
  preco          REAL    NOT NULL CHECK (preco >= 0),
  materiais      TEXT    NOT NULL,          -- lista separada por vírgulas: 'petg' ou 'petg,pla'
  cores          TEXT    NOT NULL,          -- lista separada por vírgulas: 'Preto,Branco,Azul'
  foto           TEXT    NOT NULL,          -- caminho a partir da raiz do site: img/porta_chaves_nome.jpg
  descricao      TEXT    NOT NULL,
  personalizavel INTEGER NOT NULL DEFAULT 0 CHECK (personalizavel IN (0, 1)),  -- 1 = o cliente escreve um nome ou texto
  criado_em      TEXT    NOT NULL DEFAULT (datetime('now'))
);
