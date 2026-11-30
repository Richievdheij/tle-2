<?php

declare(strict_types=1);

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Host\EventController as HostEventController;
use App\Http\Controllers\Host\ResultController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\MonthlyDonationController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ProfileController;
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
 */

// An id is digits, so /host/events/create is never read as the event "create".
Route::pattern('event', '[0-9]+');
Route::pattern('user', '[0-9]+');
Route::pattern('question', '[0-9]+');

// Public: anyone, no account needed.
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::get('/privacy', [PrivacyController::class, 'index'])->name('privacy');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{event}/impact', [ImpactController::class, 'show'])->name('events.impact');
Route::get('/events/{event}/sign-up', [EventRegistrationController::class, 'create'])->name('events.sign-up');
Route::get('/events/{event}/sign-up/confirmation', [EventRegistrationController::class, 'confirmation'])->name('events.sign-up.confirmation');
Route::get('/events/{event}/leave', [EventRegistrationController::class, 'leave'])->name('events.leave');

Route::get('/donate', [DonationController::class, 'create'])->name('donate');
Route::get('/donate/confirmation', [DonationController::class, 'confirmation'])->name('donate.confirmation');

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

    // Host: a supporter who organises an event.
    Route::prefix('host')->name('host.')->group(function (): void {
        Route::get('/events/create', [HostEventController::class, 'create'])->name('events.create');
        Route::get('/events/{event}', [HostEventController::class, 'show'])->name('events.show');
        Route::get('/events/{event}/edit', [HostEventController::class, 'edit'])->name('events.edit');
        Route::get('/events/{event}/results/create', [ResultController::class, 'create'])->name('events.results.create');
    });

    // Support agent. Locked to the support role once it exists.
    Route::prefix('support')->name('support.')->group(function (): void {
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::get('/reviews/{event}', [ReviewController::class, 'show'])->name('reviews.show');
        Route::get('/supporters', [SupporterController::class, 'index'])->name('supporters.index');
        Route::get('/supporters/{user}', [SupporterController::class, 'show'])->name('supporters.show');
        Route::get('/questions', [QuestionController::class, 'index'])->name('questions.index');
        Route::get('/questions/{question}', [QuestionController::class, 'show'])->name('questions.show');
    });

    // Admin. Locked to the admin role once it exists.
    Route::prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
    });
});

require __DIR__.'/auth.php';
