<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminProdutosController;

Route::get('/','App\Http\Controllers\WebsiteController@home');
Route::get('/catalogo', 'App\Http\Controllers\WebsiteController@catalogo');
Route::get('/checkout', 'App\Http\Controllers\WebsiteController@checkout');
Route::get('/produto','App\Http\Controllers\WebsiteController@produto');
Route::get('/contato', 'App\Http\Controllers\WebsiteController@contato');
Route::get('/carrinho', 'App\Http\Controllers\WebsiteController@carrinho');
Route::get('/home', 'App\Http\Controllers\WebsiteController@home');
Route::get('/meucarrinho', 'App\Http\Controllers\WebsiteController@carrinho');
Route::get('/continuar', 'App\Http\Controllers\WebsiteController@checkout');
Route::get('/finalizarcompra', 'App\Http\Controllers\WebsiteController@checkout');

Route::prefix('/admin')->group(function (){
    Route::get('/', function () {
        return view('admin.home');
    });


    Route::get('/produtos', [AdminProdutosController::class, 'index']);
 
    Route::get('/pedidos', function () {
        return view('admin.pedidos');
    });

    Route::get('/clientes', function () {
        return view('admin.clientes');
    });

    Route::get('/configuracoes', function () {
        return view('admin.configuracoes');
    });

});