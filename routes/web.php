<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\AuthController;

// Public Pages
Route::get('/', fn() => view('landing'))->name('landing');
Route::get('/about_page', fn() => view('about_page'))->name('about');
Route::get('/keyfeatures', fn() => view('keyfeatures'))->name('keyfeatures');

// Auth Pages
Route::get('/login', fn() => view('login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', fn() => view('register'))->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Role-based Dashboards
Route::get('/admin', fn() => view('admin'))->middleware('auth')->name('admin.dashboard');
Route::get('/author', fn() => view('author'))->name('author.dashboard');
Route::get('/reviewer', fn() => view('reviewer'))->middleware('auth')->name('reviewer.dashboard');
Route::get('/editor_ic', fn() => view('editor_ic'))->middleware('auth')->name('editor_ic.dashboard');

// Other Pages
Route::get('/submissions', [SubmissionController::class, 'index'])->middleware('auth')->name('submissions.index');
Route::get('/user_roles', fn() => view('user_roles'))->middleware('auth')->name('user_roles.index');
Route::get('/editors', fn() => view('editors'))->middleware('auth')->name('editors.index');
// Add to sa Role-based Dashboards section
Route::get('/submit-manuscript', fn() => view('submit_manuscript'))->middleware('auth')->name('submit.manuscript');
Route::post('/submit-manuscript', [SubmissionController::class, 'store'])->middleware('auth')->name('submit.manuscript.store');
