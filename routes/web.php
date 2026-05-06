<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

// Volt::route('/categories', 'categories.index')->middleware('auth');

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth', 'verified'])
//     ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    Route::livewire('/', 'pages::posts.index')->name('posts.index');
    Route::livewire('/create', 'pages::posts.create')->name('posts.create');
    Route::livewire('/edit/{id}', 'pages::posts.edit')->name('posts.edit');
    Route::livewire('/delete/{id}', 'pages::posts.delete')->name('posts.delete');

    // Incomes
    Route::livewire('/income', 'pages::transactions.incomes.index')->name('income.index');
    Route::livewire('/income/create', 'pages::transactions.incomes.create')->name('income.create');
    Route::livewire('/income/edit/{id}', 'pages::transactions.incomes.edit')->name('income.edit');
    Route::livewire('/income/delete/{id}', 'pages::transactions.incomes.delete')->name('income.delete');

    // Expenses
    Route::livewire('/expense', 'pages::transactions.expenses.index')->name('expense.index');
    Route::livewire('/expense/create', 'pages::transactions.expenses.create')->name('expense.create');
    Route::livewire('/expense/edit/{id}', 'pages::transactions.expenses.edit')->name('expense.edit');
    Route::livewire('/expense/delete/{id}', 'pages::transactions.expenses.delete')->name('expense.delete');

    // Categories
    Route::livewire('/category', 'pages::categories.index')->name('categories.index');

    // Dashboard
    Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');
});

require __DIR__ . '/auth.php';
