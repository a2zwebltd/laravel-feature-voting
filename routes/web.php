<?php

use A2ZWeb\FeatureVoting\Http\Controllers\Admin\FeatureRequestController as AdminFeatureRequestController;
use A2ZWeb\FeatureVoting\Http\Controllers\FeatureRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FeatureRequestController::class, 'index'])->name('index');
Route::post('/', [FeatureRequestController::class, 'store'])->name('store');
Route::get('/{featureRequest:slug}', [FeatureRequestController::class, 'show'])->name('show');
Route::post('/{featureRequest:slug}/vote', [FeatureRequestController::class, 'vote'])->name('vote');
Route::post('/{featureRequest:slug}/comments', [FeatureRequestController::class, 'comment'])->name('comment');

Route::middleware(config('feature-voting.routes.admin_middleware', []))->group(function (): void {
    Route::patch('/{featureRequest:slug}/admin', [AdminFeatureRequestController::class, 'update'])->name('admin.update');
    Route::post('/{featureRequest:slug}/admin/publish', [AdminFeatureRequestController::class, 'publish'])->name('admin.publish');
    Route::delete('/{featureRequest:slug}', [AdminFeatureRequestController::class, 'destroy'])->name('admin.destroy');
});
