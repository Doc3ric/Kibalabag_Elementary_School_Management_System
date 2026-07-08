<?php

use App\Http\Controllers\AuditLogsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\PtaFeesController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\ReportsPdfController;
use App\Http\Controllers\SchoolYearsController;
use App\Http\Controllers\SectionsController;
use App\Http\Controllers\GuardiansController;
use Illuminate\Support\Facades\Route;

// ── Public ─────────────────────────────────────────────────────────────────────
Route::get('/', fn () => redirect()->route('dashboard'));

// ── Authenticated ──────────────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Parents (Guardians) & Children
    Route::get('parents/export', [GuardiansController::class, 'export'])->name('parents.export');
    Route::resource('parents', GuardiansController::class);
    Route::post('parents/{id}/restore', [GuardiansController::class, 'restore'])->name('parents.restore');

    // Sections
    Route::resource('sections', SectionsController::class);

    // PTA Fees
    Route::resource('pta-fees', PtaFeesController::class)->except(['show']);

    // Payments
    Route::resource('payments', PaymentsController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('payments/{payment}/void', [PaymentsController::class, 'void'])->name('payments.void');

    // School Years
    Route::resource('school-years', SchoolYearsController::class)->only(['index', 'store']);
    Route::post('school-years/{schoolYear}/activate', [SchoolYearsController::class, 'activate'])->name('school-years.activate');
    Route::post('school-years/{schoolYear}/archive',  [SchoolYearsController::class, 'archive'])->name('school-years.archive');
    Route::post('school-years/{schoolYear}/unarchive',[SchoolYearsController::class, 'unarchive'])->name('school-years.unarchive');
    Route::post('school-years/{schoolYear}/promote',  [SchoolYearsController::class, 'promote'])->name('school-years.promote');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/',        [ReportsController::class, 'index'])->name('index');
        Route::get('/unpaid',  [ReportsController::class, 'unpaid'])->name('unpaid');
        Route::get('/monthly', [ReportsController::class, 'monthly'])->name('monthly');
        Route::get('/brigada', [ReportsController::class, 'brigada'])->name('brigada');
        Route::get('/fourps',  [ReportsController::class, 'fourPs'])->name('fourps');
        Route::get('/homeroom',[ReportsController::class, 'homeroom'])->name('homeroom');

        // Excel Exports
        Route::get('/export/payments', [ReportsController::class, 'exportPayments'])->name('export.payments');
        Route::get('/export/unpaid',   [ReportsController::class, 'exportUnpaid'])->name('export.unpaid');
        Route::get('/export/monthly',  [ReportsController::class, 'exportMonthly'])->name('export.monthly');

        // PDF Exports
        Route::get('/export/pdf/grade-summary', [ReportsPdfController::class, 'gradeSummary'])->name('export.pdf.grade-summary');
        Route::get('/export/pdf/unpaid',        [ReportsPdfController::class, 'unpaidStudents'])->name('export.pdf.unpaid'); // I will leave the PDF method names unchanged for now, but UI text should change
        Route::get('/export/pdf/monthly',       [ReportsPdfController::class, 'monthlyCollection'])->name('export.pdf.monthly');
    });

    // Print (PDF)
    Route::prefix('print')->name('print.')->group(function () {
        Route::get('/receipt/{payment}',        [PrintController::class, 'receipt'])->name('receipt');
        Route::get('/section-list',             [PrintController::class, 'sectionList'])->name('section-list');
        Route::get('/unpaid-notice/{student}',  [PrintController::class, 'unpaidNotice'])->name('unpaid-notice'); // Should ideally be parent now, but let's keep the name in route for compatibility unless I change PrintController
        Route::get('/certification/{payment}',  [PrintController::class, 'certification'])->name('certification');
    });

    // Audit Logs
    Route::get('audit-logs', [AuditLogsController::class, 'index'])->name('audit-logs.index');
});

require __DIR__ . '/auth.php';
