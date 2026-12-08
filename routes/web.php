<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\MyListingController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\CommandController;
use App\Http\Controllers\SellController;



Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [AboutController::class, 'index']);
Route::get('/contact', [ContactController::class, 'index']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});
                     
Route::middleware('auth')->group(function () {
    Route::get("/listings", [ListingController::class, 'index']);
    Route::get("/listings/{id}", [ListingController::class, 'getListing']);
    Route::get('/my-listings', [MyListingController::class, 'index']);
    Route::post('/my-listings/publish', [MyListingController::class, 'publish'])->name('listings.publish');
    Route::get('/my-listings/{id}/edit', [MyListingController::class, 'edit'])->name('listings.edit');
    Route::put('/my-listings/{id}', [MyListingController::class, 'update'])->name('listings.update');
    Route::put('/my-listings/{id}/image', [MyListingController::class, 'updateImage'])->name('listings.updateImage');
    Route::delete('/my-listings/{id}', [MyListingController::class, 'delete'])->name('listings.delete');
    Route::get("/dashboard", [DashboardController::class, 'index']);
    Route::put('/dashboard/update-fields', [DashboardController::class, 'updateFields'])->name('dashboard.updateFields');
    Route::put('/dashboard/update-password', [DashboardController::class, 'updatePassword'])->name('dashboard.updatePassword');
    Route::delete('/dashboard/delete', [DashboardController::class, 'delete'])->name('dashboard.delete');
    Route::get("/conversations", [ConversationController::class, 'index']);
    Route::post("/conversations", [ConversationController::class, "createConversation"])->name("conversation.createConversation");
    Route::get("conversations/{id}", [ConversationController::class, "showConversation"])->name("conversation.getConversation");
    Route::delete("conversations/{id}", [ConversationController::class, "deleteConversation"])->name("conversation.deleteConversation");
    Route::post('conversations/{conversationId}/messages', [MessageController::class, 'store'])->name('conversation.messages.store');

    Route::prefix('admin')->name('admin.')->middleware('can:admin-panel')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/sales', [AdminController::class, 'sales'])->name('sales');
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::get('/offers', [AdminController::class, 'offers'])->name('offers');
        Route::get('/listings', [AdminController::class, 'listings'])->name('listings');
    });

    Route::get('/my-offers', [OfferController::class, "index"]);
    Route::post('/my-offers', [OfferController::class, 'store'])->middleware('can:trade')->name('offers.store');
    Route::post('/my-offers/{offerId}/accept', [OfferController::class, 'accept'])->middleware('can:trade')
    ->name('offers.accept');

    Route::delete('/my-offers/{offerId}/reject', [OfferController::class, 'reject'])
    ->name('offers.reject');
    
    Route::get('/my-commands', [CommandController::class, "index"]);
    Route::get('/my-sells', [SellController::class, "index"]);


    Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
});


