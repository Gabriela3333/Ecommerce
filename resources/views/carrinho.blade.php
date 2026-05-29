@extends('index')
@section('conteudo')
  <main class="page-hero">
    <div class="container cart-grid">
      <section class="page-panel">
        
      <h2>Seu carrinho</h2>
        @foreach ($itens as $item)
        <div class="list">
          <div class="line-item">
            <img src="assets/img/product1.svg" alt="">
            <div>
              <strong>{{$item['nome']}}</strong>
              <p class="small">{{$item['cor']}}</p>
              <div class="price" data-price="{{$item['preco']}}"></div>
            </div>
          </div>
          @endforeach
        </section>
      
      <aside class="summary">
        <h3>Resumo do pedido</h3>
        <div class="summary-row"><span>Subtotal</span><strong>{{$subtotal}}</strong></div>
        <div class="summary-row"><span>Frete</span><strong>{{$frete}}</strong></div>
        <div class="summary-row"><span>Desconto</span><strong>{{$desconto}}</strong></div>
        <div class="summary-row"><span>Total</span><strong>{{$subtotal}}</strong></div>
        <div class="cta-row">
          <a class="btn btn-primary" href="/checkout">Continuar</a>
          <a class="btn btn-light" href="/catalogo">Adicionar mais</a>
        </div>
      </aside>
      
    </div>
  </main>

  @endsection