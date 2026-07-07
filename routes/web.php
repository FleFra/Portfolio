<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ContactController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/admin/projects', [ProjectController::class, 'index']);
Route::post('/admin/projects', [ProjectController::class, 'store']);
Route::delete('/admin/projects/{project}', [ProjectController::class, 'destroy']);
Route::get('/admin/projects/{project}/edit', [ProjectController::class, 'edit']);
Route::put('/admin/projects/{project}', [ProjectController::class, 'update']);
Route::get('/admin/skills', [SkillController::class, 'index']);
Route::post('/admin/skills', [SkillController::class, 'store']);
Route::get('/admin/skills/{skill}/edit', [SkillController::class, 'edit']);
Route::put('/admin/skills/{skill}', [SkillController::class, 'update']);
Route::delete('/admin/skills/{skill}', [SkillController::class, 'destroy']);
Route::post('/contact', [ContactController::class, 'send']);