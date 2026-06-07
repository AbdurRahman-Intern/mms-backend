<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FinalPdfFileController;
use App\Http\Controllers\DefenceController;
use App\Http\Controllers\AuthorInfoController;
use App\Http\Controllers\ArticleController;


// Route::apiResource('/cabins', CabinController::class);


Route::post('/login', [AuthController::class, 'login']);


Route::middleware(['auth:sanctum', 'role:faculty_manager']) ->group(function () {
    Route::post('/register-project', [ProjectController::class, 'store']);
    Route::post('/store-defence/{id}', [DefenceController::class, 'storeDefence']);
    Route::post('/file-upload/{id}', [FinalPdfFileController::class, 'storeFinalFile']);
});


Route::middleware(['auth:sanctum', 'role:super_admin']) ->group(function () {

    Route::get('/faculties', [FacultyController::class, 'index']);
    Route::post('/register-faculty', [FacultyController::class, 'store']);
    Route::put('/update-faculty/{id}', [FacultyController::class, 'update']);
    Route::get('/show-faculty/{id}', [FacultyController::class, 'show']);
    Route::post('/delete-faculty/{id}', [FacultyController::class, 'destroy']);



    Route::get('/departments', [DepartmentController::class, 'index']);
    Route::post('/register-department', [DepartmentController::class, 'store']);
    Route::post('/update-department/{id}', [DepartmentController::class, 'update']);
    Route::get('/show-department/{id}', [DepartmentController::class, 'show']);
    Route::post('/delete-department/{id}', [DepartmentController::class, 'destroy']);

    Route::get('/users', [UserController::class, 'index']);
    Route::post('/register-user', [UserController::class, 'store']);
    Route::put('/updated-user/{id}', [UserController::class, 'update']);
    Route::get('/show-user/{id}', [UserController::class, 'show']);
    Route::post('/delete-user/{id}', [UserController::class, 'destroy']);
    Route::get('/projects', [ProjectController::class, 'index']);

    Route::post('/register-author', [AuthorInfoController::class, 'store']);
    Route::delete('/delete-author/{id}', [AuthorInfoController::class, 'destroy']);
    Route::get('/get-author/{id}', [AuthorInfoController::class, 'show']);


    // Articles
      Route::post('/register-article', [ArticleController::class, 'store']);

});


Route::middleware(['auth:sanctum', 'role:super_admin,librarian,faculty_manager'])->group(function () {
    Route::post('/project-approvel/{id}', [ApprovalController::class, 'approve']);
});







