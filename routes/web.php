<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Owner\ProductController as OwnerProductController;
use App\Http\Controllers\Owner\OrderController as OwnerOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('cart', [CartController::class, 'index'])->name('cart.index');
Route::get('add-to-cart/{id}', [CartController::class, 'add'])->name('cart.add');
Route::patch('update-cart', [CartController::class, 'update'])->name('cart.update');
Route::delete('remove-from-cart', [CartController::class, 'remove'])->name('cart.remove');

Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $stats = [];
        if ($user->isAdmin()) {
            $stats = [
                'total_umkm' => \App\Models\Umkm::count(),
                'pending_umkm' => \App\Models\Umkm::where('status', 'pending')->count(),
                'total_products' => \App\Models\Product::count(),
                'total_orders' => \App\Models\Order::count(),
            ];
        } elseif ($user->isOwner()) {
            $umkm = $user->umkm;
            $stats = [
                'total_products' => $umkm ? $umkm->products()->count() : 0,
                'total_orders' => $umkm ? \App\Models\Order::whereHas('items.product', function($q) use ($umkm) {
                    $q->where('umkm_id', $umkm->id);
                })->count() : 0,
                'total_revenue' => $umkm ? \App\Models\OrderItem::whereHas('product', function($q) use ($umkm) {
                    $q->where('umkm_id', $umkm->id);
                })->sum(\DB::raw('price * quantity')) : 0,
            ];
        }
        return view('dashboard', compact('stats'));
    })->name('dashboard');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('umkms', [AdminUmkmController::class, 'index'])->name('umkms.index');
        Route::patch('umkms/{umkm}/approve', [AdminUmkmController::class, 'approve'])->name('umkms.approve');
        Route::patch('umkms/{umkm}/reject', [AdminUmkmController::class, 'reject'])->name('umkms.reject');
        
        Route::resource('categories', AdminCategoryController::class)->only(['index', 'store', 'destroy']);
    });

    // Owner Routes
    Route::prefix('owner')->name('owner.')->group(function () {
        Route::resource('products', OwnerProductController::class);
        Route::get('orders', [OwnerOrderController::class, 'index'])->name('orders.index');
        Route::patch('orders/{order}/status', [OwnerOrderController::class, 'updateStatus'])->name('orders.update-status');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
