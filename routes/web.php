<?php

use App\Models\Berita;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
route::resource('kategori',KategoriController::class);

// Public routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Protected routes (require authentication)
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    
    // Default dashboard route
    Route::get('/dashboard', function () {
        $beritas = Berita::all();
        $kategori = Kategori::all();
        return view('dashboard', compact('beritas','kategori'));
    })->name('dashboard');
    
    Route::get('/index', function () {
        return view('index');
    })->name('index');
    
    // Article management routes
    Route::get('/article', function () {
        $kategori = Kategori::all();
        $beritas =Berita::orderBy('created_at', 'desc')->paginate(8); 
        return view('dashboard.article', compact('kategori', 'beritas'));
    })->name('dashboard.article');

    Route::get('/kategori', function () {
        $kategori = Kategori::all();
        return view('dashboard.kategori', compact('kategori'));
    })->name('dashboard.kategori');

    Route::get('/article/create', function () {
        $kategori = Kategori::all();
        return view('dashboard.create', compact('kategori'));
    })->name('dashboard.create');

  
});

// Admin-only routes
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
    Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');
    Route::get('/kategori/create', [KategoriController::class, 'create']);
    Route::get('/kategori/buat', [KategoriController::class, 'buat'])->name('berita.front');
    Route::post('/kategori/store', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::get('/berita/control', [BeritaController::class, 'control'])->name('berita.control');

    Route::put('/berita/{id}', [BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
    Route::get('/berita/{berita}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
    // Admin dashboard '
    Route::get('/admin/dashboard', function () {
        $beritas = Berita::all();
        $kategori = Kategori::all();
        return view('dashboard', compact('beritas','kategori'));
    })->name('admin.dashboard');

      Route::get('/kategori/create', function () {
        $kategori = Kategori::all();
        return view('dashboard.createkategori', compact('kategori'));
    })->name('createkategori');
});

// User-only routes
Route::middleware(['user'])->group(function () {
    
    Route::get('/berita/search', [BeritaController::class, 'search'])->name('berita.search');
    
    
    Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');
    Route::get('/news/{id}', [BeritaController::class, 'news'])->name('berita.news');
    
    Route::get('/', function () {
        $LastNews = Berita::latest()->first();
        $AllNews = Berita::paginate(10);
        return view('berita.front', compact('LastNews','AllNews'));
    })->name('berita.front');
});


// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';