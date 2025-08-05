<?php

use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\CustomerComplaintController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FAQController;
use App\Http\Controllers\Admin\KnowledgeHubController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PrivacyAndTermsController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReimbursementController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\Front\AuthController;
use App\Http\Controllers\Front\HomeController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest:web')->group(function () {
    // User Auth
    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'index')->name('user.login');
        Route::post('/login-post', 'login')->name('user.login.submit');
        Route::get('/register', 'register')->name('user.register');
        Route::post('/register-post', 'store')->name('user.register.submit');
    });
});

Route::middleware('guest:admin')->prefix('admin')->group(function () {
    // Admin Auth
    Route::controller(AdminAuthController::class)->group(function () {
        Route::get('/login', 'index')->name('admin.login');
        Route::post('/login', 'login')->name('admin.login.submit');
    });
});

// Authenticated admin routes
Route::middleware(['auth:admin', 'admin'])->prefix('admin')->group(function () {
    Route::controller(AdminAuthController::class)->group(function () {
        Route::get('/profile', 'profile')->name('admin.profile');
        Route::post('/update-profile', 'updateProfile')->name('admin.profile.update');
        Route::get('/logout', 'logout')->name('admin.logout');
    });
    // Admin Dashboard Routes
    Route::controller(DashboardController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('admin.dashboard');
        // Landing Page
        Route::get('/landing-page', 'viewLandingPage')->name('admin.landing-page');
        Route::post('/update-landing-page', 'updateLandingPage')->name('admin.update.landing-page');

        // Home
        Route::get('/home', 'viewHome')->name('admin.home');
        Route::post('/update-home/{id?}', 'updateHome')->name('admin.update.home');
        Route::get('/home-content', 'viewHomeContent')->name('admin.home-content');

        // Time to Call
        Route::get('home/time-to-call', 'viewTimeToCall')->name('admin.time-to-call');
        Route::post('home/update-time-to-call', 'updateTimeToCall')->name('admin.update.time-to-call');

        // Human Error 
        Route::get('home/human-error', 'viewHumanError')->name('admin.human-error');
        Route::post('home/update-human-error', 'updateHumanError')->name('admin.update.human-error');

        // Testimonials
        Route::get('/testimonials', 'viewTestimonials')->name('admin.manage.testimonials');
        Route::get('/add/testimonial', 'createTestimonial')->name('admin.add.testimonial');
        Route::post('/store/testimonial', 'storeTestimonial')->name('admin.store.testimonial');
        Route::get('/edit/testimonial/{id}', 'editTestimonial')->name('admin.edit.testimonial');
        Route::post('/update/testimonial/{id}', 'updateTestimonial')->name('admin.update.testimonial');
        Route::get('/delete/testimonial/{id}', 'deleteTestimonial')->name('admin.delete.testimonial');
    });

    //Site Content Routes
    Route::controller(SiteContentController::class)->group(function () {
        Route::get('/site-content', 'index')->name('admin.site-content');
        Route::post('/update/site-content', 'updateContent')->name('admin.site-content.update');
        // Banners Routes
        Route::get('/banners', 'banners')->name('admin.banners');
        Route::get('/add/banner', 'create')->name('admin.add.banner');
        Route::post('/store/banner', 'store')->name('admin.store.banner');
        Route::get('/edit/banner/{id}', 'edit')->name('admin.edit.banner');
        Route::post('/update/banner/{id}', 'update')->name('admin.update.banner');
        Route::get('/delete/banner/{id}', 'delete')->name('admin.delete.banner');
    });

    // About Us Routes
    Route::controller(AboutUsController::class)->group(function () {
        Route::get('/about-us', 'index')->name('admin.manage.about-us');
        Route::post('/about-us/update/{id?}', 'updateAboutUs')->name('admin.update.about-us');

        // Meet Our Team
        Route::get('/about-us/meet-our-team', 'meetOurTeam')->name('admin.manage.meet-our-team');
        Route::get('about-us/meet-our-team/add/', 'meetOurTeamCreate')->name('admin.meet-our-team.add');
        Route::post('/about-us/meet-our-team/store', 'meetOurTeamStore')->name('admin.meet-our-team.store');
        Route::get('/about-us/meet-our-team/edit/{id}', 'meetOurTeamEdit')->name('admin.meet-our-team.edit');
        Route::post('/about-us/meet-our-team/update/{id}', 'meetOurTeamUpdate')->name('admin.meet-our-team.update');
        Route::get('/about-us/meet-our-team/delete/{id}', 'meetOurTeamDelete')->name('admin.meet-our-team.delete');

        // Who We Are
        Route::get('/about-us/who-we-are', 'whoWeAre')->name('admin.manage.who-we-are');
        Route::post('/about-us/who-we-are/update/{id?}', 'whoWeAreUpdate')->name('admin.update.who-we-are');

        // Pain Points
        Route::get('/about-us/pain-points', 'painPoints')->name('admin.manage.pain-points');
        Route::post('/about-us/pain-points/update-desc/{id?}', 'painPointsUpdateDesc')->name('admin.update.pain-points-desc');
        Route::get('/about-us/pain-points/add', 'painPointsCreate')->name('admin.pain-points.add');
        Route::post('/about-us/pain-points/store', 'painPointsStore')->name('admin.pain-points.store');
        Route::get('/about-us/pain-points/edit/{id}', 'painPointsEdit')->name('admin.pain-points.edit');
        Route::post('/about-us/pain-points/update/{id}', 'painPointsUpdate')->name('admin.pain-points.update');
        Route::get('/about-us/pain-points/delete/{id}', 'painPointsDelete')->name('admin.pain-points.delete');

        // Why we are
        Route::get('/about-us/why-we-are', 'whyWeAre')->name('admin.manage.why-we-are');
        Route::post('/about-us/why-we-are/update-image/{id?}', 'whyWeAreUpdateImage')->name('admin.update.why-we-are-image');
        Route::get('/about-us/why-we-are/add', 'whyWeAreCreate')->name('admin.why-we-are.add');
        Route::post('/about-us/why-we-are/store', 'whyWeAreStore')->name('admin.why-we-are.store');
        Route::get('/about-us/why-we-are/edit/{id}', 'whyWeAreEdit')->name('admin.why-we-are.edit');
        Route::post('/about-us/why-we-are/update/{id}', 'whyWeAreUpdate')->name('admin.why-we-are.update');
        Route::get('/about-us/why-we-are/delete/{id}', 'whyWeAreDelete')->name('admin.why-we-are.delete');
    });

    // Contact Us Routes
    Route::controller(ContactUsController::class)->group(function () {
        // Contact Us
        Route::get('/contact-us', 'index')->name('admin.manage.contact-us');
        Route::get('/contact-us/delete/{id}', 'destroy')->name('admin.delete.contact-us');
    });

    // Blog Category
    Route::controller(BlogCategoryController::class)->group(function () {
        Route::get('/blog-categories', 'index')->name('admin.manage.blog-categories');
        Route::get('/blog-categories/add', 'create')->name('admin.add.blog-categories');
        Route::post('/blog-categories/store', 'store')->name('admin.store.blog-categories');
        Route::get('/blog-categories/edit/{id}', 'edit')->name('admin.edit.blog-categories');
        Route::post('/blog-categories/update/{id}', 'update')->name('admin.update.blog-categories');
        Route::get('/blog-categories/delete/{id}', 'destroy')->name('admin.delete.blog-categories');
    });

    // Blogs Routes
    Route::controller(BlogController::class)->group(function () {
        Route::get('/blogs', 'index')->name('admin.manage.blogs');
        Route::get('/blogs/add', 'create')->name('admin.add.blogs');
        Route::post('/blogs/store', 'store')->name('admin.store.blogs');
        Route::get('/blogs/edit/{id}', 'edit')->name('admin.edit.blogs');
        Route::post('/blogs/update/{id}', 'update')->name('admin.update.blogs');
        Route::get('/blogs/delete/{id}', 'destroy')->name('admin.delete.blogs');
    });

    // Media Routes
    Route::controller(MediaController::class)->group(function () {
        // content
        Route::get('/media', 'index')->name('admin.manage.media');
        Route::post('/media/update-section/{id?}', 'storeMedia')->name('admin.update.media-section');
        Route::post('/media/update-covid-section/{id?}', 'storeCovidMedia')->name('admin.update.covid-section');

        // videos
        Route::get('/media/videos', 'videoIndex')->name('admin.manage.media-videos');
        Route::get('/media/add', 'create')->name('admin.add.media');
        Route::post('/media/store', 'store')->name('admin.store.media');
        Route::get('/media/edit/{id}', 'edit')->name('admin.edit.media');
        Route::post('/media/update/{id}', 'update')->name('admin.update.media');
        Route::get('/media/delete/{id}', 'destroy')->name('admin.delete.media');

        // FAQs
        Route::get('/media/faq', 'faqIndex')->name('admin.manage.media-faqs');
        Route::get('/media/faq/add', 'faqCreate')->name('admin.add.media-faq');
        Route::post('/media/faq/store', 'faqStore')->name('admin.store.media-faq');
        Route::get('/media/faq/edit/{id}', 'faqEdit')->name('admin.edit.media-faq');
        Route::post('/media/faq/update/{id}', 'faqUpdate')->name('admin.update.media-faq');
        Route::get('/media/faq/delete/{id}', 'faqDelete')->name('admin.delete.media-faq');
    });

    // Services
    Route::controller(ServiceController::class)->group(function () {
        Route::get('/services', 'index')->name('admin.manage.services');
        Route::get('/services/add', 'create')->name('admin.add.services');
        Route::post('/upload-image',  'ServiceImageUpload')->name('admin.upload.image');
        Route::post('/services/store', 'store')->name('admin.store.services');
        Route::get('/services/edit/{id}', 'edit')->name('admin.edit.services');
        Route::post('/services/update/{id}', 'update')->name('admin.update.services');
        Route::get('/services/delete/{id}', 'destroy')->name('admin.delete.services');
    });

    // Knowledge Hub
    Route::controller(KnowledgeHubController::class)->group(function () {
        Route::get('/knowledge-hub', 'index')->name('admin.manage.knowledge-hub');
        Route::get('/knowledge-hub/add', 'create')->name('admin.add.knowledge-hub');
        Route::post('/knowledge-hub/store', 'store')->name('admin.store.knowledge-hub');
        Route::get('/knowledge-hub/edit/{id}', 'edit')->name('admin.edit.knowledge-hub');
        Route::post('/knowledge-hub/update/{id}', 'update')->name('admin.update.knowledge-hub');
        Route::get('/knowledge-hub/delete/{id}', 'destroy')->name('admin.delete.knowledge-hub');
    });

    // Terms and Conditions Privacy Policy Routes
    Route::controller(PrivacyAndTermsController::class)->group(function () {
        Route::get('/terms-conditions', 'viewTerms')->name('admin.terms-conditions');
        Route::get('/pirvacy-policy', 'viewPrivacy')->name('admin.privacy-policy');
        Route::post('/update/terms-conditions', 'update')->name('admin.update.privacy-terms');
    });

});
// Frontend Routes

Route::controller(HomeController::class)->group(function () {
    // Route::get('/', 'index')->name('landing-page');
    Route::get('/', 'home')->name('home');
    Route::get('/about-us', 'about')->name('about-us');
    Route::get('/contact-us', 'contact')->name('contact');
    Route::post('/contact-us/store', 'storeContactUs')->name('contact.store');
    Route::get('/privacy-policy', 'privacyPolicy')->name('privacy-policy');
    Route::get('/terms-and-conditions', 'termsAndConditions')->name('terms-and-conditions');
    Route::get('/blogs', 'blogs')->name('blogs');
    Route::get('/blog-details/{slug}', 'blogDetails')->name('blog-details');
    Route::get('/blog-category-wise/{slug}', 'blogCategories')->name('blog-category');
    Route::get('/media', 'media')->name('media');
    Route::get('/services', 'services')->name('services');
    Route::get('/service-details/{slug}', 'serviceDetails')->name('service-details');
    Route::get('/knowledge-hub/{slug}', 'knowledgeHub')->name('knowledge-hub');
    Route::get('calendly', 'calendly')->name('calendly');
    Route::get('score-app', 'scoreApp')->name('score-app');

});

// Route::get('/', function () {
//     return view('welcome');
// });
