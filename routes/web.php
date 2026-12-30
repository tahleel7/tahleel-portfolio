<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\ContentController;
use Illuminate\Http\Request;

// 1. الواجهة العامة للمستخدمين (Guest View)
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.home');
Route::get('/download-cv', [PortfolioController::class, 'downloadCv'])->name('portfolio.download-cv');

// 2. الرابط السري لتفعيل الجلسة (خارج مجموعة الحماية)
Route::get('/admin/login-secret', function (Request $request) {
    $password = $request->query('password');

    if ($password === env('ADMIN_PASSWORD')) {
        // تخزين التحقق في الجلسة
        $request->session()->put('admin_authenticated', $password);
        return redirect()->route('admin.projects.index')->with('success', 'تم التحقق بنجاح! مرحباً بك.');
    }

    abort(403, 'كلمة المرور غير صحيحة.');
})->name('admin.secret.login');


// 3. واجهات التحكم المحمية الخاصة بمسؤول النظام 
Route::group(['prefix' => 'dashboard', 'as' => 'admin.', 'middleware' => ['admin']], function () {
    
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

    // مسار عرض جدول المشاريع بالكامل
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::delete('/projects/media/{media}', [ProjectController::class, 'deleteMedia'])->name('projects.media.destroy');
});