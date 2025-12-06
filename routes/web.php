<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IndexController;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 3. CÁC TRANG ĐẸP – AI CŨNG VÀO ĐƯỢC SAU KHI ĐĂNG NHẬP
Route::middleware('auth')->group(function () {
    Route::get('/buoisang', [IndexController::class, 'buoisang'])->name('buoisang');
    Route::get('/buoitruatoi', [IndexController::class, 'buoitruatoi'])->name('buoitruatoi');
    // Route xử lý click tim
    Route::post('/favorite/toggle', [IndexController::class, 'toggleFavorite'])->name('favorite.toggle');

    // Route lấy danh sách cho Sidebar (đã làm ở bước trước)
    Route::get('/favorite/list', [IndexController::class, 'getFavorites'])->name('favorite.list');
    Route::post('/favorite/remove', [IndexController::class, 'removeFavorite'])->name('favorite.remove');
    Route::post('/favorite/clear', [IndexController::class, 'clearFavorites'])->name('favorite.clear');

    // Route xử lý Lịch ăn uống (AJAX)
    Route::post('/schedule/save', [IndexController::class, 'saveSchedule'])->name('schedule.save');
    Route::get('/schedule/get', [IndexController::class, 'getSchedule'])->name('schedule.get');

    // sư li luu mon ăn toi
    Route::post('/schedule/save-dinner', [IndexController::class, 'saveScheduleDinner'])->name('schedule.saveDinner');
    Route::get('/schedule/get-dinner', [IndexController::class, 'getScheduleDinner'])->name('schedule.getDinner');
});

Route::get('/', [AuthController::class, 'index'])->name('index'); // trang chu




Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'postLogin')->name('auth.postLogin'); // thứ 1 là đường dẫn, thứ 2 là tên hàm xử lý ,tên của đường dẫn để gọi trong view
    Route::get('/register', 'register')->name('auth.register');
    Route::post('/register', 'postRegister')->name('auth.postRegister'); // thứ 1 là đường dẫn, thứ 2 là tên hàm xử lý ,tên của đường dẫn để gọi trong view
    Route::get('/logout', 'logout')->name('auth.logout');
});
// middleware admin xác thực người dùng là admin mới được truy cập
Route::middleware(['auth', 'kiemtraadmin'])->prefix('admin')->controller(AdminController::class)->group(function () {
    // 
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/', 'index')->name('admin.index');
    Route::get('/create', 'create')->name('admin.create');
    Route::post('/create', 'postdish')->name('admin.postdish');
    Route::post('/store', 'store')->name('admin.store');

    Route::get('/edit/{id}', 'edit')->name('admin.edit');
    Route::put('/update/{id}', 'update')->name('admin.update');
    Route::delete('/delete/{id}', 'destroy')->name('admin.destroy');
});
