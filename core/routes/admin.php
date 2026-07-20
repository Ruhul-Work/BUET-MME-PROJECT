<?php

use App\Http\Controllers\admin\AcademicController;
use App\Http\Controllers\admin\BranchController;
use App\Http\Controllers\admin\BranchSwitchController;
use App\Http\Controllers\admin\AcademicCategoryController;
use App\Http\Controllers\admin\CourseController;
use App\Http\Controllers\admin\FacultyController;
use App\Http\Controllers\admin\StaffController;
use App\Http\Controllers\admin\FirewallController;
use App\Http\Controllers\admin\PartnerController;
use App\Http\Controllers\admin\NoticeCategoryController;
use App\Http\Controllers\admin\NoticeController;
use App\Http\Controllers\admin\LabController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\DownloadController;
use App\Http\Controllers\admin\FacultyDesignationController;
use App\Http\Controllers\admin\GalleryController;
use App\Http\Controllers\admin\SettingsController;
use App\Http\Controllers\admin\PermissionController;
use App\Http\Controllers\admin\ResearchController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\SubCategoryController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\NewsEventController;
use App\Http\Controllers\admin\UserPermissionController;
use App\Http\Controllers\admin\CourseCategoryController;
use App\Http\Controllers\admin\DownloadCategoryController;
use App\Http\Controllers\admin\ResearchPageController;
use App\Http\Controllers\admin\ServiceGalleryController;
use App\Http\Controllers\admin\IndustryServiceController;
use App\Http\Controllers\admin\ContactController;


