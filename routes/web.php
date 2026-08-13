<?php

use App\Http\Controllers\Public\AgendaController;
use App\Http\Controllers\Public\BerandaController;
use App\Http\Controllers\Public\BeritaController;
use App\Http\Controllers\Public\DokumenController;
use App\Http\Controllers\Public\GaleriController;
use App\Http\Controllers\Public\KontakController;
use App\Http\Controllers\Public\PengumumanController;
use App\Http\Controllers\Public\PotensiController;
use App\Http\Controllers\Public\ProfilController;
use Illuminate\Support\Facades\Route;

// ── Beranda ──────────────────────────────────────────────
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// ── Profil Desa ───────────────────────────────────────────
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/sejarah',          [ProfilController::class, 'sejarah'])->name('sejarah');
    Route::get('/visi-misi',        [ProfilController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/geografis',        [ProfilController::class, 'geografis'])->name('geografis');
    Route::get('/demografi',        [ProfilController::class, 'demografi'])->name('demografi');
    Route::get('/struktur-organisasi', [ProfilController::class, 'strukturOrganisasi'])->name('struktur');
});

// ── Pemerintahan ──────────────────────────────────────────
Route::prefix('pemerintahan')->name('pemerintahan.')->group(function () {
    Route::get('/perangkat-desa', [ProfilController::class, 'strukturOrganisasi'])->name('perangkat');
});

// ── Informasi ─────────────────────────────────────────────
Route::prefix('informasi')->name('informasi.')->group(function () {
    Route::get('/berita',               [BeritaController::class, 'index'])->name('berita');
    Route::get('/berita/{slug}',        [BeritaController::class, 'show'])->name('berita.show');
    Route::get('/pengumuman',           [PengumumanController::class, 'index'])->name('pengumuman');
    Route::get('/pengumuman/{slug}',    [PengumumanController::class, 'show'])->name('pengumuman.show');
    Route::get('/agenda',               [AgendaController::class, 'index'])->name('agenda');
});

// ── Potensi Desa ──────────────────────────────────────────
Route::prefix('potensi-desa')->name('potensi.')->group(function () {
    Route::get('/',         [PotensiController::class, 'index'])->name('index');
    Route::get('/{slug}',   [PotensiController::class, 'show'])->name('show');
});

// ── Galeri ────────────────────────────────────────────────
Route::get('/galeri',           [GaleriController::class, 'index'])->name('galeri');
Route::get('/galeri/{slug}',    [GaleriController::class, 'show'])->name('galeri.show');

// ── Dokumen ───────────────────────────────────────────────
Route::prefix('dokumen')->name('dokumen')->group(function () {
    Route::get('/',                         [DokumenController::class, 'index']);
    Route::get('/{document}/download',      [DokumenController::class, 'download'])->name('.download');
});

// ── Kontak & Aspirasi ─────────────────────────────────────
Route::get('/kontak',  [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'kirim'])->name('kontak.kirim');
