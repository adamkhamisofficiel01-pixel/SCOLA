<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Etudiant;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Professeur;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

/* ---------- Visiteurs (non connectés) ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/mot-de-passe-oublie', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/mot-de-passe-oublie', [PasswordResetController::class, 'email'])->name('password.email');
    Route::get('/reinitialiser-mot-de-passe/{token}', [PasswordResetController::class, 'form'])->name('password.reset');
    Route::post('/reinitialiser-mot-de-passe', [PasswordResetController::class, 'update'])->name('password.update');
});

/* ---------- Tous les rôles connectés ---------- */
Route::middleware('role:admin,professeur,etudiant')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

/* ---------- Administrateur (directeur / responsable de la scolarité) ---------- */
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', Admin\UserController::class)->except('show');
    Route::patch('users/{user}/statut', [Admin\UserController::class, 'toggle'])->name('users.toggle');
    Route::post('users/{user}/lien-reinitialisation', [Admin\UserController::class, 'sendReset'])->name('users.reset');

    Route::resource('classes', Admin\ClasseController::class)->except('show')->parameters(['classes' => 'classe']);
    Route::resource('modules', Admin\ModuleController::class)->except('show');

    Route::get('enseignements', [Admin\EnseignementController::class, 'index'])->name('enseignements.index');
    Route::post('enseignements', [Admin\EnseignementController::class, 'store'])->name('enseignements.store');
    Route::delete('enseignements/{enseignement}', [Admin\EnseignementController::class, 'destroy'])->name('enseignements.destroy');

    Route::get('notes', [Admin\NoteController::class, 'index'])->name('notes.index');
});

/* ---------- Professeur ---------- */
Route::middleware('role:professeur')->prefix('professeur')->name('prof.')->group(function () {
    Route::get('notes', [Professeur\NoteController::class, 'index'])->name('notes.index');
    Route::get('notes/saisie', [Professeur\NoteController::class, 'create'])->name('notes.create');
    Route::post('notes', [Professeur\NoteController::class, 'store'])->name('notes.store');
    Route::get('notes/{note}/modifier', [Professeur\NoteController::class, 'edit'])->name('notes.edit');
    Route::put('notes/{note}', [Professeur\NoteController::class, 'update'])->name('notes.update');
    Route::delete('notes/{note}', [Professeur\NoteController::class, 'destroy'])->name('notes.destroy');
});

/* ---------- Étudiant ---------- */
Route::middleware('role:etudiant')->prefix('etudiant')->name('etudiant.')->group(function () {
    Route::get('resultats', [Etudiant\ResultatController::class, 'index'])->name('resultats');
    Route::get('releve', [Etudiant\ResultatController::class, 'releve'])->name('releve');
});
