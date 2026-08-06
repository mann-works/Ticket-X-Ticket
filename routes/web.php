<?php

use App\Models\Advertisement;
use PhpParser\Node\Expr\FuncCall;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\EventShowController;
use App\Http\Controllers\SwitchRoleController;
use App\Http\Controllers\AdvertisementController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', function () {
//     return view('home');
// });

Route::get('/', HomeController::class)->name('home');


Route::get('/about', function () {
    return view('about');
});

Route::get('/discovery', DiscoveryController::class)->name('explore');

Route::get('/e/{id}', EventShowController::class)->name('eventDetail');

// Route::get('/e/{events:slug}', function () {
//     return view('');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])
    ->name('dashboard');
// Route::post('/payment', [CheckoutController::class, 'process'])->name("checkout.payment");
Route::middleware('auth')->group(function () {
    Route::middleware('role:admin')->group(function () {
        Route::resource('/categories', CategoryController::class);
        Route::resource('/advertisement', AdvertisementController::class);
    });
    Route::middleware('role:organizer|admin')->group(function () {
        Route::resource('/events', EventController::class);
    });
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'roles'])->name('profile.roles');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/switch-role/{role}', SwitchRoleController::class)->name('switch.role');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name("checkout-process");
    Route::get('/checkout/{transaction}', [CheckoutController::class, 'checkout'])->name("checkout");
    Route::get('/checkout/success/{transaction}', [CheckoutController::class, 'success'])->name("checkout-success");
    Route::resource('/tickets', TicketController::class);
});

require __DIR__ . '/auth.php';
