<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('/contact', [PortfolioController::class, 'sendMessage'])
    ->middleware('throttle:5,1')
    ->name('contact.send');

// Auth Routes (Supports both Admin and Regular User)
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Protected Admin Panel Routes (Only Admin can edit, add, delete photos & descriptions)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Profile Photo & Description
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile/photo', [AdminController::class, 'deleteProfilePhoto'])->name('profile.photo.delete');

    // Projects Photo, Gallery & Description CRUD
    Route::post('/projects', [AdminController::class, 'storeProject'])->name('projects.store');
    Route::put('/projects/{project}', [AdminController::class, 'updateProject'])->name('projects.update');
    Route::post('/projects/{project}/photos', [AdminController::class, 'uploadProjectPhotos'])->name('projects.photos.upload');
    Route::delete('/projects/{project}/photos-all', [AdminController::class, 'deleteAllProjectPhotos'])->name('projects.photos.deleteAll');
    Route::delete('/projects/{project}/cover', [AdminController::class, 'deleteProjectCover'])->name('projects.cover.delete');
    Route::delete('/project-images/{projectImage}', [AdminController::class, 'deleteProjectImage'])->name('projects.image.delete');
    Route::delete('/projects/{project}', [AdminController::class, 'deleteProject'])->name('projects.delete');

    // Experience Photo & Description CRUD
    Route::post('/experiences', [AdminController::class, 'storeExperience'])->name('experiences.store');
    Route::put('/experiences/{experience}', [AdminController::class, 'updateExperience'])->name('experiences.update');
    Route::post('/experiences/{experience}/photos', [AdminController::class, 'uploadExperiencePhotos'])->name('experiences.photos.upload');
    Route::delete('/experiences/{experience}/photos-all', [AdminController::class, 'deleteAllExperiencePhotos'])->name('experiences.photos.deleteAll');
    Route::delete('/experiences/{experience}/photo', [AdminController::class, 'deleteExperiencePhoto'])->name('experiences.photo.delete');
    Route::delete('/experiences/{experience}', [AdminController::class, 'deleteExperience'])->name('experiences.delete');

    // Organization Photo & Description CRUD
    Route::post('/organizations', [AdminController::class, 'storeOrganization'])->name('organizations.store');
    Route::put('/organizations/{organization}', [AdminController::class, 'updateOrganization'])->name('organizations.update');
    Route::post('/organizations/{organization}/photos', [AdminController::class, 'uploadOrganizationPhotos'])->name('organizations.photos.upload');
    Route::delete('/organizations/{organization}/photos-all', [AdminController::class, 'deleteAllOrganizationPhotos'])->name('organizations.photos.deleteAll');
    Route::delete('/organizations/{organization}/photo', [AdminController::class, 'deleteOrganizationPhoto'])->name('organizations.photo.delete');
    Route::delete('/organizations/{organization}', [AdminController::class, 'deleteOrganization'])->name('organizations.delete');

    // Education & Description CRUD
    Route::post('/educations', [AdminController::class, 'storeEducation'])->name('educations.store');
    Route::put('/educations/{education}', [AdminController::class, 'updateEducation'])->name('educations.update');
    Route::delete('/educations/{education}', [AdminController::class, 'deleteEducation'])->name('educations.delete');

    // Certification Photo/PDF & Data CRUD
    Route::post('/certifications', [AdminController::class, 'storeCertification'])->name('certifications.store');
    Route::put('/certifications/{certification}', [AdminController::class, 'updateCertification'])->name('certifications.update');
    Route::post('/certifications/{certification}/file', [AdminController::class, 'uploadCertificationFile'])->name('certifications.file.upload');
    Route::delete('/certifications/{certification}/photo', [AdminController::class, 'deleteCertificationPhoto'])->name('certifications.photo.delete');
    Route::delete('/certifications/{certification}', [AdminController::class, 'deleteCertification'])->name('certifications.delete');

    // Contact Messages
    Route::patch('/messages/{message}/read', [AdminController::class, 'markMessageRead'])->name('messages.read');
    Route::delete('/messages/{message}', [AdminController::class, 'deleteMessage'])->name('messages.delete');
});
