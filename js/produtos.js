// Lista de produtos da MotaPrints.
// É usada pela página produto.html (lê o id do endereço: produto.html?id=porta-chaves-nome).
// EXEMPLOS: confirma descrições, cores e preços com a MotaPrints.
// Mais tarde, esta lista passa a vir da base de dados (PHP).

const produtos = [
  {
    id: 'tampa-motor',
    nome: 'Tampa de motor personalizada',
    categoria: 'motas',
    preco: 60,
    materiais: ['petg'],
    cores: ['Preto', 'Branco', 'Azul', 'Vermelho'],
    foto: 'img/tampa_de_motor_personalizada.jpeg',
    descricao: 'Tampa de motor para mota impressa em 3D, com o desenho e as cores que escolheres.',
    personalizavel: false,
  },
  {
    id: 'tampa-valvula-escape',
    nome: 'Tampa de válvula de escape',
    categoria: 'motas',
    preco: 8,
    materiais: ['tpu'],
    cores: ['Preto', 'Branco', 'Azul', 'Vermelho'],
    foto: 'img/tampa-valvula-dtr-preta.jpg',
    descricao: 'Tampa para a válvula de escape da mota, impressa em 3D em TPU, em preto ou na cor que preferires.',
    personalizavel: false,
  },
  {
    id: 'tampa-autolube',
    nome: 'Tampa de autolube',
    categoria: 'motas',
    preco: 8.5,
    materiais: ['tpu'],
    cores: ['Preto', 'Branco', 'Azul', 'Vermelho'],
    foto: 'img/tampa-autolube-dtr-preta.jpg',
    descricao: 'Tampa de autolube para mota, impressa em 3D em TPU, em preto ou na cor que preferires.',
    personalizavel: false,
  },
  {
    id: 'suporte-telemovel',
    nome: 'Suporte de telemóvel para carro',
    categoria: 'carros',
    preco: 9.9,
    materiais: ['petg'],
    cores: ['Preto', 'Cinzento', 'Branco'],
    foto: 'img/suporte_telemovel_carro.jpg',
    descricao: 'Suporte de telemóvel para a ventilação do carro, impresso em 3D.',
    personalizavel: false,
  },
  {
    id: 'porta-chaves-nome',
    nome: 'Porta-chaves com nome',
    categoria: 'porta-chaves',
    preco: 4.5,
    materiais: ['pla'],
    cores: ['Azul', 'Preto', 'Branco', 'Vermelho'],
    foto: 'img/porta_chaves_nome.jpg',
    descricao: 'Porta-chaves impresso em 3D com o nome que escolheres. Indica a cor e o texto.',
    personalizavel: true,
  },
  {
    id: 'porta-chaves-clube',
    nome: 'Porta-chaves de clube',
    categoria: 'porta-chaves',
    preco: 5.5,
    materiais: ['tpu'],
    cores: ['Vermelho (Benfica)', 'Azul (Porto)', 'Verde (Sporting)'],
    foto: 'img/porta_chaves_clube.jpg',
    descricao: 'Porta-chaves com o emblema do teu clube, impresso em 3D com as cores do clube.',
    personalizavel: false,
  },
];

// 4.5 -> "4,50 €"
function precoEmTexto(valor) {
  return valor.toFixed(2).replace('.', ',') + ' €';
}
