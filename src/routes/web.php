<?php

use Illuminate\Support\Facades\Route;

//フォーム入力ページを表示する
use App\Http\Controllers\ContactController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*Route::get('/', function () {
    return view('welcome');
});*/

//フォーム入力ページを表示する
Route::get('/', [ContactController::class, 'index']);

//「送信ボタンクリック」⇒「confirmアクション」が実行されるようルーティング
Route::post('/contacts/confirm', [ContactController::class, 'confirm']);

//「(入力内容確認ページの)送信ボタンクリック」⇒「storeアクション」が実行されるようルーティング
Route::post('/contacts', [ContactController::class, 'store']);