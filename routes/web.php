<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\MathController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

// Route::redirect('/about', '/','302');

// Route ::get('/about', function () {
//     return redirect('/');

// });


// Route::redirect(
//     "/about", "/"
// );


Route::get("/", function(){
  
    $productUrl = route('product.view',['lang'=> 'en','id'=> 1]);
      return "hello";
});

//  Route::view('/about',  'about');



Route::get("/{lang}/product/{id}", function (string $lang, string $id) {
    return "Language: $lang, Product ID: $id";
})->name("product.view");


Route::controller(CarController::class)->group(function () {
 Route::get('/car','index');
 Route::get('/car','new');


});

Route::controller(MathController::class)->group(function () {
Route::get('/sum/{a}/{b}','sum');
Route::get('/sub/{a}/{b}','sub');


});









// Route::get('/products', [ProductController::class, 'index']);
// Route::get('/products/{id}', [ProductController::class, 'show']);
