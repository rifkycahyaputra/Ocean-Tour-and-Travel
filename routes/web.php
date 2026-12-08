<?php

use App\Http\Controllers\Admin\CustomerReviewLinkController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\TourController as AdminTourController;
use App\Http\Controllers\Admin\TourGalleryController as AdminTourGalleryController;
use App\Http\Controllers\Admin\TourItineraryController as AdminTourItineraryController;
use App\Http\Controllers\Admin\TransportController as AdminTransportController;
use App\Http\Controllers\ClientSideController;
use App\Http\Controllers\CustomerReviewController;
use App\Http\Controllers\IT\AuditLogController as ITAuditLogController;
use App\Http\Controllers\IT\DashboardController as ITDashboardController;
use App\Http\Controllers\IT\UserManagementController as ITUserManagementController;
use App\Http\Controllers\LocalizationPreferenceController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\TransportBookingController;
use App\Http\Controllers\WhatsAppBookingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman statis / umum
|--------------------------------------------------------------------------
*/

Route::get('/', [LocalizationPreferenceController::class, 'redirectRoot'])->name('root');

Route::get('/review/success', [CustomerReviewController::class, 'success'])->name('customer-reviews.success');
Route::get('/review/{token}', [CustomerReviewController::class, 'create'])
    ->where('token', '[A-Za-z0-9_-]{43}')
    ->middleware('throttle:30,1')
    ->name('customer-reviews.create');
Route::post('/review/{token}', [CustomerReviewController::class, 'store'])
    ->where('token', '[A-Za-z0-9_-]{43}')
    ->middleware('throttle:5,1,customer-review-submit:')
    ->name('customer-reviews.store');
Route::post('/customer-reviews/{review}/helpful', [CustomerReviewController::class, 'helpful'])
    ->middleware('throttle:30,1')
    ->name('customer-reviews.helpful');

/*
|--------------------------------------------------------------------------
| Tour
|--------------------------------------------------------------------------
| Route spesifik (index, filter) HARUS berada di atas route dengan
| parameter dinamis ({slug}), supaya tidak ketangkap duluan.
*/
Route::prefix('{locale}')
    ->where(['locale' => 'id|en'])
    ->group(function (): void {
        Route::get('/', [ClientSideController::class, 'Home'])->name('home');
        Route::get('/about', [ClientSideController::class, 'About'])->name('about');
        Route::get('/transportation', [ClientSideController::class, 'Transportation'])->name('transportation');
        Route::get('/Transportation', [ClientSideController::class, 'Transportation'])->name('transportation.capitalized');
        Route::post('/transportation/booking', [TransportBookingController::class, 'store'])->name('transportation.booking.whatsapp');
        Route::get('/testimonials', [ClientSideController::class, 'Testimonial'])->name('testimonial');

        Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
        Route::get('/tours/filter', [TourController::class, 'filter'])->name('tours.filter');
        Route::get('/tours/{slug}/reviews', [CustomerReviewController::class, 'index'])->name('tours.reviews');
        Route::post('/tours/{tourId}/booking', [WhatsAppBookingController::class, 'store'])
            ->whereNumber('tourId')
            ->name('tours.booking.whatsapp');
        Route::get('/tours/{slug}', [TourController::class, 'show'])->name('tours.show');
    });

/*
|--------------------------------------------------------------------------
| Language Switcher
|--------------------------------------------------------------------------
*/
Route::get('/lang/{locale}', [LocalizationPreferenceController::class, 'updateLocale'])
    ->name('lang.switch');

Route::prefix('it')->name('it.')->middleware(['auth', 'it'])->group(function (): void {
    Route::get('/dashboard', [ITDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [ITUserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/create', [ITUserManagementController::class, 'create'])->name('users.create');
    Route::post('/users', [ITUserManagementController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [ITUserManagementController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [ITUserManagementController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [ITUserManagementController::class, 'destroy'])->name('users.destroy');
    Route::get('/audit-logs', [ITAuditLogController::class, 'index'])->name('audit-logs.index');
});

/*
|--------------------------------------------------------------------------
| Area Admin
|--------------------------------------------------------------------------
| Middleware 'admin' memastikan cuma user dengan role admin yang bisa
| masuk — user biasa yang login lalu coba akses /admin/* akan
| mendapat 403, bukan diarahkan diam-diam.
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('transports', AdminTransportController::class)->except(['show']);
    Route::patch('/transports/{transport}/status', [AdminTransportController::class, 'updateStatus'])->name('transports.status');
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/{review}', [AdminReviewController::class, 'show'])->name('reviews.show');
    Route::patch('/reviews/{review}/approval', [AdminReviewController::class, 'updateApproval'])->name('reviews.approval');
    Route::delete('/reviews/{review}/media/{media}', [AdminReviewController::class, 'destroyMedia'])->name('reviews.media.destroy');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::patch('/tours/{tour}/status', [AdminTourController::class, 'updateStatus'])->name('tours.status');
    Route::post('/tours/{tour}/review-links', [CustomerReviewLinkController::class, 'store'])->middleware('throttle:10,1')->name('tours.review-links.store');
    Route::get('/tours/{tour}/pricing', [AdminTourController::class, 'editPricing'])->name('tours.pricing.edit');
    Route::put('/tours/{tour}/pricing', [AdminTourController::class, 'updatePricing'])->name('tours.pricing.update');
    Route::get('/tours/{tour}/itinerary', [AdminTourItineraryController::class, 'index'])->name('tours.itinerary.index');
    Route::get('/tours/{tour}/itinerary/create', [AdminTourItineraryController::class, 'create'])->name('tours.itinerary.create');
    Route::post('/tours/{tour}/itinerary', [AdminTourItineraryController::class, 'store'])->name('tours.itinerary.store');
    Route::get('/tours/{tour}/itinerary/{itinerary}/edit', [AdminTourItineraryController::class, 'edit'])->name('tours.itinerary.edit');
    Route::put('/tours/{tour}/itinerary/{itinerary}', [AdminTourItineraryController::class, 'update'])->name('tours.itinerary.update');
    Route::delete('/tours/{tour}/itinerary/{itinerary}', [AdminTourItineraryController::class, 'destroy'])->name('tours.itinerary.destroy');
    Route::get('/tours/{tour}/gallery', [AdminTourGalleryController::class, 'index'])->name('tours.gallery.index');
    Route::post('/tours/{tour}/gallery', [AdminTourGalleryController::class, 'store'])->name('tours.gallery.store');
    Route::put('/tours/{tour}/gallery/order', [AdminTourGalleryController::class, 'updateOrder'])->name('tours.gallery.order');
    Route::patch('/tours/{tour}/gallery/{gallery}/caption', [AdminTourGalleryController::class, 'updateCaption'])->name('tours.gallery.caption');
    Route::delete('/tours/{tour}/gallery/{gallery}', [AdminTourGalleryController::class, 'destroy'])->name('tours.gallery.destroy');
    Route::resource('tours', AdminTourController::class)->except(['show']);

    // Tambahkan rute-rute admin lain di sini, contoh:
    // Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
});

/*
|--------------------------------------------------------------------------
| Rute Otentikasi (login, register, reset password, dll)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Catch-all slug (halaman/tour tanpa prefix "/Tour")
|--------------------------------------------------------------------------
| WAJIB paling bawah — kalau diletakkan di atas, route ini akan
| menangkap semua request satu-segmen (termasuk /login, /admin, dst)
| sebelum sempat sampai ke route-route di atasnya.
*/
