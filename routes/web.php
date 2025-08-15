<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('articles.index');
})->name('articles.index');


Route::get('/articles/create', function () {
    return view('articles.create');
})->name('articles.create');


Route::get('/articles/{id}', function ($id) {
    return view('articles.show', ['id' => $id]);
})->name('articles.show');


Route::get('/articles/{id}/edit', function ($id) {
    return view('articles.edit', ['id' => $id]);
})->name('articles.edit');
