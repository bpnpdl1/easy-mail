<?php

use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;
use Bpnpdl\EasyLocale\Services\GroupLocaleRouteService;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

$frontendRoutes = function () {
    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    // Public pages
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');

    // News
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
};

// $frontendRoutes();


// Mount frontend routes without locale prefixing
// $frontendRoutes();

// easy-locale removed; directly registering frontend routes
GroupLocaleRouteService::setLocaleRoutePrefix($frontendRoutes);



Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
