<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AdministratorController;
use App\Http\Controllers\LibraryController;

Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/', fn() => view('home'))->name('home');

    Route::middleware('role:admin,director')->group(function () {

        Route::get('/students/create',         [StudentController::class, 'create'])->name('students.create');
        Route::post('/students',               [StudentController::class, 'store'])->name('students.store');
        Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{student}',      [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}',   [StudentController::class, 'destroy'])->name('students.destroy');

        Route::get('/teachers/create',         [TeacherController::class, 'create'])->name('teachers.create');
        Route::post('/teachers',               [TeacherController::class, 'store'])->name('teachers.store');
        Route::get('/teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
        Route::put('/teachers/{teacher}',      [TeacherController::class, 'update'])->name('teachers.update');
        Route::delete('/teachers/{teacher}',   [TeacherController::class, 'destroy'])->name('teachers.destroy');

        Route::get('/administrators/create',                 [AdministratorController::class, 'create'])->name('administrators.create');
        Route::post('/administrators',                       [AdministratorController::class, 'store'])->name('administrators.store');
        Route::get('/administrators/{administrator}/edit',   [AdministratorController::class, 'edit'])->name('administrators.edit');
        Route::put('/administrators/{administrator}',        [AdministratorController::class, 'update'])->name('administrators.update');
        Route::delete('/administrators/{administrator}',     [AdministratorController::class, 'destroy'])->name('administrators.destroy');

        Route::get('/library/create',          [LibraryController::class, 'create'])->name('library.create');
        Route::post('/library',                [LibraryController::class, 'store'])->name('library.store');
        Route::get('/library/{library}/edit',  [LibraryController::class, 'edit'])->name('library.edit');
        Route::put('/library/{library}',       [LibraryController::class, 'update'])->name('library.update');
        Route::delete('/library/{library}',    [LibraryController::class, 'destroy'])->name('library.destroy');
    });

    Route::get('/students',                    [StudentController::class,       'index'])->name('students.index');
    Route::get('/students/{student}',          [StudentController::class,       'show'])->name('students.show');

    Route::get('/teachers',                    [TeacherController::class,       'index'])->name('teachers.index');
    Route::get('/teachers/{teacher}',          [TeacherController::class,       'show'])->name('teachers.show');

    Route::get('/administrators',              [AdministratorController::class, 'index'])->name('administrators.index');
    Route::get('/administrators/{administrator}', [AdministratorController::class, 'show'])->name('administrators.show');

    Route::get('/library',                     [LibraryController::class,       'index'])->name('library.index');
    Route::get('/library/{library}',           [LibraryController::class,       'show'])->name('library.show');
});
