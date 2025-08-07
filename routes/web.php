<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ChangePasswordController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/book/{id}', [HomeController::class, 'detail'])->name('book.detail');
Route::post('/save-book-review', [HomeController::class, 'SaveReview'])->name('book.savereview');

Route::group(['prefix' => 'account'], function () {
    // Guest routes (register and login)
    Route::group(['middleware' => 'guest'], function () {
        Route::get('register', [AccountController::class, 'register'])->name('account.register');
        Route::post('register', [AccountController::class, 'processregister'])->name('account.processregister');
        Route::get('login', [AccountController::class, 'login'])->name('account.login');
        Route::post('login', [AccountController::class, 'authenticate'])->name('account.authenticate');

    });

    // Authenticated routes (profile, logout, update-profile, books)
    Route::group(['middleware' => 'auth'], function () {
        Route::get('profile', [AccountController::class, 'profile'])->name('account.profile');
        Route::get('logout', [AccountController::class, 'logout'])->name('account.logout');
        Route::post('update-profile', [AccountController::class, 'updateprofile'])->name('account.update-profile');

        //change password route
        Route::get('/change-password', [ChangePasswordController::class, 'showChangePasswordForm'])->name('password.change');
        Route::post('/change-password', [ChangePasswordController::class, 'changePassword'])->name('password.update');



        Route::group(['middleware' => 'check-admin'], function(){
            // Book-related routes
            Route::get('addbook', [BookController::class, 'index'])->name('addbook.index');
            Route::get('addbook/create', [BookController::class, 'create'])->name('addbook.create');
            Route::post('addbook', [BookController::class, 'store'])->name('addbook.store');
            Route::get('addbook/edit/{id}', [BookController::class, 'edit'])->name('addbook.edit');
            Route::post('addbook/edit/{id}', [BookController::class, 'update'])->name('addbook.update');
            Route::delete('addbook/{id}', [BookController::class, 'destroy'])->name('addbook.destroy');


            // Review-related routes
            Route::get('review', [ReviewController::class, 'index'])->name('account.review');
            Route::get('review/{id}', [ReviewController::class, 'edit'])->name('account.review.edit');
            Route::post('review/update/{id}', [ReviewController::class, 'update'])->name('account.review.update');
            Route::delete('delete-review', [ReviewController::class, 'delete'])->name('account.review.delete');


        });



        Route::get('my-reviews', [AccountController::class, 'myReviews'])->name('account.myReviews');
        Route::get('my-reviews/{id}', [AccountController::class, 'editreview'])->name('account.myReviews.editreview');
        Route::post('my-reviews/{id}', [AccountController::class, 'updatereview'])->name('account.myReviews.updatereview');
        Route::get('delete-my-reviews', [AccountController::class, 'deletereview'])->name('account.myReviews.deletereview');




    });
});
