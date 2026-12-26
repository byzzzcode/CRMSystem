<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProjectController;

// iformuje laravel, ze korzystamy z osobnego kontrolera odpowiedzialnego za obsluge plikow 
use App\Http\Controllers\ProjectFileController; 

Route::get('/', function () {
    return redirect()->route('customers.index');
});

Route::resource('customers', CustomerController::class);

// Ta trasa pozwoli użytkownikowi przesłać plik do konkretnego projektu.
Route::post('/projects/{project}/files', [ProjectFileController::class, 'store'])
    ->name('projects.files.store');

// usuwanie
Route::delete('/project-files/{file}', [ProjectFileController::class, 'destroy'])
    ->name('projects.files.destroy');


Route::resource('projects', ProjectController::class);




