<?php

use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CompanyDetailsController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\GalleryItemController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\PageSeoController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/', 'middleware' => ['auth', 'is_admin']], function () {

    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'adminHome'])->name('admin.dashboard');

    Route::get('/profile', [AdminProfileController::class, 'index'])->name('admin.profile');
    Route::post('/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');

    // Category crud
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/parent-categories', [CategoryController::class, 'parentCategories'])->name('parent.categories');
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])->name('category.edit');
    Route::post('/category-update', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/{id}', [CategoryController::class, 'delete'])->name('category.delete');
    Route::post('/category-status', [CategoryController::class, 'toggleStatus'])->name('category.toggleStatus');

    // Banners
    Route::get('/banner', [BannerController::class, 'index'])->name('banner.index');
    Route::post('/banner', [BannerController::class, 'store'])->name('banner.store');
    Route::get('/banner/{id}/edit', [BannerController::class, 'edit'])->name('banner.edit');
    Route::post('/banner-update', [BannerController::class, 'update'])->name('banner.update');
    Route::delete('/banner/{id}', [BannerController::class, 'delete'])->name('banner.delete');
    Route::post('/banner-status', [BannerController::class, 'toggleStatus'])->name('banner.toggleStatus');

    // Homepage / site content blocks
    Route::get('/site-content', [SiteContentController::class, 'index'])->name('siteContent.index');
    Route::post('/site-content', [SiteContentController::class, 'store'])->name('siteContent.store');
    Route::get('/site-content/{id}/edit', [SiteContentController::class, 'edit'])->name('siteContent.edit');
    Route::post('/site-content-update', [SiteContentController::class, 'update'])->name('siteContent.update');
    Route::delete('/site-content/{id}', [SiteContentController::class, 'delete'])->name('siteContent.delete');
    Route::post('/site-content-status', [SiteContentController::class, 'toggleStatus'])->name('siteContent.toggleStatus');

    // Menu items (showcase only)
    Route::get('/menu-item', [MenuItemController::class, 'index'])->name('menuItem.index');
    Route::post('/menu-item', [MenuItemController::class, 'store'])->name('menuItem.store');
    Route::get('/menu-item/{id}/edit', [MenuItemController::class, 'edit'])->name('menuItem.edit');
    Route::post('/menu-item-update', [MenuItemController::class, 'update'])->name('menuItem.update');
    Route::delete('/menu-item/{id}', [MenuItemController::class, 'delete'])->name('menuItem.delete');
    Route::post('/menu-item-status', [MenuItemController::class, 'toggleStatus'])->name('menuItem.toggleStatus');

    // Locations
    Route::get('/location', [LocationController::class, 'index'])->name('location.index');
    Route::post('/location', [LocationController::class, 'store'])->name('location.store');
    Route::get('/location/{id}/edit', [LocationController::class, 'edit'])->name('location.edit');
    Route::post('/location-update', [LocationController::class, 'update'])->name('location.update');
    Route::delete('/location/{id}', [LocationController::class, 'delete'])->name('location.delete');
    Route::post('/location-status', [LocationController::class, 'toggleStatus'])->name('location.toggleStatus');

    // Gallery
    Route::get('/gallery', [GalleryItemController::class, 'index'])->name('gallery.index');
    Route::post('/gallery', [GalleryItemController::class, 'store'])->name('gallery.store');
    Route::get('/gallery/{id}/edit', [GalleryItemController::class, 'edit'])->name('gallery.edit');
    Route::post('/gallery-update', [GalleryItemController::class, 'update'])->name('gallery.update');
    Route::delete('/gallery/{id}', [GalleryItemController::class, 'delete'])->name('gallery.delete');
    Route::post('/gallery-status', [GalleryItemController::class, 'toggleStatus'])->name('gallery.toggleStatus');

    // Promotions
    Route::get('/promotion', [PromotionController::class, 'index'])->name('promotion.index');
    Route::post('/promotion', [PromotionController::class, 'store'])->name('promotion.store');
    Route::get('/promotion/{id}/edit', [PromotionController::class, 'edit'])->name('promotion.edit');
    Route::post('/promotion-update', [PromotionController::class, 'update'])->name('promotion.update');
    Route::delete('/promotion/{id}', [PromotionController::class, 'delete'])->name('promotion.delete');
    Route::post('/promotion-status', [PromotionController::class, 'toggleStatus'])->name('promotion.toggleStatus');

    // Offers
    Route::get('/offer', [OfferController::class, 'index'])->name('offer.index');
    Route::post('/offer', [OfferController::class, 'store'])->name('offer.store');
    Route::get('/offer/{id}/edit', [OfferController::class, 'edit'])->name('offer.edit');
    Route::post('/offer-update', [OfferController::class, 'update'])->name('offer.update');
    Route::delete('/offer/{id}', [OfferController::class, 'delete'])->name('offer.delete');
    Route::post('/offer-status', [OfferController::class, 'toggleStatus'])->name('offer.toggleStatus');

    // Testimonials
    Route::get('/testimonial', [TestimonialController::class, 'index'])->name('testimonial.index');
    Route::post('/testimonial', [TestimonialController::class, 'store'])->name('testimonial.store');
    Route::get('/testimonial/{id}/edit', [TestimonialController::class, 'edit'])->name('testimonial.edit');
    Route::post('/testimonial-update', [TestimonialController::class, 'update'])->name('testimonial.update');
    Route::delete('/testimonial/{id}', [TestimonialController::class, 'delete'])->name('testimonial.delete');
    Route::post('/testimonial-status', [TestimonialController::class, 'toggleStatus'])->name('testimonial.toggleStatus');

    // Contact messages
    Route::get('/contact-message', [ContactMessageController::class, 'index'])->name('contactMessage.index');
    Route::get('/contact-message/{id}/edit', [ContactMessageController::class, 'edit'])->name('contactMessage.edit');
    Route::delete('/contact-message/{id}', [ContactMessageController::class, 'delete'])->name('contactMessage.delete');
    Route::post('/contact-message-status', [ContactMessageController::class, 'toggleStatus'])->name('contactMessage.toggleStatus');

    // Newsletter subscribers
    Route::get('/subscriber', [SubscriberController::class, 'index'])->name('subscriber.index');
    Route::get('/subscriber/{id}/edit', [SubscriberController::class, 'edit'])->name('subscriber.edit');
    Route::post('/subscriber-update', [SubscriberController::class, 'update'])->name('subscriber.update');
    Route::delete('/subscriber/{id}', [SubscriberController::class, 'delete'])->name('subscriber.delete');
    Route::post('/subscriber-status', [SubscriberController::class, 'toggleStatus'])->name('subscriber.toggleStatus');

    // Company Details
    Route::get('/company-details', [CompanyDetailsController::class, 'index'])->name('companyDetails');
    Route::post('/company-details', [CompanyDetailsController::class, 'update'])->name('companyDetails.update');

    // Page SEO
    Route::get('/page-seo', [PageSeoController::class, 'index'])->name('page-seo.index');
    Route::post('/page-seo/update', [PageSeoController::class, 'update'])->name('page-seo.update');
    Route::get('/page-seo/{id}/edit', [PageSeoController::class, 'edit'])->name('page-seo.edit');
});
