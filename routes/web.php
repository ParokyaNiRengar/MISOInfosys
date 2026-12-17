<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EquipmentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Barcode / QR Scanner & Equipment
Route::get('/scan', [EquipmentController::class, 'scan'])->name('equipment.scan');
Route::get('/api/equipment/lookup', [EquipmentController::class, 'lookupByBarcode'])->name('equipment.lookup');

Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
Route::post('/equipment', [EquipmentController::class, 'store'])->name('equipment.store');
Route::put('/equipment/{equipment}', [EquipmentController::class, 'update'])->name('equipment.update');
Route::patch('/equipment/{equipment}/toggle-status', [EquipmentController::class, 'toggleStatus'])->name('equipment.toggle-status');
Route::delete('/equipment/{equipment}', [EquipmentController::class, 'destroy'])->name('equipment.destroy');

// Employees
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
