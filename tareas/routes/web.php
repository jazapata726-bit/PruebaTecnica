<?php

use App\Http\Controllers\TareaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/tareas');

Route::controller(TareaController::class)->prefix('tareas')->name('tareas.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/crear', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::get('/{id}/editar', 'edit')->whereNumber('id')->name('edit');
    Route::put('/{id}', 'update')->whereNumber('id')->name('update');
    Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');
    Route::patch('/{id}/toggle', 'toggle')->whereNumber('id')->name('toggle');
});
