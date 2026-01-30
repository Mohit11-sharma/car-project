<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\FrontBlogController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('frontend.index');
// })->name('/');
Route::get('/signup', function () {
    return view('frontend.signup');
})->name('signup');
Route::post('/signup', [UserController::class, 'register'])->name('auth.register');

Route::get('/login', function () {
    return view('frontend.login');
})->name('login');

Route::get('/about-us', function () {
    return view('frontend.about');
})->name('about-us');

Route::get('/services', function () {
    return view('frontend.services');
})->name('services');

Route::post('/login', [UserController::class, 'verify'])->name('auth.verify');
Route::get('/', [FrontBlogController::class, 'index'])->name('home');
Route::get('/blogs/{id}', [FrontBlogController::class, 'show'])->name('blogs.show');

// logo
// Route::get('/logoview', [BlogController::class, 'logo'])->name('logo');
// Route::post('/update/logo', [BlogController::class, 'updatelogo'])->name('update.logo');
// Route::post('/create/banner', [BlogController::class, 'storebanner'])->name('create.banner');
// Route::get('/banner', [BlogController::class, 'allbloglist'])->name('bannermade');

// Route::get('/change/banner', function () {
//     return view('newchanges.banner.createbanner');
// })->name('bannerchange');

// Route::post('/banner/new/update/{id}', [BlogController::class, 'updatebanner'])->name('update.banner.new');
// Route::get('/update/banner/{id}', [BlogController::class, 'editbanner'])->name('newchanges.banner.editbanner');
// Route::post('/delete/banner/{id}', [BlogController::class, 'destroybanner'])->name('banner.delete');

Route::middleware('auth')->group(function () {
    Route::middleware('userrole')->group(function () {
        Route::get('/logoview', [BlogController::class, 'logo'])->name('logo');
        Route::post('/update/logo', [BlogController::class, 'updatelogo'])->name('update.logo');
        Route::post('/create/banner', [BlogController::class, 'storebanner'])->name('create.banner');
        Route::get('/banner', [BlogController::class, 'allbloglist'])->name('bannermade');

        Route::get('/change/banner', function () {
            return view('newchanges.banner.createbanner');
        })->name('bannerchange');

        Route::post('/banner/new/update/{id}', [BlogController::class, 'updatebanner'])->name('update.banner.new');
        Route::get('/update/banner/{id}', [BlogController::class, 'editbanner'])->name('newchanges.banner.editbanner');
        Route::post('/delete/banner/{id}', [BlogController::class, 'destroybanner'])->name('banner.delete');

        Route::group(['prefix' => 'user'], function () {
            Route::post('/create-blog', [BlogController::class, 'store'])->name('blog.store');
            Route::post('/update', [UserController::class, 'update'])->name('users.userupdate');
            Route::post('/passwordupdate', [UserController::class, 'passwordupdate'])->name('password.update');
            Route::post('/update/blog/{id}', [BlogController::class, 'update'])->name('blog.update');
            Route::get('/profile', [UserController::class, 'index'])->name('userprofile');
            Route::get('/profileedit', [UserController::class, 'edit'])->name('userprofileedit');
            Route::get('/changepassword', [UserController::class, 'userchangepassword'])->name('userchangepassword');
            Route::get('/dashboard', [BlogController::class, 'show'])->name('userblog.userdashboard');
            Route::get('/create-blog', [BlogController::class, 'view'])->name('userblog.usercreateblog');
            Route::get('/blogview/blog/{id}', [BlogController::class, 'fetch'])->name('userblog.userblogview');
            Route::get('/updateblog/blog/{id}', [BlogController::class, 'edit'])->name('userblog.userupdateblog');
            Route::post('/delete/blog/{id}', [BlogController::class, 'destroy'])->name('blogs.delete');
        });
    });
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
    Route::middleware(['role'])->group(function () {
        Route::group(['prefix' => 'admin'], function () {
            Route::get('/dashboard', [BlogController::class, 'index'])->name('admindashboard');
            Route::get('/allusers', [UserController::class, 'bloglisting'])->name('admin.allusers');
            Route::get('/blog/view', [UserController::class, 'foradminprofile'])->name('adminblogview');
            Route::get('/{user}', [BlogController::class, 'userblogs'])->name('adminblogaction.blogview');
            Route::delete('/delete/{user}', [UserController::class, 'destroy'])->name('admin.user.delete');

            Route::get('/oneblog/{id}', [BlogController::class, 'adminblogs'])->name('oneblogview');
            Route::delete('/oneblogdelete/{id}', [BlogController::class, 'oneblogdelete'])->name('oneblogdelete');
        });
        Route::get('/blog', [BlogController::class, 'bloglist'])->name('adminblogaction.allblog');

    });
    // Route::get('/blog', [BlogController::class, 'bloglist'])->name('adminblogaction.allblog');
});
