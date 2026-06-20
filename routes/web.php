<?php

use App\Http\Controllers\Admin\EventTypeController;
use App\Http\Controllers\Admin\LivreurController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PaymentNumberController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Client\MenuController;
use App\Http\Controllers\Client\OrderController as ClientOrderController;
use App\Http\Controllers\Client\PaymentController as ClientPaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Equipe\OrderController as EquipeOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\Livreur\DeliveryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Page d'accueil publique (catalogue) — accessible avec ou sans compte.
Route::get('/', [HomeController::class, 'index'])->name('home');

/* ----------------------------- Authentification ----------------------------- */
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Facture / devis imprimable (client propriétaire ou admin)
    Route::get('orders/{order}/invoice', [InvoiceController::class, 'show'])->name('orders.invoice');

    /* ----------------------------- Notifications ----------------------------- */
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/{id}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');

    /* ------------------------- Profil (tous les rôles) ------------------------ */
    Route::get('profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profil/mot-de-passe', [ProfileController::class, 'updatePassword'])->name('profile.password');

    /* --------------------------------- ADMIN --------------------------------- */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Gestion de l'équipe
        Route::resource('equipe', TeamController::class)->except(['show']);
        // Gestion des livreurs
        Route::resource('livreurs', LivreurController::class)->except(['show']);
        // Gestion des services (catalogue)
        Route::post('services/{service}/duplicate', [ServiceController::class, 'duplicate'])->name('services.duplicate');
        Route::post('services/{service}/archive', [ServiceController::class, 'archive'])->name('services.archive');
        Route::post('services/{service}/restore', [ServiceController::class, 'restore'])->name('services.restore');
        Route::resource('services', ServiceController::class)->except(['show']);
        // Gestion des types d'événement
        Route::resource('event-types', EventTypeController::class)
            ->except(['show'])
            ->parameters(['event-types' => 'eventType']);
        // Gestion des numéros Mobile Money
        Route::resource('payment-numbers', PaymentNumberController::class)
            ->except(['show'])
            ->parameters(['payment-numbers' => 'paymentNumber']);

        // Gestion des commandes
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/validate', [AdminOrderController::class, 'validateOrder'])->name('orders.validate');
        Route::post('orders/{order}/quote', [AdminOrderController::class, 'submitQuote'])->name('orders.submitQuote');
        Route::post('orders/{order}/assign-team', [AdminOrderController::class, 'assignTeam'])->name('orders.assignTeam');
        Route::post('orders/{order}/delegate-livreur', [AdminOrderController::class, 'delegateLivreur'])->name('orders.delegateLivreur');
        Route::delete('orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

        // Paramètres (taux de change, etc.)
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        // Gestion des paiements
        Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::post('payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('payments.approve');
        Route::post('payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');
    });

    /* --------------------------------- CLIENT -------------------------------- */
    Route::middleware('role:client')->prefix('client')->name('client.')->group(function () {
        Route::get('menus', [MenuController::class, 'index'])->name('menus.index');

        Route::resource('orders', ClientOrderController::class);
        Route::post('orders/{order}/reception', [ClientOrderController::class, 'confirmReception'])->name('orders.reception');

        Route::get('orders/{order}/payer/{tranche}', [ClientPaymentController::class, 'create'])->name('payments.create');
        Route::post('orders/{order}/payer/{tranche}', [ClientPaymentController::class, 'store'])->name('payments.store');
    });

    /* --------------------------------- EQUIPE -------------------------------- */
    Route::middleware('role:equipe')->prefix('equipe')->name('equipe.')->group(function () {
        Route::get('orders', [EquipeOrderController::class, 'index'])->name('orders.index');
        Route::get('fiches', [EquipeOrderController::class, 'fiches'])->name('fiches');
        Route::get('courses', [EquipeOrderController::class, 'shopping'])->name('shopping');
        Route::get('orders/{order}', [EquipeOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/status', [EquipeOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    });

    /* -------------------------------- LIVREUR -------------------------------- */
    Route::middleware('role:livreur')->prefix('livreur')->name('livreur.')->group(function () {
        Route::get('deliveries', [DeliveryController::class, 'index'])->name('deliveries.index');
        Route::get('deliveries/{order}', [DeliveryController::class, 'show'])->name('deliveries.show');
        Route::post('deliveries/{order}/confirm', [DeliveryController::class, 'confirm'])->name('deliveries.confirm');
    });
});
