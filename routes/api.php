<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('vendas', 'App\Http\Controllers\API\vendascontroller@index');
Route::get('vendas/{vendas}', 'App\Http\Controllers\API\vendascontroller@show');
Route::post('vendas', 'App\Http\Controllers\API\vendascontroller@store');
Route::put('vendas/{vendas}', 'App\Http\Controllers\API\vendascontroller@update');
Route::delete('vendas/{vendas}', 'App\Http\Controllers\API\vendascontroller@destroy');
