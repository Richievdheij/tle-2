<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonationManagementController;
use App\Http\Controllers\EventCalendarController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventImpactController;
use App\Http\Controllers\EventParticipantController;
use App\Http\Controllers\EventShareController;
use App\Http\Controllers\Host\EventPhotoController;
use App\Http\Controllers\Host\RecipientController;
use App\Http\Controllers\Host\WrapUpController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Support\EventReviewController;
use App\Models\Subscription;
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

Route::view('/', 'home')->name('home');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function (): void {
    Route::get('/donate', [DonationController::class, 'create'])->name('donate');
    Route::post('/donate', [DonationController::class, 'store'])->name('donations.store');
    Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
    Route::get('/donations/{year}/statement', [DonationController::class, 'statement'])
        ->where('year', '[1-9][0-9]{3}')->name('donations.statement');
    Route::get('/donations/receipts/{receipt}', [DonationController::class, 'receipt'])
        ->whereNumber('receipt')->name('donations.receipt');

    Route::patch('/donations/monthly/{subscription}', [SubscriptionController::class, 'update'])
        ->can('update', 'subscription')->name('donations.monthly.update');

    Route::prefix('support/donations')->name('support.donations.')
        ->middleware('can:manageAny,'.Subscription::class)->group(function (): void {
            Route::get('/', [DonationManagementController::class, 'index'])->name('index');
            Route::get('/{supporter}', [DonationManagementController::class, 'show'])->name('show');
            Route::get('/{supporter}/receipts/{receipt}', [DonationManagementController::class, 'receipt'])
                ->whereNumber('receipt')->name('receipt');
        });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('host/events')->name('host.events.')->group(function (): void {
        Route::get('/create', [EventController::class, 'create'])->name('create');
        Route::post('/', [EventController::class, 'store'])->name('store');
        Route::view('/submitted', 'events.verification-queue')->name('submitted');
    });

    Route::get('/support/events', [EventReviewController::class, 'index'])->name('support.events.index');
    Route::get('/support/events/{event}', [EventReviewController::class, 'show'])->name('support.events.show');
    Route::patch('/support/events/{event}/approve', [EventReviewController::class, 'approve'])->name('support.events.approve');
    Route::patch('/support/events/{event}/reject', [EventReviewController::class, 'reject'])->name('support.events.reject');

    Route::get('/admin/users', [UserManagementController::class, 'index'])->name('admin.users.index');
    Route::patch('/admin/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('admin.users.update-role');

    Route::prefix('host/events/{event}/wrap-up')
        ->name('host.events.wrap-up.')
        ->middleware('can:wrapUp,event')
        ->scopeBindings()
        ->group(function (): void {
            Route::get('/', [WrapUpController::class, 'edit'])->name('edit');
            Route::put('/', [WrapUpController::class, 'update'])->name('update');
            Route::put('/recipients', [RecipientController::class, 'update'])->name('recipients.update');
            Route::post('/photos', [EventPhotoController::class, 'store'])->name('photos.store');
            Route::delete('/photos', [EventPhotoController::class, 'destroyAll'])->name('photos.destroy-all');
            Route::put('/photos/{photo}', [EventPhotoController::class, 'update'])->name('photos.update');
            Route::delete('/photos/{photo}', [EventPhotoController::class, 'destroy'])->name('photos.destroy');
        });
});

Route::get('/events/{event}/impact', [EventImpactController::class, 'show'])->name('events.impact');
Route::get('/events/{event}/impact/report', [EventImpactController::class, 'report'])->middleware('throttle:30,1')->name('events.impact.report');
Route::get('/events/{event}/impact/qr', [EventShareController::class, 'qr'])->name('events.impact.qr');
Route::get('/events/{event}/share-image', [EventShareController::class, 'image'])->name('events.share-image');
Route::get('/events/{event}/calendar.ics', EventCalendarController::class)->name('events.calendar');
Route::redirect('/events/create', '/host/events/create');
Route::resource('/events', EventController::class)->only(['index', 'show']);

Route::prefix('events/{event}/join')
    ->name('events.participants.')
    ->middleware('can:join,event')
    ->group(function (): void {
        Route::get('/', [EventParticipantController::class, 'create'])->name('create');
        Route::post('/', [EventParticipantController::class, 'store'])->middleware('throttle:6,1')->name('store');
    });

require __DIR__.'/auth.php';
