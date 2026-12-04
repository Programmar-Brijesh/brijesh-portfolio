<?php

use App\Http\Controllers\Admin\AdminPasswordController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\Admin\MailSettingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| Admin Authentication & Management Routes
|--------------------------------------------------------------------------
| No public registration routes are defined.
| Only users explicitly authorized with is_admin=true may authenticate.
| All admin dashboard and management routes are protected by AdminMiddleware.
*/

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Admin Routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/login-store', [AuthController::class, 'login'])->name('login.store');

    // Guest Password Recovery Routes
    Route::get('/forgot-password', [AdminPasswordController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AdminPasswordController::class, 'sendResetLinkEmail'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AdminPasswordController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AdminPasswordController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');

    // Protected Admin Routes
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/change-password', [AdminPasswordController::class, 'showChangePasswordForm'])->name('password.change');
        Route::put('/change-password', [AdminPasswordController::class, 'updatePassword'])->middleware('throttle:10,1')->name('password.change.update');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/seo', [SeoController::class, 'edit'])->name('seo.edit');
        Route::put('/seo', [SeoController::class, 'update'])->name('seo.update');
        Route::get('/website-settings', [WebsiteSettingController::class, 'edit'])->name('website-settings.edit');
        Route::put('/website-settings', [WebsiteSettingController::class, 'update'])->name('website-settings.update');
        Route::get('/mail-settings', [MailSettingController::class, 'edit'])->name('mail-settings.edit');
        Route::put('/mail-settings', [MailSettingController::class, 'update'])->name('mail-settings.update');
        Route::post('/mail-settings/test', [MailSettingController::class, 'test'])->name('mail-settings.test');
        Route::post('/projects/bulk-delete', [ProjectController::class, 'bulkDestroy'])->name('projects.bulk-destroy');
        Route::patch('/projects/{project}/toggle-published', [ProjectController::class, 'togglePublished'])->name('projects.toggle-published');
        Route::patch('/projects/{project}/toggle-featured', [ProjectController::class, 'toggleFeatured'])->name('projects.toggle-featured');
        Route::resource('projects', ProjectController::class);
        Route::post('/skills/bulk-delete', [SkillController::class, 'bulkDestroy'])->name('skills.bulk-destroy');
        Route::patch('/skills/{skill}/toggle-published', [SkillController::class, 'togglePublished'])->name('skills.toggle-published');
        Route::patch('/skills/{skill}/toggle-featured', [SkillController::class, 'toggleFeatured'])->name('skills.toggle-featured');
        Route::resource('skills', SkillController::class);
        Route::post('/experiences/bulk-delete', [ExperienceController::class, 'bulkDestroy'])->name('experiences.bulk-destroy');
        Route::patch('/experiences/{experience}/toggle-published', [ExperienceController::class, 'togglePublished'])->name('experiences.toggle-published');
        Route::resource('experiences', ExperienceController::class);
        Route::post('/educations/bulk-delete', [EducationController::class, 'bulkDestroy'])->name('educations.bulk-destroy');
        Route::patch('/educations/{education}/toggle-published', [EducationController::class, 'togglePublished'])->name('educations.toggle-published');
        Route::resource('educations', EducationController::class);

        // Contact Messages Management
        Route::get('/messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{id}', [ContactMessageController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{id}/read', [ContactMessageController::class, 'toggleRead'])->name('messages.read');
        Route::delete('/messages/{id}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});
