<?php

use App\Http\Controllers\ChekoutController;
use App\Http\Controllers\ProductsController;

use App\Http\Controllers\UserController;
use App\Models\Products;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Route;

// use App\Livewire\Products\Index;

// Route::middleware(['auth'])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');

//     Route::get('/products', Index::class)->name('products.index');
// });
Route::get('/', function(){
    return view('welcome');
});

// route kelola products

// Route::get('/products', [ProductsController::class, 'dashboard'])->name('products');

// Route::post('/dashboard', [ProductsController::class, 'store'])->name('dashboard.store');

// Route::delete('/dashboard/{id}', [ProductsController::class, 'destroy'])->name('dashboard.delete');

// Route::post('/dashboard/{id}/edit', [ProductsController::class, 'update'])->name('dashboard.update');


Route::get('/dashboard', function(){
return view('dashboard');

})->middleware(['auth', 'admin'])->name('dashboard');;
        
        
       
// Route::get('/dashboard/{id}/edit', [ProductsController::class, 'edit'])->name('dashboard.edit');


Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
//route index
Route::get('/users', [UserController::class, 'index'])->middleware(['auth'])->name('users.index');

// Route::get('/users', [UserController::class, 'show'])->name('user.show');

// route kelola user

//route products

Route::resource('products', ProductsController::class);



// route chekout

Route::resource('chekout', ChekoutController::class);
