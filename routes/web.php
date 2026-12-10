<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BomApprovalController;
use App\Http\Controllers\BomProposalController;
use App\Http\Controllers\BomReconciliationController;
use App\Http\Controllers\BomReviewController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\SapBomSnapshotController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:administrator,reviewer,approver'])->group(function () {

    // Dashboard / Ringkasan Alur BoM
    Route::get('/', [BomProposalController::class, 'index'])->name('dashboard');

    // 1. Master Material & Pencarian Komponen
    Route::get('/materials/search', [MaterialController::class, 'search'])->name('materials.search');
    Route::get('/materials', [MaterialController::class, 'index'])->name('materials.index');
    Route::middleware(['role:administrator'])->group(function () {
        Route::resource('materials', MaterialController::class)->except(['index', 'show', 'create', 'edit']);
    });

    // 2. Snapshot BoM dari SAP (Upload Baseline & Lookup Bulk/FG + Change Number)
    Route::prefix('sap-snapshots')->name('sap-snapshots.')->group(function () {
        Route::get('/', [SapBomSnapshotController::class, 'index'])->name('index');
        Route::get('/lookup', [SapBomSnapshotController::class, 'lookup'])->name('lookup');
        Route::middleware(['role:administrator'])->group(function () {
            Route::get('/import/create', [SapBomSnapshotController::class, 'create'])->name('create');
            Route::get('/import/template', [SapBomSnapshotController::class, 'downloadTemplate'])->name('template');
            Route::post('/import', [SapBomSnapshotController::class, 'store'])->name('store');
        });
        Route::get('/{snapshot}', [SapBomSnapshotController::class, 'show'])->name('show');
    });

    // 3. Proposal Perubahan BoM (Tabel Kiri Asli vs Tabel Kanan Editable)
    Route::prefix('bom-proposals')->name('bom-proposals.')->group(function () {
        Route::get('/', [BomProposalController::class, 'index'])->name('index');

        Route::middleware(['role:administrator'])->group(function () {
            Route::get('/create/from-snapshot', [BomProposalController::class, 'create'])->name('create');
            Route::post('/', [BomProposalController::class, 'store'])->name('store');
            Route::get('/{proposal}/edit', [BomProposalController::class, 'edit'])->name('edit');
            Route::put('/{proposal}', [BomProposalController::class, 'update'])->name('update');
            Route::post('/{proposal}/submit-review', [BomProposalController::class, 'submitToReviewer'])->name('submit-review');
        });

        Route::get('/{proposal}', [BomProposalController::class, 'show'])->name('show');
    });

    // 4. Tahap Reviewer
    Route::prefix('reviews')->name('reviews.')->middleware(['role:reviewer,administrator'])->group(function () {
        Route::get('/', [BomReviewController::class, 'index'])->name('index');
        Route::get('/{proposal}', [BomReviewController::class, 'show'])->name('show');
        Route::post('/{proposal}/approve', [BomReviewController::class, 'approve'])->name('approve');
        Route::post('/{proposal}/reject', [BomReviewController::class, 'reject'])->name('reject');
    });

    // 5. Tahap Approver (Head of SC)
    Route::prefix('approvals')->name('approvals.')->middleware(['role:approver,administrator'])->group(function () {
        Route::get('/', [BomApprovalController::class, 'index'])->name('index');
        Route::get('/{proposal}', [BomApprovalController::class, 'show'])->name('show');
        Route::post('/{proposal}/approve', [BomApprovalController::class, 'approve'])->name('approve');
        Route::post('/{proposal}/reject', [BomApprovalController::class, 'reject'])->name('reject');
    });

    // 6. Rekonsiliasi Hasil SAP, Aktivasi & Audit Trail
    Route::prefix('reconciliations')->name('reconciliations.')->group(function () {
        Route::get('/{proposal}', [BomReconciliationController::class, 'show'])->name('show');
        Route::get('/{proposal}/audit-trail/export', [BomReconciliationController::class, 'exportAuditTrail'])->name('audit-trail.export');

        Route::middleware(['role:administrator'])->group(function () {
            Route::post('/{proposal}/upload-sap', [BomReconciliationController::class, 'uploadSapResult'])->name('upload-sap');
            Route::post('/{proposal}/compare', [BomReconciliationController::class, 'compare'])->name('compare');
            Route::post('/{proposal}/mark-matched', [BomReconciliationController::class, 'markMatched'])->name('mark-matched');
            Route::post('/{proposal}/mark-mismatch', [BomReconciliationController::class, 'markMismatch'])->name('mark-mismatch');
            Route::post('/{proposal}/send-to-activation', [BomReconciliationController::class, 'sendToActivation'])->name('send-to-activation');
        });
    });

    // 7. Manajemen User & Role (Administrator)
    Route::prefix('users')->name('users.')->middleware(['role:administrator'])->group(function () {
        Route::get('/', [UserRoleController::class, 'index'])->name('index');
        Route::post('/', [UserRoleController::class, 'store'])->name('store');
        Route::patch('/{user}/role', [UserRoleController::class, 'updateRole'])->name('update-role');
        Route::patch('/{user}/toggle-status', [UserRoleController::class, 'toggleStatus'])->name('toggle-status');
    });
});
