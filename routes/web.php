<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SilkPatternController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\SilkPatternController as AdminSilkPatternController;
use App\Http\Controllers\Admin\ArtisanController as AdminArtisanController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\LookbookController as AdminLookbookController;
use App\Http\Controllers\Admin\ImportController as AdminImportController;
use App\Http\Controllers\Admin\ContactPageController;
use App\Http\Controllers\Admin\ProcessPageController;
use App\Http\Controllers\Admin\HomePageController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\SiteAppearanceController;
use App\Http\Controllers\Admin\PressItemController;

// Language switch
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['vi', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back()->withHeaders([
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
    ]);
})->name('lang.switch');

// Public routes without locale prefix
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.detail');
Route::get('/lang-nghe', [HomeController::class, 'village'])->name('village');
Route::get('/lien-he', [ContactController::class, 'index'])->name('contact');
Route::post('/lien-he', [ContactController::class, 'store'])->middleware('throttle:5,60')->name('contact.store');
Route::get('/hoa-van-lua', [SilkPatternController::class, 'index'])->name('silk-patterns');
Route::get('/chu-de/{slug}', [BlogController::class, 'topic'])->name('topic');
Route::view('/chinh-sach-bao-mat', 'pages.privacy')->name('privacy');
Route::view('/dieu-khoan-su-dung', 'pages.terms')->name('terms');
Route::get('/sitemap.xml', function () {
    $posts = \App\Models\Post::published()->latest('published_at')->get();
    $groups = \App\Models\TopicalGroup::all();
    return response()->view('sitemap', compact('posts', 'groups'))->header('Content-Type', 'application/xml');
})->name('sitemap');

// Public routes with locale prefix
Route::group(['prefix' => '{locale}', 'where' => ['locale' => 'vi|en']], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home.locale');
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.locale');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.detail.locale');
});

