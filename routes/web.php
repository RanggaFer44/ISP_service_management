<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceTicketController;

Route::get('/', [ServiceTicketController::class, 'index']);
Route::get('/service-ticket/data', [ServiceTicketController::class, 'getData'])->name('service-ticket.data');
Route::post('/service-ticket', [ServiceTicketController::class, 'store'])->name('service-ticket.store');
Route::put('/service-ticket/{id}', [ServiceTicketController::class, 'update'])->name('service-ticket.update');
Route::patch('/service-ticket/{id}/toggle-status', [ServiceTicketController::class, 'toggleStatus'])->name('service-ticket.toggle-status');
Route::delete('/service-ticket/{id}', [ServiceTicketController::class, 'destroy'])->name('service-ticket.destroy');

// Route untuk bulk delete - gunakan POST lebih aman
Route::post('/service-ticket/delete-multiple', [ServiceTicketController::class, 'destroyMultiple'])->name('service-ticket.destroy-multiple');