use App\Models\Gallery;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'perm'])->group(function () {
    // ←(Perm) একবার দিলেই গ্রুপের সব রুটে অটো ability detect হবে

    // ==== User Management Route====
    Route::prefix('usermanage')->name('usermanage.')->group(function () {
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('users/list', [UserController::class, 'listAjax'])->name('users.list.ajax');
        // Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('users-roles', [UserController::class, 'rolesForSelect'])->name('users.roles');
        Route::get('users/{encrypted}/profile', [UserController::class, 'showProfile'])->name('users.profile');
        Route::get('users/{user}/edit-modal', [UserController::class, 'editModal'])->name('users.edit.modal');

        //=== Individual User Permission Overrides
        Route::get('users/{encrypted}/userpermission', [UserPermissionController::class, 'edit'])
            ->name('userspermission.edit');

        Route::post('users/{encrypted}/userpermission', [UserPermissionController::class, 'update'])
            ->name('userspermission.update');
    });

    // === RBAC (Role & Permission routes)===
    Route::prefix('rbac')->name('rbac.')->group(function () {

        // === RBAC (Permission routes)====
        Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::get('permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
        Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store');
        Route::post('permissions/{permission}/routes', [PermissionController::class, 'attachRoute'])->name('permissions.routes.attach');
        Route::delete('permissions/{permission}/routes/{routeName}', [PermissionController::class, 'detachRoute'])->name('permissions.routes.detach');
        Route::post('permissions/list', [PermissionController::class, 'listAjax'])->name('permissions.list.ajax');
        Route::get('permissions/modules', [PermissionController::class, 'modules'])->name('permissions.modules');
        Route::get('permissions/routes/suggest', [PermissionController::class, 'routesSuggest'])->name('permissions.routes.suggest');
        Route::get('permissions/{permission}', [PermissionController::class, 'edit'])->name('permissions.edit');
        Route::put('permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update');
        Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');

        // === RBAC (Role routes)====
        Route::get('role', [RoleController::class, 'index'])->name('role.index');
        //role matrix Save (bulk upsert)
        Route::post('role/save', [RoleController::class, 'save'])->name('role.save');
        Route::post('role', [RoleController::class, 'store'])->name('role.store');
        Route::get('role/list', [RoleController::class, 'list'])->name('role.list');
        Route::post('role/list', [RoleController::class, 'listAjax'])->name('role.list.ajax');
        Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('role.edit');
        Route::put('roles/{role}', [RoleController::class, 'update'])->name('role.update');
        Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('role.destroy');
        Route::get('roles/{role}/matrix', [RoleController::class, 'matrix'])->name('role.matrix');
        Route::post('roles/{role}/matrix', [RoleController::class, 'matrixSave'])->name('role.matrix.save');
    });

    Route::prefix('security')->name('security.')->group(function () {
        Route::get('firewall', [FirewallController::class, 'index'])->name('firewall.index');
        Route::post('firewall/list', [FirewallController::class, 'listAjax'])->name('firewall.list.ajax');
        Route::post('firewall', [FirewallController::class, 'store'])->name('firewall.store');
        Route::post('firewall/{rule}/toggle', [FirewallController::class, 'toggle'])->name('firewall.toggle');
        Route::delete('firewall/{rule}', [FirewallController::class, 'destroy'])->name('firewall.destroy');
    });

    // Branch Management(Ruhul Amin)

    Route::prefix('org')->name('org.')->group(function () {

        Route::get('branches', [BranchController::class, 'index'])->name('branches.index');
        Route::get('branches/create-modal', [BranchController::class, 'createModal'])->name('branches.createModal');
        Route::post('branches/list', [BranchController::class, 'listAjax'])->name('branches.list.ajax');
        Route::post('branches', [BranchController::class, 'store'])->name('branches.store');
        Route::get('branches/{branch}/edit-modal', [BranchController::class, 'editModal'])->whereNumber('branch')->name('branches.editModal');
        Route::get('branches/{branch}', [BranchController::class, 'show'])->name('branches.show');
        Route::put('branches/{branch}', [BranchController::class, 'update'])->name('branches.update');
        Route::delete('branches/{branch}', [BranchController::class, 'destroy'])->name('branches.destroy');

        Route::post('branch/switch', [BranchSwitchController::class, 'switch'])->name('branch.switch');
    });

    //Sujit
    // Course Management

    Route::prefix('program')->name('program.')->group(function () {

        Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
        Route::get('courses/create-modal', [CourseController::class, 'createModal'])->name('courses.createModal');
        Route::post('courses/list', [CourseController::class, 'listAjax'])->name('courses.list.ajax');
        Route::post('courses', [CourseController::class, 'store'])->name('courses.store');
        Route::get('courses/{course}/edit-modal', [CourseController::class, 'editModal'])->whereNumber('course')->name('courses.editModal');
        Route::get('courses/{course}', [CourseController::class, 'show'])->name('courses.show');
        Route::put('courses/{course}', [CourseController::class, 'update'])->name('courses.update');
        Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

        Route::post('courses/check-slug', [CourseController::class, 'checkSlug'])->name('courses.checkSlug');
    });


     //course category routes
    Route::prefix('program')->name('program.')->group(function () {

        Route::get('courseCategories', [CourseCategoryController::class, 'index'])->name('courseCategories.index');
        Route::get('courseCategories/create-modal', [CourseCategoryController::class, 'createModal'])->name('courseCategories.createModal');
        Route::post('courseCategories/list', [CourseCategoryController::class, 'listAjax'])->name('courseCategories.list.ajax');
        Route::post('courseCategories', [CourseCategoryController::class, 'store'])->name('courseCategories.store');
        Route::get('courseCategories/{courseCategory}/edit-modal', [CourseCategoryController::class, 'editModal'])->whereNumber('courseCategory')->name('courseCategories.editModal');
        Route::get('courseCategories/{courseCategory}', [CourseCategoryController::class, 'show'])->name('courseCategories.show');
        Route::put('courseCategories/{courseCategory}', [CourseCategoryController::class, 'update'])->name('courseCategories.update');
        Route::delete('courseCategories/{courseCategory}', [CourseCategoryController::class, 'destroy'])->name('courseCategories.destroy');
        Route::get('courseCategories/select2/all', [CourseCategoryController::class, 'select2'])->name('courseCategories.select2');
    });

    // Research Management
    Route::prefix('program')->name('defense.')->group(function () {

        Route::get('/research-project', [ResearchController::class, 'index'])->name('research.index');
        Route::get('research-project/create', [ResearchController::class, 'create'])->name('research.create');
        Route::post('research-project/list', [ResearchController::class, 'listAjax'])->name('research.list.ajax');
        Route::post('research-project', [ResearchController::class, 'store'])->name('research.store');
        Route::get('research-project/{research}/edit', [ResearchController::class, 'edit'])->whereNumber('course')->name('research.edit');
        Route::get('research-project/{research}', [ResearchController::class, 'show'])->name('research.show');
        Route::put('research-project/{research}', [ResearchController::class, 'update'])->name('research.update');
        Route::delete('research-project/{research}', [ResearchController::class, 'destroy'])->name('research.destroy');

        Route::post('research-project/check-slug', [ResearchController::class, 'checkSlug'])->name('research.checkSlug');
    });

        // Research page Management
    Route::prefix('program')->name('research.')->group(function () {

        Route::get('/research-page', [ResearchPageController::class, 'index'])->name('page.index');
        Route::get('research-page/create', [ResearchPageController::class, 'create'])->name('page.create');
        Route::post('research-page/list', [ResearchPageController::class, 'listAjax'])->name('page.list.ajax');
        Route::post('research-page', [ResearchPageController::class, 'store'])->name('page.store');
        Route::get('research-page/{research_page}/edit', [ResearchPageController::class, 'edit'])->whereNumber('research_page')->name('page.edit');
        Route::put('research-page/{research_page}', [ResearchPageController::class, 'update'])->name('page.update');
        Route::delete('research-page/{research_page}', [ResearchPageController::class, 'destroy'])->name('page.destroy');
         Route::post('research-page/check-slug', [ResearchPageController::class, 'checkSlug'])->name('research.checkSlug');
    });



     //Designation Management
    Route::prefix('designation')->group(function () {

        Route::get('designations', [FacultyDesignationController::class, 'index'])->name('designation.index');
        Route::get('create-modal', [FacultyDesignationController::class, 'createModal'])->name('designation.createModal');
        Route::post('list', [FacultyDesignationController::class, 'listAjax'])->name('designation.list.ajax');
        Route::post('designation', [FacultyDesignationController::class, 'store'])->name('designation.store');
        Route::get('edit-modal/{designation}', [FacultyDesignationController::class, 'editModal'])->whereNumber('designation')->name('designation.editModal');
        Route::put('{designation}', [FacultyDesignationController::class, 'update'])->name('designation.update');
        Route::delete('delete/{designation}', [FacultyDesignationController::class, 'destroy'])->name('designation.destroy');
        Route::get('designation/select2', [FacultyDesignationController::class, 'select2'])->name('designation.select2');

    });


    // Faculty Management
    Route::prefix('faculty')->group(function () {

        Route::get('faculties', [FacultyController::class, 'index'])->name('faculty.index');
        Route::get('faculties/create', [FacultyController::class, 'create'])->name('faculty.create');
        Route::post('faculties/list', [FacultyController::class, 'listAjax'])->name('faculty.list.ajax');
        Route::post('faculties', [FacultyController::class, 'store'])->name('faculty.store');
        Route::get('faculties/{faculty}/edit', [FacultyController::class, 'edit'])->whereNumber('faculty')->name('faculty.edit');
        Route::get('faculties/{faculty}', [FacultyController::class, 'show'])->name('faculty.show');
        Route::put('faculties/{faculty}', [FacultyController::class, 'update'])->name('faculty.update');
        Route::delete('faculties/{faculty}', [FacultyController::class, 'destroy'])->name('faculty.destroy');
        Route::get('faculties/select2', [FacultyController::class, 'select2'])->name('faculty.select2');
    });

    //Staff Management
    Route::prefix('member')->group(function () {

        Route::get('/support-staff', [StaffController::class, 'index'])->name('staff.index');
        Route::get('staffs/create', [StaffController::class, 'create'])->name('staff.create');
        Route::post('staffs/list', [StaffController::class, 'listAjax'])->name('staff.list.ajax');
        Route::post('staffs', [StaffController::class, 'store'])->name('staff.store');
        Route::get('staffs/{staff}/edit', [StaffController::class, 'edit'])->whereNumber('staff')->name('staff.edit');
        Route::get('staffs/{staff}', [StaffController::class, 'show'])->name('staff.show');
        Route::put('staffs/{staff}', [StaffController::class, 'update'])->name('staff.update');
        Route::delete('staffs/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');
    });

    //partner's
    Route::prefix('partnership')->group(function () {

        Route::get('', [PartnerController::class, 'index'])->name('partners.index');
        Route::get('partners/create', [PartnerController::class, 'create'])->name('partners.create');
        Route::post('partners/list', [PartnerController::class, 'listAjax'])->name('partners.list.ajax');
        Route::post('partners', [PartnerController::class, 'store'])->name('partners.store');
        Route::get('partners/{partner}/edit', [PartnerController::class, 'edit'])->whereNumber('partner')->name('partners.edit');
        Route::get('partners/{partner}', [PartnerController::class, 'show'])->name('partners.show');
        Route::put('partner/s{partner}', [PartnerController::class, 'update'])->name('partners.update');
        Route::delete('partners/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');
    });

    //Category Management
    Route::prefix('academic')->group(function () {

        Route::get('/categories', [AcademicCategoryController::class, 'index'])->name('category.index');
        Route::get('categories/create', [AcademicCategoryController::class, 'create'])->name('category.create');
        Route::post('categories/list', [AcademicCategoryController::class, 'listAjax'])->name('category.list.ajax');
        Route::post('categories', [AcademicCategoryController::class, 'store'])->name('category.store');
        // use slug for binding — no whereNumber()
        Route::get('categories/{category:slug}/edit', [AcademicCategoryController::class, 'edit'])->name('category.edit');
        Route::get('categories/{category:slug}', [AcademicCategoryController::class, 'show'])->name('category.show');
        Route::put('categories/{category:slug}/update', [AcademicCategoryController::class, 'update'])->name('category.update');
        Route::delete('categories/{category:slug}', [AcademicCategoryController::class, 'destroy'])->name('category.destroy');
    });

    //Sub Category Management
    Route::prefix('academic')->group(function () {

        Route::get('/sub-categories', [SubCategoryController::class, 'index'])->name('sub.category.index');
        Route::get('sub-categories/create', [SubCategoryController::class, 'create'])->name('sub.category.create');
        Route::post('sub-categories/list', [SubCategoryController::class, 'listAjax'])->name('sub.category.list.ajax');
        Route::post('sub-categories', [SubCategoryController::class, 'store'])->name('sub.category.store');

        // use slug-based binding; DO NOT use whereNumber() here
        Route::get('sub-categories/{subcategory:slug}/edit', [SubCategoryController::class, 'edit'])->name('sub.category.edit');
        Route::get('sub-categories/{subcategory:slug}', [SubCategoryController::class, 'show'])->name('sub.category.show');
        Route::put('sub-categories/{subcategory:slug}/update', [SubCategoryController::class, 'update'])->name('sub.category.update');
        Route::delete('sub-categories/{subcategory:slug}', [SubCategoryController::class, 'destroy'])->name('sub.category.destroy');
    });


    //Academic Management
    Route::prefix('academic')->group(function () {

        Route::get('/academics', [AcademicController::class, 'index'])->name('academic.index');
        Route::get('academics/create', [AcademicController::class, 'create'])->name('academic.create');
        Route::post('academics/list', [AcademicController::class, 'listAjax'])->name('academic.list.ajax');
        Route::post('academics', [AcademicController::class, 'store'])->name('academic.store');

        // slug-based binding; DO NOT use whereNumber()
        Route::get('academics/{academic}/edit', [AcademicController::class, 'edit'])->name('academic.edit');
        Route::get('academics/{academic:slug}', [AcademicController::class, 'show'])->name('academic.show');
        Route::put('academics/{academic}/update', [AcademicController::class, 'update'])->name('academic.update');
        Route::delete('academics/{academic}', [AcademicController::class, 'destroy'])->name('academic.destroy');
        Route::get('academics/select2', [AcademicController::class, 'select2'])->name('academic.select2');
        //Route::get('select/academics/select22', [AcademicController::class, 'catselect2'])->name('academic.catselect2');

        // Return subcategories for a given category (AJAX)
        Route::get('academics/subcategories/{category}', [AcademicController::class, 'subcategoriesByCategory'])->name('academic.subcategories');
        //Route::get('/get-subcategories', [AcademicCategoryController::class, 'getSubcategories'])->name('get.subcategories');
    });


    //NoticeCategory Management
    Route::prefix('notice-category')->group(function () {

        Route::get('categories', [NoticeCategoryController::class, 'index'])->name('noticeCategory.index');
        Route::get('create-modal', [NoticeCategoryController::class, 'createModal'])->name('noticeCategory.createModal');
        Route::post('list', [NoticeCategoryController::class, 'listAjax'])->name('noticeCategory.list.ajax');
        Route::post('category', [NoticeCategoryController::class, 'store'])->name('noticeCategory.store');
        Route::get('edit-modal/{noticeCategory}', [NoticeCategoryController::class, 'editModal'])->whereNumber('noticeCategory')->name('noticeCategory.editModal');
        Route::get('{noticeCategory}', [NoticeCategoryController::class, 'show'])->name('noticeCategory.show');
        Route::put('{noticeCategory}', [NoticeCategoryController::class, 'update'])->name('noticeCategory.update');
        Route::delete('delete/{noticeCategory}', [NoticeCategoryController::class, 'destroy'])->name('noticeCategory.destroy');
        Route::get('categories/select2', [NoticeCategoryController::class, 'select2'])->name('noticeCategory.select2');
    });

  //Notice Management
    Route::prefix('notice')->group(function () {

        Route::get('notices', [NoticeController::class, 'index'])->name('notice.index');
        Route::get('create', [NoticeController::class, 'create'])->name('notice.create');
        Route::post('list', [NoticeController::class, 'listAjax'])->name('notice.list.ajax');
        Route::post('create', [NoticeController::class, 'store'])->name('notice.store');
        Route::get('edit/{notice}', [NoticeController::class, 'edit'])->whereNumber('notice')->name('notice.edit');
        Route::get('view/{notice}', [NoticeController::class, 'show'])->name('notice.show');
        Route::put('update/{notice}', [NoticeController::class, 'update'])->name('notice.update');
        Route::delete('delete/{notice}', [NoticeController::class, 'destroy'])->name('notice.destroy');

    });
    //lab Management
   Route::prefix('lab')->group(function () {

        Route::get('/', [LabController::class, 'index'])->name('lab.index');
        Route::get('lab/create', [LabController::class, 'create'])->name('lab.create');
        Route::post('list', [LabController::class, 'listAjax'])->name('lab.list.ajax');
        Route::post('store', [LabController::class, 'store'])->name('lab.store');
        Route::get('edit/{lab}', [LabController::class, 'edit'])->whereNumber('lab')->name('lab.edit');
        Route::get('view/{lab}', [LabController::class, 'show'])->name('lab.show');
        Route::put('update/{lab}', [LabController::class, 'update'])->name('lab.update');
        Route::delete('delete/{lab}', [LabController::class, 'destroy'])->name('lab.destroy');
    });
    //banner Management
    Route::prefix('banner')->group(function () {

        Route::get('banners', [BannerController::class, 'index'])->name('banner.index');
        Route::get('create-modal', [BannerController::class, 'createModal'])->name('banner.createModal');
        Route::post('list', [BannerController::class, 'listAjax'])->name('banner.list.ajax');
        Route::post('create', [BannerController::class, 'store'])->name('banner.store');
        Route::get('edit-modal/{banner}', [BannerController::class, 'editModal'])->whereNumber('banner')->name('banner.editModal');
        Route::get('view/{banner}', [BannerController::class, 'show'])->name('banner.show');
        Route::put('update/{banner}', [BannerController::class, 'update'])->name('banner.update');
        Route::delete('delete/{banner}', [BannerController::class, 'destroy'])->name('banner.destroy');
    });

    // Route::prefix('all-galleries')->group(function () {

    //     Route::get('gallery', [GalleryController::class, 'index'])->name('gallery.index');
    //     Route::get('create-modal', [GalleryController::class, 'createModal'])->name('gallery.createModal');
    //     Route::post('list', [GalleryController::class, 'listAjax'])->name('gallery.list.ajax');
    //     Route::post('create', [GalleryController::class, 'store'])->name('gallery.store');
    //     Route::get('edit-modal/{gallery}', [GalleryController::class, 'editModal'])->whereNumber('gallery')->name('gallery.editModal');
    //     Route::get('view/{gallery}', [GalleryController::class, 'show'])->name('gallery.show');
    //     Route::put('update/{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
    //     Route::delete('delete/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
    // });

  //Gallery
    Route::prefix('all-galleries')->group(function () {

        Route::get('', [GalleryController::class, 'index'])->name('gallery.index');
        Route::get('galleries/create', [GalleryController::class, 'create'])->name('gallery.create');
        Route::post('galleries/list', [GalleryController::class, 'listAjax'])->name('gallery.list.ajax');
        Route::post('galleries', [GalleryController::class, 'store'])->name('gallery.store');
        Route::get('galleries/{gallery}/edit', [GalleryController::class, 'edit'])->whereNumber('gallery')->name('gallery.edit');
        Route::get('galleries/{gallery}', [GalleryController::class, 'show'])->name('gallery.show');
        Route::put('galleries/s{gallery}', [GalleryController::class, 'update'])->name('gallery.update');
        Route::delete('galleries/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
    });
    //News & Events
    Route::prefix('all-news-events')->group(function () {

        Route::get('', [NewsEventController::class, 'index'])->name('news.index');
        Route::get('news/create', [NewsEventController::class, 'create'])->name('news.create');
        Route::post('news/list', [NewsEventController::class, 'listAjax'])->name('news.list.ajax');
        Route::post('news', [NewsEventController::class, 'store'])->name('news.store');
        Route::get('news/{news}/edit', [NewsEventController::class, 'edit'])->whereNumber('news')->name('news.edit');
        Route::get('news/{news}', [NewsEventController::class, 'show'])->name('news.show');
        Route::put('news/{news}', [NewsEventController::class, 'update'])->name('news.update');
        Route::delete('news/{news}', [NewsEventController::class, 'destroy'])->name('news.destroy');
    });

    //downloads Management
    Route::prefix('downloads')->group(function () {

        Route::get('downloads', [DownloadController::class, 'index'])->name('downloadfile.index');
        Route::get('create-modal', [DownloadController::class, 'createModal'])->name('downloads.createModal');
        Route::post('list', [DownloadController::class, 'listAjax'])->name('downloads.list.ajax');
        Route::post('create', [DownloadController::class, 'store'])->name('downloads.store');
        Route::get('edit-modal/{downloads}', [DownloadController::class, 'editModal'])->whereNumber('downloads')->name('downloads.editModal');
        Route::get('view/{downloads}', [DownloadController::class, 'show'])->name('downloads.show');
        Route::put('update/{downloads}', [DownloadController::class, 'update'])->name('downloads.update');
        Route::delete('delete/{downloads}', [DownloadController::class, 'destroy'])->name('downloads.destroy');
    });



    //downloads category Management
    Route::prefix('downloadCategory')->group(function () {

        Route::get('downloads-categories', [DownloadCategoryController::class, 'index'])->name('downloadCategory.index');
        Route::get('create-modal', [DownloadCategoryController::class, 'createModal'])->name('downloadCategory.createModal');
        Route::post('list', [DownloadCategoryController::class, 'listAjax'])->name('downloadCategory.list.ajax');
        Route::post('create', [DownloadCategoryController::class, 'store'])->name('downloadCategory.store');
        Route::get('edit-modal/{downloadCategory}', [DownloadCategoryController::class, 'editModal'])->whereNumber('downloadCategory')->name('downloadCategory.editModal');
        Route::get('view/{downloadCategory}', [DownloadCategoryController::class, 'show'])->name('downloadCategory.show');
        Route::put('update/{downloadCategory}', [DownloadCategoryController::class, 'update'])->name('downloadCategory.update');
        Route::delete('delete/{downloadCategory}', [DownloadCategoryController::class, 'destroy'])->name('downloadCategory.destroy');
        Route::get('downloads-categories/select2/search', [DownloadCategoryController::class, 'select2'])->name('downloadCategory.select2');
    });

    //settings Management
    Route::prefix('settings')->group(function () {

        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::get('create-modal', [SettingsController::class, 'createModal'])->name('settings.create');
        Route::post('list', [SettingsController::class, 'listAjax'])->name('settings.list.ajax');
        Route::post('create', [SettingsController::class, 'store'])->name('settings.store');
        Route::get('edit-modal/{settings}', [SettingsController::class, 'editModal'])->whereNumber('settings')->name('settings.editModal');
        Route::get('view/{settings}', [SettingsController::class, 'show'])->name('settings.show');
        Route::put('update/{settings}', [SettingsController::class, 'update'])->name('settings.update');
        Route::delete('delete/{settings}', [SettingsController::class, 'destroy'])->name('settings.destroy');

    });



        // Industry Service Management
    Route::prefix('all-services')->group(function () {

        Route::get('industry-service', [IndustryServiceController::class, 'index'])->name('industryService.index');
        Route::get('industry-service/create', [IndustryServiceController::class, 'create'])->name('industryService.create');
        Route::post('industry-service/list', [IndustryServiceController::class, 'listAjax'])->name('industryService.list.ajax');
        Route::post('industry-service', [IndustryServiceController::class, 'store'])->name('industryService.store');
        Route::get('industry-service/{service}/edit', [IndustryServiceController::class, 'edit'])->whereNumber('service')->name('industryService.edit');
        //Route::get('industry-service/{service}', [IndustryServiceController::class, 'show'])->name('industryService.show');
        Route::put('industry-service/{service}', [IndustryServiceController::class, 'update'])->name('industryService.update');
        Route::delete('industry-service/{service}', [IndustryServiceController::class, 'destroy'])->name('industryService.destroy');
    });

    //serviceGallery
    Route::prefix('service-gallery')->name('serviceGallery.')->group(function () {

        Route::get('/', [ServiceGalleryController::class, 'index'])->name('index');
        Route::get('/create', [ServiceGalleryController::class, 'create'])->name('create');
        Route::post('/list', [ServiceGalleryController::class, 'listAjax'])->name('list.ajax');
        Route::post('/', [ServiceGalleryController::class, 'store'])->name('store');
        //Route::get('/{gallery}', [ServiceGalleryController::class, 'show'])->whereNumber('gallery')->name('show');
        Route::get('/{gallery}/edit', [ServiceGalleryController::class, 'edit'])->whereNumber('gallery')->name('edit');
        Route::put('/{gallery}', [ServiceGalleryController::class, 'update'])->whereNumber('gallery')->name('update');
        Route::delete('/{gallery}', [ServiceGalleryController::class, 'destroy'])->name('destroy');
    });


    //Contact
    Route::group(['prefix' => 'contacts'], function () {
        Route::get('/', [ContactController::class, 'index'])->name('contact.index');
        Route::post('/list', [ContactController::class, 'listAjax'])->name('contact.list.ajax');
        Route::delete('/contact/{id}', [ContactController::class, 'destroy'])->name('contact.destroy');

        // Route::post('/update-status', [ContactController::class, 'updateStatus'])->name('contact.updateStatus');
    });

});