// Auth
Route::get('/dang-nhap', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/dang-nhap', [LoginController::class, 'login']);
Route::post('/dang-xuat', [LoginController::class, 'logout'])->name('logout');

// Admin
Route::prefix('quan-tri')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('admin.users');
    Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    // Blog
    Route::get('/blog', [AdminBlogController::class, 'index'])->name('admin.blog');
    Route::get('/blog/create', [AdminBlogController::class, 'create'])->name('admin.blog.create');
    Route::post('/blog/upload-image', [AdminBlogController::class, 'uploadImage'])->name('admin.blog.upload-image');
    Route::get('/blog/images', [AdminBlogController::class, 'listImages'])->name('admin.blog.images');
    Route::get('/blog/import', [AdminBlogController::class, 'import'])->name('admin.blog.import');
    Route::post('/blog/import', [AdminBlogController::class, 'importStore'])->name('admin.blog.import.store');
    Route::post('/blog', [AdminBlogController::class, 'store'])->name('admin.blog.store');
    Route::get('/blog/{post}/edit', [AdminBlogController::class, 'edit'])->name('admin.blog.edit');
    Route::put('/blog/{post}', [AdminBlogController::class, 'update'])->name('admin.blog.update');
    Route::delete('/blog/{post}', [AdminBlogController::class, 'destroy'])->name('admin.blog.destroy');

    // Silk Patterns
    Route::get('/hoa-van', [AdminSilkPatternController::class, 'index'])->name('admin.patterns');
    Route::get('/hoa-van/create', [AdminSilkPatternController::class, 'create'])->name('admin.patterns.create');
    Route::post('/hoa-van', [AdminSilkPatternController::class, 'store'])->name('admin.patterns.store');
    Route::get('/hoa-van/{pattern}/edit', [AdminSilkPatternController::class, 'edit'])->name('admin.patterns.edit');
    Route::put('/hoa-van/{pattern}', [AdminSilkPatternController::class, 'update'])->name('admin.patterns.update');
    Route::delete('/hoa-van/{pattern}', [AdminSilkPatternController::class, 'destroy'])->name('admin.patterns.destroy');

    // Artisans
    Route::get('/nghe-nhan', [AdminArtisanController::class, 'index'])->name('admin.artisans');
    Route::get('/nghe-nhan/create', [AdminArtisanController::class, 'create'])->name('admin.artisans.create');
    Route::post('/nghe-nhan', [AdminArtisanController::class, 'store'])->name('admin.artisans.store');
    Route::get('/nghe-nhan/{artisan}/edit', [AdminArtisanController::class, 'edit'])->name('admin.artisans.edit');
    Route::get('/nghe-nhan/{artisan}', fn($artisan) => redirect()->route('admin.artisans.edit', $artisan));
    Route::put('/nghe-nhan/{artisan}', [AdminArtisanController::class, 'update'])->name('admin.artisans.update');
    Route::delete('/nghe-nhan/{artisan}', [AdminArtisanController::class, 'destroy'])->name('admin.artisans.destroy');

    // Products
    Route::get('/san-pham', [AdminProductController::class, 'index'])->name('admin.products');
    Route::get('/san-pham/create', [AdminProductController::class, 'create'])->name('admin.products.create');
    Route::post('/san-pham', [AdminProductController::class, 'store'])->name('admin.products.store');
    Route::get('/san-pham/{product}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/san-pham/{product}', [AdminProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/san-pham/{product}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');

    // Stores
    Route::get('/co-so', [AdminStoreController::class, 'index'])->name('admin.stores');
    Route::get('/co-so/create', [AdminStoreController::class, 'create'])->name('admin.stores.create');
    Route::post('/co-so', [AdminStoreController::class, 'store'])->name('admin.stores.store');
    Route::get('/co-so/{store}/edit', [AdminStoreController::class, 'edit'])->name('admin.stores.edit');
    Route::put('/co-so/{store}', [AdminStoreController::class, 'update'])->name('admin.stores.update');
    Route::delete('/co-so/{store}', [AdminStoreController::class, 'destroy'])->name('admin.stores.destroy');

    // Testimonials
    Route::get('/danh-gia', [AdminTestimonialController::class, 'index'])->name('admin.testimonials');
    Route::get('/danh-gia/create', [AdminTestimonialController::class, 'create'])->name('admin.testimonials.create');
    Route::post('/danh-gia', [AdminTestimonialController::class, 'store'])->name('admin.testimonials.store');
    Route::get('/danh-gia/{testimonial}/edit', [AdminTestimonialController::class, 'edit'])->name('admin.testimonials.edit');
    Route::put('/danh-gia/{testimonial}', [AdminTestimonialController::class, 'update'])->name('admin.testimonials.update');
    Route::delete('/danh-gia/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('admin.testimonials.destroy');

    // Lookbook
    Route::get('/lookbook', [AdminLookbookController::class, 'index'])->name('admin.lookbooks');
    Route::get('/lookbook/create', [AdminLookbookController::class, 'create'])->name('admin.lookbooks.create');
    Route::post('/lookbook', [AdminLookbookController::class, 'store'])->name('admin.lookbooks.store');
    Route::get('/lookbook/{lookbook}/edit', [AdminLookbookController::class, 'edit'])->name('admin.lookbooks.edit');
    Route::put('/lookbook/{lookbook}', [AdminLookbookController::class, 'update'])->name('admin.lookbooks.update');
    Route::delete('/lookbook/{lookbook}', [AdminLookbookController::class, 'destroy'])->name('admin.lookbooks.destroy');

    // Media Library
    Route::get('/media', [MediaController::class, 'index'])->name('admin.media');
    Route::post('/media/upload', [MediaController::class, 'upload'])->name('admin.media.upload');
    Route::get('/media/{medium}', [MediaController::class, 'show'])->name('admin.media.show');
    Route::put('/media/{medium}', [MediaController::class, 'update'])->name('admin.media.update');
    Route::delete('/media/{medium}', [MediaController::class, 'destroy'])->name('admin.media.destroy');
    Route::post('/media/bulk-delete', [MediaController::class, 'bulkDelete'])->name('admin.media.bulk-delete');

    // Home Page Settings
    Route::get('/trang-chu', [HomePageController::class, 'edit'])->name('admin.home-page');
    Route::put('/trang-chu', [HomePageController::class, 'update'])->name('admin.home-page.update');

    // Contact Page Settings
    Route::get('/trang-lien-he', [ContactPageController::class, 'edit'])->name('admin.contact-page');
    Route::put('/trang-lien-he', [ContactPageController::class, 'update'])->name('admin.contact-page.update');

    // Process Page Settings
    Route::get('/quy-trinh', [ProcessPageController::class, 'edit'])->name('admin.process-page');
    Route::put('/quy-trinh', [ProcessPageController::class, 'update'])->name('admin.process-page.update');

    // Site Appearance
    Route::get('/giao-dien', [SiteAppearanceController::class, 'edit'])->name('admin.appearance');
    Route::put('/giao-dien', [SiteAppearanceController::class, 'update'])->name('admin.appearance.update');

    // Press Items
    Route::get('/bao-chi', [PressItemController::class, 'index'])->name('admin.press');
    Route::get('/bao-chi/create', [PressItemController::class, 'create'])->name('admin.press.create');
    Route::post('/bao-chi', [PressItemController::class, 'store'])->name('admin.press.store');
    Route::get('/bao-chi/{pressItem}/edit', [PressItemController::class, 'edit'])->name('admin.press.edit');
    Route::put('/bao-chi/{pressItem}', [PressItemController::class, 'update'])->name('admin.press.update');
    Route::delete('/bao-chi/{pressItem}', [PressItemController::class, 'destroy'])->name('admin.press.destroy');

    // Import (JSON + XML)
    Route::get('/import', [AdminImportController::class, 'index'])->name('admin.import');
    Route::post('/import', [AdminImportController::class, 'store'])->name('admin.import.store');

    // Contacts
    Route::get('/contacts', [AdminContactController::class, 'index'])->name('admin.contacts');
    Route::get('/contacts/{contact}', [AdminContactController::class, 'show'])->name('admin.contacts.show');
    Route::delete('/contacts/{contact}', [AdminContactController::class, 'destroy'])->name('admin.contacts.destroy');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('admin.settings');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('admin.settings.profile');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('admin.settings.password');
});
