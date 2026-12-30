<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\ContentController;

// 1. الواجهة العامة للمستخدمين (Guest View)
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.home');
Route::get('/download-cv', [PortfolioController::class, 'downloadCv'])->name('portfolio.download-cv');

// 2. بوابة تسجيل الدخول والخروج للأدمن
Route::get('/login', function () {
    return redirect()->route('admin.login');
});
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// تحويل الرابط القديم إلى صفحة تسجيل الدخول الآمنة (عدم تمرير كلمة المرور في الرابط)
Route::get('/admin/login-secret', function () {
    return redirect()->route('admin.login');
})->name('admin.secret.login');

// 3. جميع واجهات التحكم المحمية الخاصة بمسؤول النظام
Route::group(['prefix' => 'dashboard', 'as' => 'admin.', 'middleware' => ['admin']], function () {
    Route::get('/', function () {
        return redirect()->route('admin.projects.index');
    })->name('home');

    // إدارة الملف الشخصي والنبذة
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // إدارة جميع العناوين والأقسام والمحتوى الثابت ديناميكياً
    Route::get('/content', [ContentController::class, 'edit'])->name('content.edit');
    Route::put('/content', [ContentController::class, 'update'])->name('content.update');

    // إدارة المهارات والتقنيات
    Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
    Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
    Route::put('/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
    Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');

    // إدارة الخبرات العملية والتطوع
    Route::resource('experiences', ExperienceController::class)->except(['show']);

    // إدارة المشاريع والمعرض
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::delete('/projects/media/{media}', [ProjectController::class, 'deleteMedia'])->name('projects.media.destroy');
});
