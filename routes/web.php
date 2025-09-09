<?php

use App\Models\User;
use Illuminate\Http\Request;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use App\Filament\Pages\DashboardPage;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KwitansiController;
use App\Http\Controllers\RequestRoleController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/', function () {
    return view('welcome');
});

// Jika user sudah login, arahkan berdasarkan rolenya
Route::get('/dashboard', function () {
    return redirect('/redirect-by-role');
})->middleware(['auth']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Redirect user ke panel sesuai role-nya
Route::middleware(['auth'])->get('/redirect-by-role', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect('/admin');
    }

    if ($user->role === 'treasurer') {
        return redirect('/treasurer');
    }

    // if ($user->role === 'teacher') {
    //     return redirect('/teacher');
    // }

    if ($user->role === 'student') {
        return redirect('/student');
    }

    if ($user->role === 'guest') {
        return redirect('/waiting-approval');
    }

    abort(403, 'Unauthorized.');
});

Route::get('/waiting-approval', function () {
    return view('waiting-approval');
})->middleware(['auth'])->name('waiting-approval');

Route::get('/kwitansi/student-payment/{id}', [KwitansiController::class, 'show'])->name('kwitansi.student-payment');

Route::get('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

require __DIR__ . '/auth.php';
