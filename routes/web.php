<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminRoomController;
use App\Http\Controllers\Admin\AdminReservationController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminRequestController;
use App\Http\Controllers\ReservationRequestController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Chambres (publiques)
Route::get('/chambres', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/chambres/{room}', [RoomController::class, 'show'])->name('rooms.show');

// Authentification
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Réservations (client connecté)
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/mot-de-passe', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/mes-reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::patch('/reservations/{reservation}/annuler', [ReservationController::class, 'cancel'])->name('reservations.cancel');
    Route::get('/reservations/{reservation}/demande', [ReservationRequestController::class, 'create'])->name('reservations.request.create');
    Route::post('/reservations/{reservation}/demande', [ReservationRequestController::class, 'store'])->name('reservations.request.store');

    // Paiement
    Route::get('/paiement/{reservation}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/paiement/{reservation}', [PaymentController::class, 'process'])->name('payment.process');
    Route::get('/paiement/{reservation}/succes', [PaymentController::class, 'success'])->name('payment.success');
});

// Panel Admin (admin connecté)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Chambres admin
    Route::get('/chambres', [AdminRoomController::class, 'index'])->name('rooms.index');
    Route::get('/chambres/creer', [AdminRoomController::class, 'create'])->name('rooms.create');
    Route::post('/chambres', [AdminRoomController::class, 'store'])->name('rooms.store');
    Route::get('/chambres/{room}/modifier', [AdminRoomController::class, 'edit'])->name('rooms.edit');
    Route::put('/chambres/{room}', [AdminRoomController::class, 'update'])->name('rooms.update');
    Route::delete('/chambres/{room}', [AdminRoomController::class, 'destroy'])->name('rooms.destroy');

    // Réservations admin
    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::patch('/reservations/{reservation}/statut', [AdminReservationController::class, 'updateStatus'])->name('reservations.updateStatus');

    // Clients admin
    Route::get('/clients', [AdminUserController::class, 'index'])->name('users.index');

    // Demandes clients
    Route::get('/demandes', [AdminRequestController::class, 'index'])->name('requests.index');
    Route::post('/demandes/{reservationRequest}/approuver', [AdminRequestController::class, 'approve'])->name('requests.approve');
    Route::post('/demandes/{reservationRequest}/refuser', [AdminRequestController::class, 'reject'])->name('requests.reject');
});
