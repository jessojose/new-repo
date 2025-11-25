<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;


// Dashboard Route Section
route::get('/', [AdminController::class, 'index'])->name('index');
// View Category Route Section
route::get('view_category', [AdminController::class, 'view_category'])->name('view_category');
// View Gallery Route Section
route::get('view_gallery', [AdminController::class, 'view_gallery'])->name('view_gallery');
// View Service Route Section
route::get('view_service', [AdminController::class, 'view_service'])->name('view_service');
// View Blog Route Section
route::get('view_blog', [AdminController::class, 'view_blog'])->name('view_blog');
// View event Route Section
route::get('view_event', [AdminController::class, 'view_event'])->name('view_event');
// View Company Route section
route::get('view_company', [AdminController::class,  'view_company'])->name('view_company');
// View Contact Route Section
route::get('view_contact', [AdminController::class, 'view_contact'])->name('view_contact');

// Add Category View Route Section
route::get('add_category', [AdminController::class, 'add_category'])->name('add_category');
// Edit Category View Route Section
route::get('edit_category', [AdminController::class, 'edit_category'])->name('edit_category');
// Delete Category Route Section
route::get('delete_category', [AdminController::class, 'delete_category'])->name('delete_category');
// Add Gallery View Route Section
route::get('add_gallery', [AdminController::class, 'add_gallery'])->name('add_gallery');
// Edit Gallery View Section
route::get('edit_gallery', [AdminController::class, 'edit_gallery'])->name('edit_gallery');
// Delete Gallery Route Section
route::get('delete_gallery', [AdminController::class, 'delete_gallery'])->name('delete_gallery');
// Add Service View Route Section
route::get('add_service',  [AdminController::class, 'add_service'])->name('add_service');
// Edit Service View Route Section
route::get('edit_service',  [AdminController::class, 'edit_service'])->name('edit_service');
// Delete Service Route Function
route::get('delete_service', [AdminController::class, 'delete_service'])->name('delete_service');
// Add Blog View  Route Section
route::get('add_blog', [AdminController::class, 'add_blog'])->name('add_blog');
// Edit Blog View Route Section
route::get('edit_blog', [AdminController::class, 'edit_blog'])->name('edit_blog');
// Delete Blog Section
route::get('delete_blog', [AdminController::class, 'delete_blog'])->name('delete_blog');
// Add Event View Route Section
route::get('add_event', [AdminController::class, 'add_event'])->name('add_event');
// Edit Event View Route Section
route::get('edit_event', [AdminController::class, 'edit_event'])->name('edit_event');
// Delete Event Section
route::get('delete_event', [AdminController::class, 'delete_event'])->name('delete_event');
// Add Company View Route Section
route::get('add_company', [AdminController::class, 'add_company'])->name('add_company');
// Edit Company View Route Section
route::get('edit_company', [AdminController::class, 'edit_company'])->name('edit_company');
// Detailed View of Company Section
route::get('detailed_view_company', [AdminController::class, 'detailed_view_company'])->name('detailed_view_company');
// Delete Company
route::get('delete_company', [AdminController::class, 'delete_company'])->name('delete_company');
// Edit Company Logo View Section
route::get('edit_logo', [AdminController::class, 'edit_logo'])->name('edit_logo');
