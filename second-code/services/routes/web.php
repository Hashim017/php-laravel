<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProjectsController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ContactController;


route::get('/', [HomeController::class, 'index'])->name('home');
route::get('/projects', [ProjectsController::class, 'index'])->name('projects');
route::get('/about', [AboutController::class, 'index'])->name('about');
route::get('/contact', [ContactController::class, 'index'])->name('contact');