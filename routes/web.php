<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/home', [PortfolioController::class, 'home']);
Route::get('/works', [PortfolioController::class, 'home']);
Route::get('/work', [PortfolioController::class, 'home']);

Route::get('/web-developer', [PortfolioController::class, 'webDeveloper'])->name('web-developer');
Route::get('/app-developer', [PortfolioController::class, 'appDeveloper'])->name('app-developer');
Route::get('/ui-ux-designer', [PortfolioController::class, 'uiUxDesigner'])->name('ui-ux-designer');
Route::get('/graphic-designer', [PortfolioController::class, 'graphicDesigner'])->name('graphic-designer');
Route::get('/photographer', [PortfolioController::class, 'photographer'])->name('photographer');
Route::get('/legal', [PortfolioController::class, 'legal'])->name('legal');

Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/projects/{slug}', [PortfolioController::class, 'project'])->name('projects.show');
Route::get('/services', [PortfolioController::class, 'services'])->name('services');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');
Route::get('/my-story', [PortfolioController::class, 'story'])->name('story');
Route::redirect('/about', '/my-story', 301);
Route::get('/admin/enquiries', [PortfolioController::class, 'enquiries'])->name('admin.enquiries');

Route::post('/contact', [PortfolioController::class, 'submitContact'])->middleware('throttle:5,1')->name('contact.submit');

