<?php

use App\Http\Controllers\Admin\AdminSessionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CityController as AdminCityController;
use App\Http\Controllers\Admin\CityFileController;
use App\Http\Controllers\Admin\DirectoryController as AdminDirectoryController;
use App\Http\Controllers\Admin\OverviewController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilePasswordOtpController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Models\Business;
use App\Services\CityFileService;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn (CityFileService $files) => Inertia::render('Welcome', [
    'cities' => $files->summaries(),
]))->name('home');
Route::get('/sitemap.xml', fn () => response()->view('sitemap', [
    'businesses' => Business::select('id', 'updated_at')->latest('updated_at')->limit(5000)->get(),
])->header('Content-Type', 'application/xml'))->name('sitemap');

Route::get('/privacy', [LegalController::class, 'privacy'])->name('privacy');
Route::get('/terms', [LegalController::class, 'terms'])->name('terms');
Route::get('/cities', [CityController::class, 'index'])->name('cities');
Route::post('/join', [CityController::class, 'join'])->middleware('throttle:join')->name('join');
Route::get('/directory', DirectoryController::class)->name('directory');
Route::get('/business/{business}', [BusinessController::class, 'show'])->name('business.show');
Route::post('/business/{business}/report', [BusinessController::class, 'report'])->middleware('throttle:reports');
Route::get('/contact-files/{file}/vcf', [FileDownloadController::class, 'released'])->middleware('throttle:vcf-downloads')->name('files.released');

Route::middleware('signed')->group(function () {
    Route::get('/files/{contact}', [FileDownloadController::class, 'show'])->name('files.show');
    Route::get('/files/{contact}/vcf', [FileDownloadController::class, 'member'])->middleware('throttle:vcf-downloads')->name('files.vcf');
});

Route::get('/admin/login', [AdminSessionController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminSessionController::class, 'store'])->middleware('throttle:login')->name('admin.login.store');

Route::get('/dashboard', fn () => Inertia::render('Dashboard'))->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/add-business', [BusinessController::class, 'create']);
    Route::post('/add-business', [BusinessController::class, 'store'])->middleware('throttle:listings');
    Route::get('/profile/listings/{business}/edit', [BusinessController::class, 'edit'])->name('listings.edit');
    Route::patch('/profile/listings/{business}', [BusinessController::class, 'update'])->middleware('throttle:listings')->name('listings.update');
    Route::delete('/profile/listings/{business}', [BusinessController::class, 'destroy'])->middleware('throttle:listings')->name('listings.destroy');
    Route::post('/profile/password/send-otp', [ProfilePasswordOtpController::class, 'send'])->middleware('throttle:password-reset')->name('profile.password.send-otp');
    Route::get('/profile/password/verify-otp', [ProfilePasswordOtpController::class, 'show'])->name('profile.password-verify');
    Route::post('/profile/password/verify-otp', [ProfilePasswordOtpController::class, 'verify'])->middleware('throttle:6,1')->name('profile.password.verify-otp');
    Route::post('/profile/password/reset-otp', [ProfilePasswordOtpController::class, 'reset'])->middleware('throttle:password-reset')->name('profile.password.reset-otp');
});

Route::prefix('admin')->middleware(['throttle:admin', EnsureUserIsAdmin::class])->group(function () {
    Route::get('/', OverviewController::class)->name('admin.overview');
    Route::get('/files', [CityFileController::class, 'index'])->name('admin.files');
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories');
    Route::get('/directory', [AdminDirectoryController::class, 'index'])->name('admin.directory');
    Route::get('/security', [SecurityController::class, 'index'])->name('admin.security');
    Route::delete('/security/blocked/{blockedIp}', [SecurityController::class, 'unblock'])->name('admin.security.unblock');
    Route::delete('/security/events', [SecurityController::class, 'clearEvents'])->name('admin.security.clear');

    Route::post('/files/new', [CityFileController::class, 'store']);
    Route::post('/files/target', [CityFileController::class, 'target']);
    Route::post('/files/release', [CityFileController::class, 'release']);
    Route::post('/settings/whatsapp-group-link', [SettingsController::class, 'whatsapp']);
    Route::post('/cities', [AdminCityController::class, 'store']);
    Route::post('/cities/whatsapp-group-link', [AdminCityController::class, 'whatsapp'])->name('admin.cities.whatsapp');
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);
    Route::post('/files/export', [CityFileController::class, 'export']);
    Route::get('/files/{file}/vcf', [FileDownloadController::class, 'admin'])->middleware(['signed', 'throttle:vcf-downloads'])->name('admin.files.vcf');
});

require __DIR__.'/auth.php';
