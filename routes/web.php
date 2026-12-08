<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\EngagementEnquiryController;
use App\Http\Controllers\Admin\EventPhotoController;
use App\Http\Controllers\Admin\NfpController;
use App\Http\Controllers\Admin\RankController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RewardsEnquiryController;
use App\Http\Controllers\Admin\VolunteerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AwardsController;
use App\Http\Controllers\ContactEnquiryController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\InspirationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RewardsEnquiryPublicController;
use App\Http\Controllers\ShareController;
use Illuminate\Support\Facades\Route;

Route::get('/select-country', [PageController::class, 'selectCountry'])->name('region.select');
Route::post('/select-country', [PageController::class, 'storeSelectedCountry'])->name('region.select.store');

Route::middleware('country')->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/feed', [PageController::class, 'feed'])->name('feed');
    Route::get('/volunteers', [PageController::class, 'volunteers'])->name('volunteers');
    Route::get('/the-force', [PageController::class, 'volunteers'])->name('the-force');
    Route::get('/volunteers/{volunteer}', [PageController::class, 'volunteerShow'])->name('volunteers.show');
    Route::get('/leaderboard', [PageController::class, 'leaderboard'])->name('leaderboard');
    Route::get('/rewards', [PageController::class, 'rewards'])->name('rewards');
    Route::get('/awards', [PageController::class, 'awards'])->name('awards');
    Route::get('/awards/invite/{volunteer}', [AwardsController::class, 'invite'])->middleware('signed')->name('awards.invite');
    Route::match(['get', 'post'], '/awards/{volunteer}/accept', [AwardsController::class, 'acceptCommunity'])->middleware('throttle:6,1')->name('awards.accept');
    Route::match(['get', 'post'], '/awards/{volunteer}/decline', [AwardsController::class, 'declineCommunity'])->middleware('throttle:6,1')->name('awards.decline');
    Route::get('/partner-with-us', [PageController::class, 'about'])->name('about');
    Route::get('/partner-with-us/employee-engagement', [PageController::class, 'employeeEngagement'])->name('partner.employee');
    Route::get('/partner-with-us/brand-engagement', [PageController::class, 'brandEngagement'])->name('partner.brand');
    Route::get('/problems', [PageController::class, 'problems'])->name('problems');
    Route::get('/opportunities', [PageController::class, 'opportunities'])->name('opportunities');
    Route::get('/company-profile/{company}', [PageController::class, 'companyProfile'])->name('company-profile');
    Route::get('/terms', [PageController::class, 'terms'])->name('terms');
    Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
    Route::get('/feedback', [PageController::class, 'feedback'])->name('feedback');
});

Route::post('/contact', [ContactEnquiryController::class, 'store'])->name('contact.store');
Route::post('/rewards/enquiry', [RewardsEnquiryPublicController::class, 'store'])->name('rewards.enquiry.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    Route::get('/join', [PageController::class, 'volunteerJoin'])->name('volunteer-join');
    Route::get('/join/volunteer', [PageController::class, 'volunteerJoin'])->name('join.volunteer');
    Route::get('/join/nfp', [PageController::class, 'nfpJoin'])->name('nfp-join');
    Route::get('/join/company', [PageController::class, 'companyJoin'])->name('company-join');

    Route::post('/join/volunteer', [RegisterController::class, 'volunteer'])->name('register.volunteer');
    Route::post('/join/nfp', [RegisterController::class, 'nfp'])->name('register.nfp');
    Route::post('/join/company', [RegisterController::class, 'company'])->name('register.company');
});

Route::redirect('/nfp-join', '/join/nfp');
Route::redirect('/company-join', '/join/company');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:volunteer'])->group(function () {
    Route::get('/profile', [PageController::class, 'profile'])->name('profile');
    Route::get('/profile/document', [ProfileController::class, 'showDocument'])->name('profile.document.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/document', [ProfileController::class, 'storeDocument'])->name('profile.document.store');
    Route::post('/profile/gallery', [ProfileController::class, 'storeGallery'])->name('profile.gallery.store');
    Route::delete('/profile/gallery/{photo}', [ProfileController::class, 'destroyGalleryPhoto'])->name('profile.gallery.destroy');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    Route::put('/activities/{activity}', [ActivityController::class, 'update'])->name('activities.update');
    Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');
    Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/shares', [ShareController::class, 'store'])->name('shares.store');
    Route::post('/activities/{activity}/inspire', [InspirationController::class, 'toggle'])->name('inspirations.toggle');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read', [NotificationController::class, 'markAllRead'])->name('notifications.read');
});

Route::middleware(['auth', 'role:nfp'])->group(function () {
    Route::get('/nfp-dashboard', [PageController::class, 'nfpDashboard'])->name('nfp-dashboard');
});

Route::middleware(['auth', 'role:company'])->group(function () {
    Route::get('/company-dashboard', [PageController::class, 'companyDashboard'])->name('company-dashboard');
});

Route::redirect('/admin', '/admin/dashboard');

Route::get('/admin/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');
    Route::get('/admin/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::prefix('/admin/reports')->name('admin.reports.')->controller(ReportController::class)->group(function () {
        Route::get('/hours-by-cause', 'hoursByCause')->name('hours-cause');
        Route::get('/hours-by-nfp', 'hoursByNfp')->name('hours-nfp');
        Route::get('/hours-by-company', 'hoursByCompany')->name('hours-company');
        Route::get('/donations-by-cause', 'donationsByCause')->name('donations-cause');
        Route::get('/donations-by-nfp', 'donationsByNfp')->name('donations-nfp');
    });
    Route::resource('/admin/volunteers', VolunteerController::class)->names('admin.volunteers');
    Route::get('/admin/volunteers/{volunteer}/document', [VolunteerController::class, 'showDocument'])->name('admin.volunteers.document.show');
    Route::put('/admin/volunteers/{volunteer}/document', [VolunteerController::class, 'updateDocument'])->name('admin.volunteers.document.update');
    Route::resource('/admin/companies', CompanyController::class)->names('admin.companies');
    Route::resource('/admin/nfps', NfpController::class)->names('admin.nfps');
    Route::resource('/admin/ranks', RankController::class)->names('admin.ranks');
    Route::resource('/admin/enquiries', RewardsEnquiryController::class)->parameters(['enquiries' => 'enquiry'])->names('admin.enquiries');
    Route::resource('/admin/engagement-enquiries', EngagementEnquiryController::class)
        ->parameters(['engagement-enquiries' => 'contactEnquiry'])
        ->names('admin.engagement-enquiries')
        ->except(['show']);
    Route::get('/admin/certificates', [CertificateController::class, 'index'])->name('admin.certificates.index');
    Route::put('/admin/certificates/{activity}', [CertificateController::class, 'update'])->name('admin.certificates.update');
    Route::post('/admin/certificates/{activity}/generate', [CertificateController::class, 'generate'])->name('admin.certificates.generate');
    Route::post('/admin/certificates/{activity}/invite', [CertificateController::class, 'sendInvite'])->name('admin.certificates.invite');
    Route::post('/admin/certificates/send-invites', [CertificateController::class, 'sendInvites'])->name('admin.certificates.send-invites');
    Route::get('/admin/event-photos', [EventPhotoController::class, 'index'])->name('admin.event-photos.index');
    Route::post('/admin/event-photos', [EventPhotoController::class, 'store'])->name('admin.event-photos.store');
    Route::delete('/admin/event-photos/{eventPhoto}', [EventPhotoController::class, 'destroy'])->name('admin.event-photos.destroy');
});
