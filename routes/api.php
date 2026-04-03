<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\LabelAdminController;
use App\Http\Controllers\Admin\CategoryAdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\Admin\NewsletterAdminController;

// ---------------------------
// Routes publiques
// ---------------------------

// Auth client
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Produits
Route::get('products', [ProductController::class, 'index']);
Route::get('products/{id}', [ProductController::class, 'show']);

// Catégories
Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/{id}', [CategoryController::class, 'show']);

// Labels
Route::get('labels', [App\Http\Controllers\LabelController::class, 'index']);

// Newsletter
    Route::post('newsletter/subscribe', [NewsletterController::class, 'subscribe']);

// ---------------------------
// Routes client (auth:sanctum)
// ---------------------------
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('logout', [AuthController::class, 'logout']);
    
    // Profil
    Route::get('profile', [UserController::class, 'profile']);
    Route::put('profile', [UserController::class, 'updateProfile']);
    Route::post('profile/avatar', [UserController::class, 'updateAvatar']);
    Route::put('profile/password', [UserController::class, 'updatePassword']);

    // Panier
    Route::get('cart', [CartController::class, 'index']);
    Route::post('cart', [CartController::class, 'store']);
    Route::delete('cart/items/{id}', [CartController::class, 'destroy']);
    Route::post('cart/clear', [CartController::class, 'clear']);

    // Adresse
    Route::get('address', [AddressController::class, 'show']);
    Route::post('address', [AddressController::class, 'store']);
    Route::put('address', [AddressController::class, 'update']);

    // Commandes
    Route::post('orders', [OrderController::class, 'store']);
    Route::get('orders', [OrderController::class, 'index']);
    Route::get('orders/{id}', [OrderController::class, 'show']);

});

// ---------------------------
// Routes Admin
// ---------------------------
Route::prefix('admin')->group(function () {

    // Auth admin
    Route::post('login', [AdminAuthController::class, 'login']);

    // Routes protégées admin
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('logout', [AdminAuthController::class, 'logout']);

        // Newsletter (accessible à tous les admins)
        Route::get('newsletter', [NewsletterAdminController::class, 'index']);
        Route::delete('newsletter/{id}', [NewsletterAdminController::class, 'destroy']);
        
        // Paramètres (super admin)
        Route::get('settings/admins', [AdminSettingsController::class, 'index']);
        Route::post('settings/admins', [AdminSettingsController::class, 'store']);
        Route::delete('settings/admins/{id}', [AdminSettingsController::class, 'destroy']);
        Route::post('newsletter/send', [NewsletterAdminController::class, 'send']);
        Route::delete('newsletter', [NewsletterAdminController::class, 'destroyAll']);
        Route::post('newsletter/upload-image', [NewsletterAdminController::class, 'uploadImage']);

        // Utilisateurs
        Route::get('users', [UserAdminController::class, 'index']);
        Route::post('users/{id}/ban', [UserAdminController::class, 'ban']);
        Route::post('users/{id}/unban', [UserAdminController::class, 'unban']);

        // Produits
        Route::apiResource('products', ProductAdminController::class);

        // Commandes
        Route::apiResource('orders', OrderAdminController::class)
            ->only(['index', 'show', 'update']);

        Route::apiResource('categories', CategoryAdminController::class)
        ->only(['index', 'store', 'update', 'destroy']);

        // Labels
        Route::apiResource('labels', LabelAdminController::class);
    });
});