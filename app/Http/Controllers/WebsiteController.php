<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;

class WebsiteController extends Controller
{
    public function home(){
        $produtos = [
            [
                'nome' => 'Iphone',
                'preco' => '5000.00',
                'categoria' => 'Tecnologia',
                'estrelas' => '0.5 estrelas',
                'pagamento' => '184x com juros',
                'Imagem'=> 'assets/img/product1.svg'
            ],
            [   
                'nome' => 'Samsung',
                'preco' => '3000.00',
                'categoria' => 'Tecnologia',
                'estrelas' => '2.5 estrelas',
                'pagamento' => '18x com juros',
                'Imagem'=> 'assets/img/product1.svg'
            ],
            [
                'nome' => 'Playstation',
                'preco' => '2000.00',
                'categoria' => 'Videogame',
                'estrelas' => '4.0 estrelas',
                'pagamento' => '84x sem juros',
                'Imagem'=> "assets/img/product4.svg" 
            ],
            [
                'nome' => 'Nintendo',
                'preco' => '1500.00',
                'categoria' => 'Videogame',
                'estrelas' => '4.5 estrelas',
                'pagamento' => '22x com juros',
                'Imagem'=> 'assets/img/product1.svg'
            ]
        ];
        return view('home',compact('produtos'));
    }
    public function produto(){
            $produto = [
            
                'nome' => 'Iphone',
                'preco' => '5000.00',
                'categoria' => 'Tecnologia',
                'estrelas' => '0.5 estrelas',
                'descricao' => 'Celular de qualidade duvidosa mas com fé que funciona de verdade, pode confiar',
                'pagamento' => 'Aceitamos todo tipo de pagamento, até sua alma... Mas não temos frete grátis de jeito nenhum',
                'Imagem'=> 'assets/img/product1.svg'
            
        ];

         return view('produto',compact('produto'));
    }
    public function carrinho(){
        $itens = [
            [
                'nome' => 'Iphone',
                'preco' => '5000.00',
                'cor' => 'branco',
                'Imagem'=> 'assets/img/product1.svg',
                'frete' => 'R$20.00',
                'desconto' => 'Sem desconto'
            ],
            [   
                'nome' => 'Samsung',
                'preco' => '3000.00',
                'cor' => 'verde',
                'Imagem'=> 'assets/img/product1.svg',
                'frete' => 'R$20.00',
                'desconto' => 'Sem desconto'
            ],
        ];
  
        $subtotal = 0;
        foreach($itens  as $item){
            $subtotal = $subtotal+$item['preco'];
        }

        $frete = 'R$20.00';
        $desconto = 'Sem desconto';

        return view('carrinho',compact('itens','subtotal','frete','desconto'));
    }
    public function catalogo(){
        $coisas = [
            [
                'nome' => 'Iphone',
                'preco' => '5000.00',
                'categoria' => 'Tecnologia',
                'estrelas' => '0.5 estrelas',
                'meta' => 'Entregamos',
                'Imagem'=> 'assets/img/product1.svg'
            ],
            [   
                'nome' => 'Samsung',
                'preco' => '3000.00',
                'categoria' => 'Tecnologia',
                'estrelas' => '2.5 estrelas',
                'meta' => 'Busque na loja',
                'Imagem'=> "assets/img/product2.svg"
            ],
            [
                'nome' => 'Playstation',
                'preco' => '2000.00',
                'categoria' => 'Videogame',
                'estrelas' => '4.0 estrelas',
                'meta' => 'Busque na loja',
                'Imagem'=> 'assets/img/product1.svg'
            ],
            [
                'nome' => 'Nintendo',
                'preco' => '1500.00',
                'categoria' => 'Videogame',
                'estrelas' => '4.5 estrelas',
                'meta' => 'Pronta Entrega',
                'Imagem'=> "assets/img/product3.svg"
            ]
        ];
        return view('catalogo',compact('coisas'));
    }
    public function checkout(){
          $itens = [
            [
                'nome' => 'Iphone',
                'preco' => '5000.00',
                'cor' => 'branco',
                'Imagem'=> 'assets/img/product1.svg',
                'frete' => 'R$20.00',
                'desconto' => '0.00'
            ],
            [   
                'nome' => 'Samsung',
                'preco' => '3000.00',
                'cor' => 'verde',
                'Imagem'=> 'assets/img/product1.svg',
                'frete' => 'R$20.00',
                'desconto' => '0.00'
            ],
        ];
  
        $subtotal = 0;
        foreach($itens  as $item){
            $subtotal = $subtotal+$item['preco'];
        }
            $valores = $subtotal;
        $desconto = 0;
        foreach($itens as $item){
            $desconto = $desconto+$item['desconto'];
        }
            
        return view('checkout',compact('valores','itens','desconto','subtotal'));
    }
    public function contato(){
        return view('contato');
    }
}