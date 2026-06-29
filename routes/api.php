<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FwiProductApiController;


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

Route::middleware('auth:api')->get('/user', 'Api\AuthenticatedUserController');
Route::post('/epaymaker-payment-status', 'FrontendController@epaymaker_payment_status');

Route::get('/vpos-product', 'VposController@all_products');
Route::get('/vpos-product/{id}', 'VposController@get_products');
Route::get('/vpos-product-all-info/{id}', 'VposController@get_products_all_info');

Route::get('/v1/categories', 'VposController@categories');
Route::get('/v1/category/{id}/products', 'VposController@category_products');

Route::get('/v1/products', 'VposController@all_products');
Route::get('/v1/products/{id}', 'VposController@get_products');
Route::get('/v1/products-details/{id}', 'VposController@get_products_all_info');


Route::get('/fwi-products', [FwiProductApiController::class, 'index']);
Route::get('/fwi-products/{id}', [FwiProductApiController::class, 'show']);
