<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LensLabController;
use App\Http\Controllers\SendEmailController; 
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [LensLabController::class, 'index']);
Route::get('/catalog', [LensLabController::class, 'catalog'])->name('catalog');
Route::get('/about', [LensLabController::class, 'about'])->name('about');

/*
|--------------------------------------------------------------------------
| Auth Routes (Dashboard)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect('/catalog');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE ROUTES - Hanya untuk User yang Login (middleware: auth)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Route Profile (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Route Profile Custom (Tambahan)
    Route::get('/profile/view', function () {
        return view('profile.view', [
            'title' => 'My Profile - LensLab',
            'user' => auth()->user()
        ]);
    })->name('profile.view');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES - Hanya untuk Admin (middleware: auth + isAdmin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'isAdmin'])->group(function () {
    
    // Admin Dashboard
    Route::get('/admin', function () {
        return view('admin.dashboard', [
            'title' => 'Admin Dashboard - LensLab'
        ]);
    })->name('admin.dashboard');
    
    // Admin - Manage Items
    Route::get('/admin/items', function () {
        $items = \App\Models\Item::orderBy('created_at', 'desc')->get();
        return view('admin.items', [
            'title' => 'Manage Items - Admin',
            'items' => $items
        ]);
    })->name('admin.items');
    
    // Admin - Manage Users
    Route::get('/admin/users', function () {
        $users = \App\Models\User::orderBy('created_at', 'desc')->get();
        return view('admin.users', [
            'title' => 'Manage Users - Admin',
            'users' => $users
        ]);
    })->name('admin.users');
    
    // Admin - Statistics
    Route::get('/admin/statistics', function () {
        $totalItems = \App\Models\Item::count();
        $totalUsers = \App\Models\User::count();
        $totalStock = \App\Models\Item::sum('stock');
        $totalAdmins = \App\Models\User::where('role', 'admin')->count();
        
        return view('admin.statistics', [
            'title' => 'Statistics - Admin',
            'totalItems' => $totalItems,
            'totalUsers' => $totalUsers,
            'totalStock' => $totalStock,
            'totalAdmins' => $totalAdmins
        ]);
    })->name('admin.statistics');
    
    // Admin - Settings
    Route::get('/admin/settings', function () {
        return view('admin.settings', [
            'title' => 'Settings - Admin'
        ]);
    })->name('admin.settings');
    
    // CRUD Items untuk Admin
    Route::get('/items/create', [LensLabController::class, 'create'])->name('items.create');
    Route::post('/items', [LensLabController::class, 'store'])->name('items.store');
    Route::get('/items/{id}/edit', [LensLabController::class, 'edit'])->name('items.edit');
    Route::put('/items/{id}', [LensLabController::class, 'update'])->name('items.update');
    Route::delete('/items/{id}', [LensLabController::class, 'destroy'])->name('items.destroy');
    
    // Rental Management untuk Admin
    Route::get('/rentals', [App\Http\Controllers\RentalController::class, 'index'])->name('rentals.index');
    Route::put('/rentals/{id}', [App\Http\Controllers\RentalController::class, 'update'])->name('rentals.update');
    Route::delete('/rentals/{id}', [App\Http\Controllers\RentalController::class, 'destroy'])->name('rentals.destroy');
    
    // Export Rentals ke Excel
    Route::get('/rentals/export', [App\Http\Controllers\RentalController::class, 'export'])->name('rentals.export');
    
    // Import Items dari Excel
    Route::get('/items/import', function() {
        return view('items.import', ['title' => 'Import Items']);
    })->name('items.import.form');
    Route::post('/items/import', [LensLabController::class, 'import'])->name('items.import');
    Route::get('/items/template', [LensLabController::class, 'downloadTemplate'])->name('items.template');
});

/*
|--------------------------------------------------------------------------
| Rental Routes - User yang Login (middleware: auth)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/rentals/create', [App\Http\Controllers\RentalController::class, 'create'])->name('rentals.create');
    Route::post('/rentals', [App\Http\Controllers\RentalController::class, 'store'])->name('rentals.store');
});

/*
|--------------------------------------------------------------------------
| Public Item Routes
|--------------------------------------------------------------------------
*/

Route::get('/items', function () {
    return redirect('/catalog');
})->name('items.index');

Route::get('/items/{id}', [LensLabController::class, 'show'])->name('items.show');

/*
|--------------------------------------------------------------------------
| Email Routes - I (Public atau Auth)
|--------------------------------------------------------------------------
*/

// Route Send Email (Public - untuk testing)
Route::get('/send-mail', [SendEmailController::class, 'index'])->name('kirim-email');

// Route Send Email (POST)
Route::post('/post-email', [SendEmailController::class, 'store'])->name('post-email');

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';