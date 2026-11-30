<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PrivacyPolicyController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\KalyanController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Backend\AdminDashboardController;
use App\Http\Controllers\Backend\WebsiteController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\BookController;
use App\Http\Controllers\Backend\MagazineController;
use App\Http\Controllers\Backend\InquiryController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\GuruController;
use App\Http\Controllers\Backend\AudioController;
use App\Http\Controllers\Backend\VideoController;
use App\Http\Controllers\Backend\BlogNewsController;

Route::middleware(['auth:web'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('backend.dashboard');
        
    //Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('backend.profile.profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('backend.profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'changepassword'])->name('backend.profile.change-password');
    
    //Website and Carousel Images Data
    Route::get('/website', [WebsiteController::class, 'data'])->name('backend.website.setting');
    Route::post('/website/update', [WebsiteController::class, 'update'])->name('backend.website.update');
    Route::get('/website-carousel', [WebsiteController::class, 'carousel_data'])->name('backend.website.carousel');
    Route::post('/website-carousel', [WebsiteController::class, 'carousel_add'])->name('backend.website.carousel_add');
    Route::post('/website-carousel/view', [WebsiteController::class, 'carousel_view'])->name('backend.website.carousel_view');
    Route::get('/website-carousel/edit/{id}', [WebsiteController::class, 'carousel_edit'])->name('backend.website.carousel_edit');
    Route::post('/website-carousel/{id}', [WebsiteController::class, 'carousel_update'])->name('backend.website.carousel_update');
    Route::delete('/website-carousel/{id}', [WebsiteController::class, 'carousel_delete'])->name('backend.website.carousel_delete');
    Route::get('/website-carousel/{id}/{status}', [WebsiteController::class, 'carousel_status'])->name('backend.website.carousel_status');
    Route::post('/carousel-reorder', [WebsiteController::class, 'reorder'])->name('backend.website.carousel_reorder');
    
    Route::post('admin-logout', [WebsiteController::class, 'destroy'])->name('admin.log.out');
        
    //Books
    Route::get('/books', [BookController::class, 'index'])->name('backend.books.index');
    Route::get('/books/new', [BookController::class, 'new'])->name('backend.books.new');
    Route::post('/books/store', [BookController::class, 'store'])->name('backend.books.store');
    Route::post('/books/view', [BookController::class, 'view'])->name('backend.books.view');
    Route::get('/books/edit', [BookController::class, 'edit'])->name('backend.books.edit');
    Route::delete('/books/{id}', [BookController::class, 'delete'])->name('backend.books.delete');
    Route::post('/books/files/{book_id}', [BookController::class, 'uploadFiles'])->name('backend.books.uploadFiles');
    Route::get('/books/{id}/{status}', [BookController::class, 'status'])->name('backend.books.status');
    
    //Magazines
    Route::get('/magazines', [MagazineController::class, 'index'])->name('backend.magazines.index');
    Route::get('/magazines/new', [MagazineController::class, 'new'])->name('backend.magazines.new');
    Route::post('/magazines/store', [MagazineController::class, 'store'])->name('backend.magazines.store');
    Route::post('/magazines/view', [MagazineController::class, 'view'])->name('backend.magazines.view');
    Route::get('/magazines/edit', [MagazineController::class, 'edit'])->name('backend.magazines.edit');
    Route::delete('/magazines/{id}', [MagazineController::class, 'delete'])->name('backend.magazines.delete');
    Route::post('/magazines/files/{magazine_id}', [MagazineController::class, 'uploadFiles'])->name('backend.magazines.uploadFiles');
    Route::get('/magazines/{id}/{status}', [MagazineController::class, 'status'])->name('backend.magazines.status');
    
    //Blog & News
    Route::get('/blog-news', [BlogNewsController::class, 'index'])->name('backend.news.index');
    Route::get('/blog-news/new', [BlogNewsController::class, 'new'])->name('backend.news.new');
    Route::post('/blog-news/store', [BlogNewsController::class, 'store'])->name('backend.news.store');
    Route::post('/blog-news/view', [BlogNewsController::class, 'view'])->name('backend.news.view');
    Route::get('/blog-news/edit', [BlogNewsController::class, 'edit'])->name('backend.news.edit');
    Route::delete('/blog-news/{id}', [BlogNewsController::class, 'delete'])->name('backend.news.delete');
    Route::post('/blog-news/files/{blog_id}', [BlogNewsController::class, 'uploadFiles'])->name('backend.news.uploadFiles');
    Route::get('/blog-news/{id}/{status}', [BlogNewsController::class, 'status'])->name('backend.news.status');

    //Inquiries
    Route::get('/inquiries', [InquiryController::class, 'index'])->name('backend.inquiries.index');
    Route::post('/inquiries/view', [InquiryController::class, 'view'])->name('backend.inquiries.view');
    Route::delete('/inquiries/{id}', [InquiryController::class, 'delete'])->name('backend.inquiries.delete');

    //Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('backend.categories.index');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('backend.categories.store');
    Route::get('/categories/edit', [CategoryController::class, 'edit'])->name('backend.categories.edit');
    Route::post('/categories/update/{id}', [CategoryController::class, 'update'])->name('backend.categories.update');
    Route::get('/categories/{id}/{status}', [CategoryController::class, 'status'])->name('backend.categories.status');

    //Guru
    Route::get('/guru', [GuruController::class, 'index'])->name('backend.guru.index');
    Route::post('/guru/store', [GuruController::class, 'store'])->name('backend.guru.store');
    Route::get('/guru/edit', [GuruController::class, 'edit'])->name('backend.guru.edit');
    Route::post('/guru/update/{id}', [GuruController::class, 'update'])->name('backend.guru.update');
    Route::get('/guru/{id}/{status}', [GuruController::class, 'status'])->name('backend.guru.status');
    
    //Audios
    Route::get('/audio', [AudioController::class, 'index'])->name('backend.audio.index');
    Route::post('/audio/store', [AudioController::class, 'store'])->name('backend.audio.store');
    Route::get('/audio/edit', [AudioController::class, 'edit'])->name('backend.audio.edit');
    Route::post('/audio/update/{id}', [AudioController::class, 'update'])->name('backend.audio.update');
    Route::get('/audio/{id}/{status}', [AudioController::class, 'status'])->name('backend.audio.status');

    //Videos
    Route::get('/video', [VideoController::class, 'index'])->name('backend.video.index');
    Route::post('/video/store', [VideoController::class, 'store'])->name('backend.video.store');
    Route::get('/video/edit', [VideoController::class, 'edit'])->name('backend.video.edit');
    Route::post('/video/update/{id}', [VideoController::class, 'update'])->name('backend.video.update');
    Route::get('/video/{id}/{status}', [VideoController::class, 'status'])->name('backend.video.status');

});

