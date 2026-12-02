
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

// Admin
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClassRoomController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassSubjectController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ScheduleController;

// Guru
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\GradeController;

// Siswa
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\StudentGradeController;
use App\Http\Controllers\NotificationController;


// HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
});


// DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


// PROFILE BREEZE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});


// ==============================
// ADMIN
// ==============================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Manajemen Pengguna
        Route::resource('users', UserController::class);

        // Manajemen Kelas
        Route::resource('classes', ClassRoomController::class)
            ->parameters(['classes' => 'class']);

        // Manajemen Mata Pelajaran
        Route::resource('subjects', SubjectController::class);

        // Relasi Kelas dan Mata Pelajaran
        Route::resource('class-subjects', ClassSubjectController::class)
            ->parameters(['class-subjects' => 'classSubject']);

        // Manajemen Tugas Admin (halaman slicing)
        Route::get('/assignments', function () {
            return view('admin.assignments.index');
        })->name('assignments.index');

        // Pengaturan
        Route::get('/settings', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [SettingController::class, 'update'])
            ->name('settings.update');

        // Jadwal
        Route::resource('schedules', ScheduleController::class)
            ->only(['index', 'store', 'update', 'destroy']);
    });


// ==============================
// GURU
// ==============================
Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        // Dashboard Guru
        Route::get('/dashboard', [TeacherController::class, 'index'])
            ->name('dashboard');

        // Kelas Guru
        Route::get('/classes', [TeacherController::class, 'classes'])
            ->name('classes.index');

        // Materi Guru
        Route::get('/materials/{material}/download', [MaterialController::class, 'download'])
            ->name('materials.download');

        Route::resource('materials', MaterialController::class);

        // Tugas Guru
        Route::resource('assignments', AssignmentController::class);

        // Penilaian Guru
        Route::get('/grades', [GradeController::class, 'index'])
            ->name('grades.index');

        Route::get('/grades/{submission}/create', [GradeController::class, 'create'])
            ->name('grades.create');

        Route::post('/grades/{submission}', [GradeController::class, 'store'])
            ->name('grades.store');

        Route::get('/grades/{submission}/edit', [GradeController::class, 'edit'])
            ->name('grades.edit');

        Route::put('/grades/{submission}', [GradeController::class, 'update'])
            ->name('grades.update');

        // Pengguna Guru
        Route::get('/users', [UserController::class, 'guruIndex'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'guruCreate'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'guruStore'])
            ->name('users.store');

        // Jadwal Guru
        Route::get('/schedules', [ScheduleController::class, 'teacherIndex'])
            ->name('schedules.index');

        // Pengaturan Guru
        Route::get('/settings', function () {
            return view('guru.settings.index');
        })->name('settings.index');
    });


// ==============================
// SISWA
// ==============================
Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        // Dashboard Siswa
        Route::get('/dashboard', [StudentController::class, 'index'])
            ->name('dashboard');

        // Tugas Siswa
        Route::get('/assignments', [SubmissionController::class, 'index'])
            ->name('assignments.index');

        Route::get('/assignments/{assignment}', [SubmissionController::class, 'show'])
            ->name('assignments.show');

        Route::post('/assignments/{assignment}/submit', [SubmissionController::class, 'store'])
            ->name('assignments.submit');

        // Penilaian Siswa
        Route::get('/grades', [StudentGradeController::class, 'index'])
            ->name('grades.index');

        // Jadwal Siswa
        Route::get('/schedules', [ScheduleController::class, 'studentIndex'])
            ->name('schedules.index');
    });

    // NOTIFIKASI (semua role)
    Route::middleware(['auth'])->group(function () {
        Route::get('/notifications/data', [NotificationController::class, 'data'])
            ->name('notifications.data');

        Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.read-all');

        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');
    });

// AUTHENTICATION BREEZE
require __DIR__.'/auth.php';
