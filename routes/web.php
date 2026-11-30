<?php

declare(strict_types=1);

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HostController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\MonthlyDonationController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Support\QuestionController;
use App\Http\Controllers\Support\ReviewController;
use App\Http\Controllers\Support\SupporterController;
use Illuminate\Support\Facades\Route;

/*
 * Every route is named. A named route is what `route('home')` in a Blade template
 * resolves, so a URL can change in one place instead of being hunted through the
 * views.
 *
 * Name them <plural>.<action> once there is a resource — `posts.index`,
 * `posts.store` — because that is what `php artisan make:controller --resource`
 * generates and what every Laravel reader already expects.
 *
 * The README lists every page with its route, its view and its user story.
 */

// An id is digits, so /events/create is never read as the event "create".
Route::pattern('event', '[0-9]+');
Route::pattern('user', '[0-9]+');

// Public: anyone, no account needed.
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::get('/privacy', [PrivacyController::class, 'index'])->name('privacy');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{event}/register', [RegistrationController::class, 'create'])->name('events.registrations.create');
Route::get('/events/{event}/register/confirmation', [RegistrationController::class, 'confirmation'])->name('events.registrations.confirmation');
Route::get('/events/{event}/leave', [RegistrationController::class, 'leave'])->name('events.registrations.leave');
Route::get('/events/{event}/impact', [ImpactController::class, 'show'])->name('events.impact');

Route::get('/donate', [DonationController::class, 'create'])->name('donate');
Route::get('/donate/confirmation', [DonationController::class, 'confirmation'])->name('donations.confirmation');

// Signed in.
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function (): void {
    // Supporter.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
    Route::get('/donations/monthly', [MonthlyDonationController::class, 'edit'])->name('donations.monthly.edit');

    // Host.
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::get('/events/{event}/host', [HostController::class, 'show'])->name('events.host.show');
    Route::get('/events/{event}/host/end', [HostController::class, 'end'])->name('events.host.end');
    Route::get('/events/{event}/host/message', [HostController::class, 'message'])->name('events.host.message');

    // Support agent. Locked to the role once it exists (US-08a, #37).
    Route::prefix('support')->name('support.')->group(function (): void {
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::get('/reviews/{event}', [ReviewController::class, 'show'])->name('reviews.show');
        Route::get('/supporters', [SupporterController::class, 'index'])->name('supporters.index');
        Route::get('/supporters/{user}', [SupporterController::class, 'show'])->name('supporters.show');
        Route::get('/questions', [QuestionController::class, 'index'])->name('questions.index');
    });

    // Admin. Locked to the role once it exists (US-32, #36).
    Route::prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/', [AdminHomeController::class, 'index'])->name('index');
        Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics.index');
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    });
});

require __DIR__.'/auth.php';
