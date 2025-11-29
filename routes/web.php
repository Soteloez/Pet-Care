<?php

use Illuminate\Support\Facades\Route;

// ---------------------
// CONTROLADORES GENERALES
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

// ---------------------
// CONTROLADORES USER
use App\Http\Controllers\User\PetController as UserPetController;
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\VaccineReminderController; // VACUNAS

// ⭐ FAVORITOS
use App\Http\Controllers\FavoriteController;

// ---------------------
// CATALOGO & CARRITO
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CartController;

// ---------------------
// CONTROLADORES ADMIN
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\PetController as AdminPetController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;


/*
|--------------------------------------------------------------------------
| RUTAS DE AUTENTICACIÓN
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| CATALOGO & CARRITO (PÚBLICO)
|--------------------------------------------------------------------------
*/

Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog');

Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');


/*
|--------------------------------------------------------------------------
| RUTAS DE USUARIO AUTENTICADO
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // PERFIL (dashboard + edición)
    Route::get('/perfil', [ProfileController::class, 'show'])->name('profile');
    Route::get('/perfil/editar', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/perfil/actualizar', [ProfileController::class, 'update'])->name('profile.update');

    // Mascotas (CRUD completo)
    Route::resource('my-pets', UserPetController::class);

    // ⭐ RECORDATORIOS DE VACUNAS
    Route::get('/vaccine-reminders', function () {
        return redirect()->route('my-pets.index');
    })->name('vaccine-reminders.index');

    Route::post('/vaccine-reminders', [VaccineReminderController::class, 'store'])
        ->name('vaccine-reminders.store');

    Route::post('/vaccine-reminders/{reminder}/complete', [VaccineReminderController::class, 'complete'])
        ->name('vaccine-reminders.complete');

    // ⭐ FAVORITOS (corazones)
    Route::post('/favoritos/toggle', [FavoriteController::class, 'toggle'])
        ->name('favorites.toggle');

    Route::get('/favoritos', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    // Checkout — dirección, pago y confirmación
    Route::get('/checkout/address', [UserOrderController::class, 'address'])->name('checkout.address');
    Route::post('/checkout/address', [UserOrderController::class, 'storeAddress'])->name('checkout.address.store');

    Route::get('/checkout/payment', [UserOrderController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/payment', [UserOrderController::class, 'confirm'])->name('checkout.confirm');

    // Crear pedido directamente (si lo usas)
    Route::post('/checkout', [UserOrderController::class, 'store'])->name('checkout');

    // Listado de pedidos del usuario
    Route::get('/orders', [UserOrderController::class, 'index'])->name('orders.index');
});


/*
|--------------------------------------------------------------------------
| RUTAS DEL ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');

    // CRUD
    Route::resource('products', AdminProductController::class);
    Route::resource('pets', AdminPetController::class);

    // Pedidos del admin
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
});


/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
