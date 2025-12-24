<?php

use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Role-based dashboard logic (only one dashboard route)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        if ($role === 'intern') {
            return view('intern.dashboard');
        } elseif ($role === 'hr') {
            return view('hr.dashboard');
        } else {
            return view('employee.dashboard');
        }
    })->name('dashboard');

    // Profile routes
  Route::middleware(['auth'])->group(function () {
    Route::get('/profile/create', [ProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile/store', [ProfileController::class, 'store'])->name('profile.store');
    Route::get('/profile/customedit', [ProfileController::class, 'edit'])->name('profile.customedit');
    Route::match(['put', 'patch'], '/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // New route for displaying the profile
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show'); // e.g., /profile


     // Add the destroy route here!
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
});



Route::middleware(['auth'])->group(function () {
    Route::get('/attendance-page', [AttendanceController::class, 'showPage'])->name('attendance.page');
    
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');
    
    Route::get('/attendance/view', [AttendanceController::class, 'index'])->name('attendance.index');
   Route::get('/attendance/all', [AttendanceController::class, 'all'])
    ->middleware('role:hr')
    ->name('attendance.all');

});


// Leave routes (auth + role-based access control assumed)

Route::middleware(['auth'])->group(function () {
    Route::get('/leave/apply', [LeaveController::class, 'create'])->name('leave.apply');
    Route::get('/leave/leavebalance', [LeaveController::class, 'leavebalance'])->name('leave.balance');
    Route::post('/leave/store', [LeaveController::class, 'store'])->name('leave.store');
    Route::get('/leave/my', [LeaveController::class, 'myLeaves'])->name('leave.my_leaves');
    
    // Only for HR
    Route::middleware('role:hr')->group(function () {
        Route::get('/leave', [LeaveController::class, 'index'])->name('leave.index');
        Route::post('/leave/approve/{id}', [LeaveController::class, 'approve'])->name('leave.approve');
        Route::post('/leave/reject/{id}', [LeaveController::class, 'reject'])->name('leave.reject');
    });
});

Route::get('/test-role', function () {
    return 'You are allowed to access this!';
})->middleware(['auth', 'role:hr']);



Route::get('/logout', function () {
    \Illuminate\Support\Facades\Auth::logout();
    return redirect('/');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
     Route::get('/payroll/{id}/pdf', [PayrollController::class, 'downloadPDF'])->name('payroll.pdf');
Route::get('/payroll/{userId}/pdf/payslip/{month}', [PayrollController::class, 'downloadPayslipPDF'])->name('payslip.pdf');

     Route::get('/payslips', [PayrollController::class, 'payslipIndex'])->name('payslip.index');

    
    // Only HR should access these
    Route::middleware('role:hr')->group(function () {
        Route::get('/payroll/generate', [PayrollController::class, 'generate'])->name('payroll.generate');
        Route::post('/payroll/store', [PayrollController::class, 'store'])->name('payroll.store');


    });
});


require __DIR__.'/auth.php';
