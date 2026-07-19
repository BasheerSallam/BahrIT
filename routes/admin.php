<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SolutionController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\AdminLogController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CourseSessionController;
use App\Http\Controllers\Admin\CourseVideoController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\PageSectionController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\VisitStatsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard')->middleware('permission:services.list|solutions.list|clients.list|partners.list|projects.list|posts.list|messages.list|settings.manage|users.list');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.alt')->middleware('permission:services.list|solutions.list|clients.list|partners.list|projects.list|posts.list|messages.list|settings.manage|users.list');

    Route::resource('services', ServiceController::class)->middleware('permission:services.list|services.create|services.edit|services.delete');
    Route::post('services/reorder', [ServiceController::class, 'reorder'])->name('services.reorder')->middleware('permission:services.edit');
    Route::resource('solutions', SolutionController::class)->middleware('permission:solutions.list|solutions.create|solutions.edit|solutions.delete');
    Route::post('solutions/reorder', [SolutionController::class, 'reorder'])->name('solutions.reorder')->middleware('permission:solutions.edit');
    Route::resource('clients', ClientController::class)->middleware('permission:clients.list|clients.create|clients.edit|clients.delete');
    Route::post('clients/reorder', [ClientController::class, 'reorder'])->name('clients.reorder')->middleware('permission:clients.edit');
    Route::resource('partners', PartnerController::class)->middleware('permission:partners.list|partners.create|partners.edit|partners.delete');
    Route::post('partners/reorder', [PartnerController::class, 'reorder'])->name('partners.reorder')->middleware('permission:partners.edit');
    Route::resource('projects', ProjectController::class)->middleware('permission:projects.list|projects.create|projects.edit|projects.delete');
    Route::post('projects/reorder', [ProjectController::class, 'reorder'])->name('projects.reorder')->middleware('permission:projects.edit');
    Route::post('projects/{project}/upload-pdf', [ProjectController::class, 'uploadPdf'])->name('projects.upload-pdf')->middleware('permission:projects.edit');
    Route::delete('projects/{project}/delete-pdf/{index}', [ProjectController::class, 'deletePdf'])->name('projects.delete-pdf')->middleware('permission:projects.edit');
    Route::post('projects/{project}/upload-gallery', [ProjectController::class, 'uploadGallery'])->name('projects.upload-gallery')->middleware('permission:projects.edit');
    Route::delete('projects/{project}/delete-gallery/{index}', [ProjectController::class, 'deleteGallery'])->name('projects.delete-gallery')->middleware('permission:projects.delete');
    Route::post('projects/{project}/upload-document', [ProjectController::class, 'uploadDocument'])->name('projects.upload-document')->middleware('permission:projects.edit');
    Route::delete('projects/{project}/delete-document/{index}', [ProjectController::class, 'deleteDocument'])->name('projects.delete-document')->middleware('permission:projects.edit');
    Route::resource('posts', PostController::class)->middleware('permission:posts.list|posts.create|posts.edit|posts.delete');
    Route::resource('categories', CategoryController::class)->middleware('permission:categories.list|categories.create|categories.edit|categories.delete');
    Route::post('categories/reorder', [CategoryController::class, 'reorder'])->name('categories.reorder')->middleware('permission:categories.edit');
    Route::resource('tags', TagController::class)->middleware('permission:tags.list|tags.create|tags.edit|tags.delete');
    Route::resource('page-sections', PageSectionController::class)->middleware('permission:page-sections.list|page-sections.create|page-sections.edit|page-sections.delete');
    Route::post('page-sections/reorder', [PageSectionController::class, 'reorder'])->name('page-sections.reorder')->middleware('permission:page-sections.edit');
    Route::resource('users', UserController::class)->middleware('permission:users.list|users.create|users.edit|users.delete');
    Route::resource('roles', RoleController::class)->middleware('permission:roles.manage');

    Route::get('messages', [MessageController::class, 'index'])->name('messages.index')->middleware('permission:messages.list');
    Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show')->middleware('permission:messages.show');
    Route::patch('messages/{message}/read', [MessageController::class, 'markAsRead'])->name('messages.read')->middleware('permission:messages.show');
    Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy')->middleware('permission:messages.delete');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index')->middleware('permission:settings.manage');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update')->middleware('permission:settings.manage');

    Route::get('logs', [AdminLogController::class, 'index'])->name('logs.index')->middleware('permission:logs.view');
    Route::get('logs/{log}', [AdminLogController::class, 'show'])->name('logs.show')->middleware('permission:logs.view');

    Route::get('comments', [CommentController::class, 'index'])->name('comments.index')->middleware('permission:comments.list');
    Route::patch('comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve')->middleware('permission:comments.approve');
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy')->middleware('permission:comments.delete');

    Route::resource('courses', CourseController::class)->middleware('permission:courses.list|courses.create|courses.edit|courses.delete');
    Route::post('courses/reorder', [CourseController::class, 'reorder'])->name('courses.reorder')->middleware('permission:courses.edit');
    Route::resource('courses.sessions', CourseSessionController::class)->middleware('permission:courses.edit');
    Route::resource('courses.videos', CourseVideoController::class)->middleware('permission:courses.edit');
    Route::resource('participants', ParticipantController::class)->middleware('permission:participants.list|participants.create|participants.edit|participants.delete');
    Route::resource('certificates', CertificateController::class)->middleware('permission:certificates.list|certificates.create|certificates.edit|certificates.delete');

    Route::get('media', [MediaController::class, 'index'])->name('media.index')->middleware('permission:settings.manage');
    Route::post('media/upload', [MediaController::class, 'upload'])->name('media.upload')->middleware('permission:settings.manage');
    Route::post('media/directory', [MediaController::class, 'createDirectory'])->name('media.directory')->middleware('permission:settings.manage');
    Route::post('media/delete', [MediaController::class, 'delete'])->name('media.delete')->middleware('permission:settings.manage');

    Route::get('visits', [VisitStatsController::class, 'index'])->name('visits.index')->middleware('permission:visits.view');
});
