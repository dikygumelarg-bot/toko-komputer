<?php

use App\Http\Controllers\ChekoutController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UserController;
use App\Models\Products;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Volt::route('/', 'pages.auth.register')
    ->middleware('guest')
    ->name('register');

// use App\Livewire\Products\Index;

// Route::middleware(['auth'])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');

//     Route::get('/products', Index::class)->name('products.index');
// });


// route kelola products

// Route::get('/products', [ProductsController::class, 'dashboard'])->name('products');

// Route::post('/dashboard', [ProductsController::class, 'store'])->name('dashboard.store');

// Route::delete('/dashboard/{id}', [ProductsController::class, 'destroy'])->name('dashboard.delete');

// Route::post('/dashboard/{id}/edit', [ProductsController::class, 'update'])->name('dashboard.update');


// Route::get('/dashboard', function(){
// return view('dashboard');

// })->middleware(['auth'])->name('dashboard');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'role:admin'])->name('dashboard');

Route::get('/users', function () {
    return view('index');
})->middleware(['auth', 'role:admin,user'])->name('users');
        
// Route::get('/users', function(){
// return view('index');

// })->middleware(['auth', 'user']);      
       
// Route::get('/dashboard/{id}/edit', [ProductsController::class, 'edit'])->name('dashboard.edit');


Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

    Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');

require __DIR__.'/auth.php';
//route index
Route::get('/users', [UserController::class, 'index'])->middleware(['auth'])->name('users.index');

// Route::get('/users', [UserController::class, 'show'])->name('user.show');

// route kelola user

//route products

Route::resource('products', ProductsController::class);



// route chekout

Route::resource('chekout', ChekoutController::class);
