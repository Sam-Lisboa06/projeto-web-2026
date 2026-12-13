-- MotaPrints · Dados iniciais
-- Os mesmos produtos de js/produtos.js e do catalogo.html.
-- EXEMPLOS: confirmar descrições, cores e preços com a MotaPrints.

-- Categorias
INSERT INTO categorias (id, codigo, nome) VALUES
  (1, 'motas',        'Peças para motas'),
  (2, 'carros',       'Peças para carros'),
  (3, 'porta-chaves', 'Porta-chaves');

-- Produtos
INSERT INTO produtos (id, codigo, nome, categoria_id, preco, materiais, cores, foto, descricao, personalizavel) VALUES
  (1, 'tampa-motor',          'Tampa de motor personalizada',    1, 60.00, 'petg', 'Preto,Branco,Azul,Vermelho',
      'img/tampa_de_motor_personalizada.jpeg',
      'Tampa de motor para mota impressa em 3D, com o desenho e as cores que escolheres.', 0),
  (2, 'tampa-valvula-escape', 'Tampa de válvula de escape',      1,  8.00, 'tpu',  'Preto,Branco,Azul,Vermelho',
      'img/tampa-valvula-dtr-preta.jpg',
      'Tampa para a válvula de escape da mota, impressa em 3D em TPU, em preto ou na cor que preferires.', 0),
  (3, 'tampa-autolube',       'Tampa de autolube',               1,  8.50, 'tpu',  'Preto,Branco,Azul,Vermelho',
      'img/tampa-autolube-dtr-preta.jpg',
      'Tampa de autolube para mota, impressa em 3D em TPU, em preto ou na cor que preferires.', 0),
  (4, 'suporte-telemovel',    'Suporte de telemóvel para carro', 2,  9.90, 'petg', 'Preto,Cinzento,Branco',
      'img/suporte_telemovel_carro.jpg',
      'Suporte de telemóvel para a ventilação do carro, impresso em 3D.', 0),
  (5, 'porta-chaves-nome',    'Porta-chaves com nome',           3,  4.50, 'pla',  'Azul,Preto,Branco,Vermelho',
      'img/porta_chaves_nome.jpg',
      'Porta-chaves impresso em 3D com o nome que escolheres. Indica a cor e o texto.', 1),
  (6, 'porta-chaves-clube',   'Porta-chaves de clube',           3,  5.50, 'tpu',  'Vermelho (Benfica),Azul (Porto),Verde (Sporting)',
      'img/porta_chaves_clube.jpg',
      'Porta-chaves com o emblema do teu clube, impresso em 3D com as cores do clube.', 0);
