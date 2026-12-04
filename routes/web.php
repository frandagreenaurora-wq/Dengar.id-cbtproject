<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CounselorController;
use App\Http\Controllers\CounselorDashboardController;
use App\Http\Controllers\CounselorProfileController;
use App\Http\Controllers\CounselorProgressController;
use App\Http\Controllers\CounselorScheduleController;
use App\Http\Controllers\CounselorStoryController;
use App\Http\Controllers\StoryCategoryController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentNotificationController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\StudentScheduleController;
use App\Http\Controllers\StudentTestimonialController;
use App\Http\Controllers\UserDashboardController;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'user' => redirect()->route('user.dashboard'),
            'counselor' => redirect()->route('counselor.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => abort(403),
        };
    }

    $testimonials = Testimonial::query()
        ->where('status', 'approved')
        ->latest()
        ->take(6)
        ->get();

    return view('landingpage', [
        'testimonials' => $testimonials,
    ]);
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // USER
    Route::middleware('role:user')->group(function () {
        Route::get('/dashboard-Student', [UserDashboardController::class, 'index'])->name('user.dashboard');

        Route::get('/student/stories', [StoryController::class, 'index'])->name('student.stories.index');
        Route::get('/student/stories/create', [StoryController::class, 'create'])->name('student.stories.create');
        Route::post('/student/stories', [StoryController::class, 'store'])->name('student.stories.store');
        Route::get('/student/stories/{story}', [StoryController::class, 'show'])->name('student.stories.show');

        Route::get('/student/schedules', [StudentScheduleController::class, 'index'])->name('student.schedules.index');

        Route::get('/student/notifications', [StudentNotificationController::class, 'index'])->name('student.notifications.index');
        Route::post('/student/notifications/{notification}/confirm', [StudentNotificationController::class, 'confirm'])->name('student.notifications.confirm');
        Route::post('/student/notifications/{notification}/postpone', [StudentNotificationController::class, 'postpone'])->name('student.notifications.postpone');

        Route::get('/student/profile', [StudentProfileController::class, 'profile'])->name('student.profile');
        Route::post('/student/profile/password', [StudentProfileController::class, 'updatePassword'])->name('student.profile.password');

        Route::post('/student/testimonials', [StudentTestimonialController::class, 'store'])->name('student.testimonials.store');
    });

    // COUNSELOR
    Route::middleware('role:counselor')->group(function () {
        Route::get('/counselor/dashboard', [CounselorDashboardController::class, 'index'])
            ->name('counselor.dashboard');

        Route::get('/counselor/profile', [CounselorProfileController::class, 'profile'])
            ->name('counselor.profile');
        Route::post('/counselor/profile/password', [CounselorProfileController::class, 'updatePassword'])
            ->name('counselor.profile.password');

        Route::get('/counselor/stories', [CounselorStoryController::class, 'index'])
            ->name('counselor.stories.index');
        Route::get('/counselor/stories/{story}', [CounselorStoryController::class, 'show'])
            ->name('counselor.stories.show');
        Route::post('/counselor/stories/{story}/follow-up', [CounselorStoryController::class, 'requestFollowUp'])
            ->name('counselor.stories.follow-up');
        Route::post('/counselor/stories/{story}/identity-request', [CounselorStoryController::class, 'requestFollowUp'])
            ->name('counselor.stories.request-identity');

        Route::get('/counselor/schedules', [CounselorScheduleController::class, 'index'])
            ->name('counselor.schedules.index');
        Route::post('/counselor/schedules/{followUp}', [CounselorScheduleController::class, 'storeSchedule'])
            ->name('counselor.schedules.store');

        Route::get('/counselor/progress', [CounselorProgressController::class, 'index'])
            ->name('counselor.progress.index');
        Route::get('/counselor/students/{student}/progress/create', [CounselorProgressController::class, 'create'])
            ->name('counselor.progress.create');
        Route::post('/counselor/students/{student}/progress', [CounselorProgressController::class, 'store'])
            ->name('counselor.progress.store');
    });

    // ADMIN
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::get('admin/students/data', [StudentController::class, 'data'])->name('admin.students.data');
        Route::get('admin/students/export', [StudentController::class, 'export'])->name('admin.students.export.alt');
        Route::post('admin/students/import', [StudentController::class, 'import'])->name('admin.students.import');
        Route::resource('admin/students', StudentController::class)->names('admin.students');
        Route::get('admin/students-export', [StudentController::class, 'export'])->name('admin.students.export');

        Route::get('admin/counselors/data', [CounselorController::class, 'data'])->name('admin.counselors.data');
        Route::get('admin/counselors/export', [CounselorController::class, 'export'])->name('admin.counselors.export.alt');
        Route::post('admin/counselors/import', [CounselorController::class, 'import'])->name('admin.counselors.import');
        Route::resource('admin/counselors', CounselorController::class)->names('admin.counselors');
        Route::get('admin/counselors-export', [CounselorController::class, 'export'])->name('admin.counselors.export');

        Route::resource('admin/story-categories', StoryCategoryController::class)->names('admin.story-categories');
    });
});