Route::get('/account-reset-password', [LoginController::class, 'reset_password'])->name('frontend.password.reset.verify');
Route::get('/signin', [LoginController::class, 'signin'])->name('frontend.signin');
Route::get('/verify', [LoginController::class, 'showVerificationPage'])->name('account.verification');

Route::get('login/admin', [LoginController::class, 'login_page'])->name('login');
Route::post('login_submit', [LoginController::class, 'login'])->name('login_submit');

Route::get('/', [DashboardController::class, 'index'])->name('frontend.index');
Route::get('/contact-us', [ContactController::class, 'contact'])->name('frontend.contact-us');
Route::post('/contact/store', [ContactController::class, 'contact_store'])->name('frontend.contact.store');
Route::get('/about-us', [AboutController::class, 'about_us'])->name('frontend.about-us');
Route::get('/pustak-bikri-kendra', [AboutController::class, 'pustak_bikri_kendra'])->name('frontend.pustak-bikri-kendra');
Route::get('/prachar-prasar-kendra', [AboutController::class, 'prachar_prasar_kendra'])->name('frontend.prachar-prasar-kendra');
Route::get('/gallery', [GalleryController::class, 'gallery'])->name('frontend.gallery');
Route::get('/blogs-and-news', [BlogController::class, 'blog_news'])->name('frontend.blog-news');
Route::get('/blogs-and-news-details/{slug}', [BlogController::class, 'blog_details'])->name('frontend.blog-details');
Route::get('/privacy-policy', [PrivacyPolicyController::class, 'privacy_policy'])->name('frontend.privacy-policy');
Route::get('/books-list', [BooksController::class, 'books_list'])->name('frontend.books-list');
Route::get('/book-details/{id}', [BooksController::class, 'book_details'])->name('frontend.book-details');
Route::get('/kalyan', [KalyanController::class, 'kalyan'])->name('frontend.kalyan');
Route::get('/search-all', [SearchController::class, 'search'])->name('search.all');

Route::get('lang/{locale}', [DashboardController::class, 'lang'])->name('lang');