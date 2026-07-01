<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MinumanController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\HomeController;
use App\Models\Minuman;




/*
|--------------------------------------------------------------------------
| Halaman Public
|--------------------------------------------------------------------------
*/


Route::get('/', function () {

    return view('home');

});




/*
|--------------------------------------------------------------------------
| Login Admin
|--------------------------------------------------------------------------
*/


Route::get('/login',
[LoginController::class,'index'])
->name('login');



Route::post('/login',
[LoginController::class,'login']);



Route::get('/logout',
[LoginController::class,'logout']);





/*
|--------------------------------------------------------------------------
| Halaman Admin
|--------------------------------------------------------------------------
*/


Route::middleware('auth')->group(function(){



    // Dashboard Admin

    Route::get('/dashboard', function(){

        return view('dashboard');

    });




    // CRUD Minuman

    Route::resource(
        'minuman',
        MinumanController::class
    );



});


Route::get(
'/export-pdf',
[PDFController::class,'export']
)->middleware('auth');


Route::get('/', 
[HomeController::class,'index']);


Route::get('/', function(){

    $minuman = Minuman::all();

    return view('welcome', compact('minuman'));

});

Route::get('/menu', function(){

    $minuman = Minuman::all();

    return view('menu', compact('minuman'));

});

Route::get('/about', function(){
    return view('about');
});

Route::get('/contact', function(){
    return view('contact');
});


Route::get('/init-migrate', function() {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--force' => true]);
        return "Database berhasil di-migrate! Silakan kembali ke halaman utama.";
    } catch (\Exception $e) {
        return "Gagal migrate: " . $e->getMessage();
    }
});