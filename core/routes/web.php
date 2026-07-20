<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CoreController;
use App\Http\Controllers\frontend\DownloadPageController;
use App\Http\Controllers\frontend\AllFacultyController;
use App\Http\Controllers\frontend\NewsEventFrontendController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\frontend\NoticeBoardController;
use App\Http\Controllers\frontend\ResearchFrontController;
use App\Http\Controllers\frontend\LabratoryController;
use App\Http\Controllers\frontend\AcademicFrontController;
use App\Http\Controllers\frontend\ContactStoreController;
use App\Http\Controllers\frontend\IndustryController;


// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/about/history', [HomeController::class, 'history'])->name('about.history');
Route::get('/about/career', [HomeController::class, 'career'])->name('about.career');

Route::get('/about/contact', [HomeController::class, 'contact'])->name('about.contact');
Route::post('/contact/store', [ContactStoreController::class, 'storeContact'])->name('contact.store');

Route::get('/about/why-mme', [HomeController::class, 'why_mme'])->name('about.why_mme');
Route::get('/prospective-student', [HomeController::class, 'prospectiveStudent'])->name('prospective.student');
Route::get('/faqs', [HomeController::class, 'faqs'])->name('about.faq');


Route::get('/people/faculty', [AllFacultyController::class, 'faculty'])->name('people.faculty');
Route::get('/people/faculty/{id}', [AllFacultyController::class, 'facultyDetails'])->name('people.faculty.details');
Route::get('/people/roles_and_responsibilities', [AllFacultyController::class, 'RoleResponse'])->name('people.role');
Route::get('/people/support-officers', [AllFacultyController::class, 'supportOfficers'])->name('people.support_officers');
Route::get('/people/support-staff', [AllFacultyController::class, 'supportStaff'])->name('people.support_staff');
Route::get('/people/staff', [AllFacultyController::class, 'staff'])->name('people.staff');

// News & Events Routes
Route::get('/news-events', [NewsEventFrontendController::class, 'newsEvents'])->name('news-events.index');
Route::get('/news-events/{id}', [NewsEventFrontendController::class, 'newsEventDetails'])->name('news-events.details');

// Notice Board Routes
Route::get('/notice-board', [NoticeBoardController::class, 'noticeBoard'])->name('notice-board.index');
Route::get('/notice-board/{id}', [NoticeBoardController::class, 'noticeDetails'])->name('notice-board.details');

// Research Page Route
Route::get('/research/{slug}', [ResearchFrontController::class, 'researchPage'])->name('research.page');
Route::get('/research-page/{slug}', [ResearchFrontController::class, 'researchCustomPage'])->name('research.custom.page');

// Download Routes
Route::get('/downloads', [DownloadPageController::class, 'downloads'])->name('downloads.index');
Route::post('/downloads/filter', [DownloadPageController::class, 'downloadsByCategory'])
    ->name('downloads.filter');

    // Lab Page Route
Route::get('/lab/{id}', [LabratoryController::class, 'labPage'])->name('lab.page');

Route::get('/industry/{slug}', [IndustryController::class, 'indutryService'])->name('industry.service.page');

// Notice Board Routes
// Route::get('/academic/{slug}', [AcademicFrontController::class, 'academics'])->name('Academic.index');
// Route::get('/notice-board/{id}', [NoticeBoardController::class, 'noticeDetails'])->name('notice-board.details');



// Category single page
Route::get('/academic-category/{slug}',[AcademicFrontController::class, 'category'])->name('academic.category');

// Academic single page
Route::get('/academics/{slug}',[AcademicFrontController::class, 'show'])->name('academic.show');



