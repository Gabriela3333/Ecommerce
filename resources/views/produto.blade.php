@extends('index')
@section('conteudo')
  <main class="page-hero">
    <div class="container page-panel product-grid">
      <div class="card"><img src="assets/img/product1.svg" alt="Tenis Urban"></div>
      <div>
        <span class="tag">{{$produto['categoria']}}</span>
        <h1>{{$produto['nome']}}</h1>
        <p>{{$produto['descricao']}}</p>
        <div class="price" data-price="{{$produto['preco']}}" data-unit-price="289.9"></div>
        <p class="small">{{$produto['pagamento']}}</p>

        <div class="list">
          <label>Cor<select><option>Branco</option><option>Preto</option><option>Areia</option></select></label>
          <label>Tipo<select><option>plus</option><option>pro</option><option>pro max</option><option></option><option></option></select></label>
          <label>Quantidade<input id="qty" type="number" min="1" value="1" /></label>
        </div>

        <div class="cta-row">
          <a class="btn btn-primary" href="carrinho">Adicionar ao carrinho</a>
          <a class="btn btn-light" href="checkout">Comprar agora</a>
        </div>

        <div class="summary" style="margin-top:22px;position:static">
          <div class="summary-row"><strong>Total estimado</strong><strong data-product-total></strong></div>
          <div class="summary-row"><span>Disponibilidade</span><span class="badge">Em estoque</span></div>
          <div class="summary-row"><span>SKU</span><span>NS-URBAN-001</span></div>
        </div>
      </div>
    </div>
  </main>
  @endsection