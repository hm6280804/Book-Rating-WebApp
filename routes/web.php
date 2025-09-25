<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Reviewcontroller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;

// Route::get('/', function () {
//     return view('welcome');
// });

        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/book/details/{id}', [HomeController::class, 'details'])->name('book.details');
        Route::post('/book/save-review', [HomeController::class, 'saveReview'])->name('book.saveReview');





Route::group(['prefix' => 'account'], function () {
    Route::group(['middleware' => 'guest'], function () {
        Route::get('register', [AccountController::class, 'register'])->name('account.register');
        Route::post('register', [AccountController::class, 'processRegister'])->name('route.processRegister');
        Route::get('login', [AccountController::class, 'login'])->name('account.login');
        Route::post('login', [AccountController::class, 'authenticate'])->name('route.authenticate');
    });

    Route::group(['middleware' => 'auth'], function () {
        Route::get('profile', [AccountController::class, 'profile'])->name('account.profile');
        Route::get('logout', [AccountController::class, 'logout'])->name('account.logout');
        Route::post('update-profile', [AccountController::class, 'updateProfile'])->name('account.updateProfile');

        Route::group(['middleware' => 'check-admin'], function(){
            Route::get('books', [BookController::class, 'index'])->name('books.index');
            Route::get('books/create', [BookController::class, 'create'])->name('books.create');
            Route::post('books/create', [BookController::class, 'store'])->name('books.store');
            Route::get('books/edit/{id}', [BookController::class, 'edit'])->name('books.edit');
            Route::post('books/update/{id}', [BookController::class, 'update'])->name('books.update');
            Route::delete('books', [BookController::class, 'destroy'])->name('books.destroy');

            Route::get('reviews', [Reviewcontroller::class, 'index'])->name('account.reviews');
            Route::get('reviews/{id}', [Reviewcontroller::class, 'edit'])->name('account.reviews.edit');
            Route::post('reviews/{id}', [Reviewcontroller::class, 'updateReview'])->name('account.reviews.updateReview');
            Route::post('delete-review', [Reviewcontroller::class, 'deleteReview'])->name('account.reviews.deleteReview');
        });
  
        

        Route::get('my-reviews', [AccountController::class, 'myReviews'])->name('account.myReviews');
        Route::get('my-reviews/{id}', [AccountController::class, 'editReview'])->name('account.myReviews.editReview');
        Route::post('my-reviews/{id}', [AccountController::class, 'updateReview'])->name('account.myReviews.updateReview');
        Route::post('delete-my-reviews/{id}', [AccountController::class, 'deleteReview'])->name('account.myReviews.deleteReview');


        Route::get('password', [AccountController::class, 'passwordForm'])->name('account.passwordForm');
        Route::post('password', [AccountController::class, 'changePassword'])->name('account.changePassword');


    });
});
