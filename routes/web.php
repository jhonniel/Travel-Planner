<?php

use App\Http\Controllers\{
    TravelController,
    ItineraryController,
    ExpenseController,
    MessageController,
    ProfileController,
    AdminController,
    TravelInviteController,
    NotificationController,
    DashboardController
};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // If user is authenticated, redirect to appropriate dashboard
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.index');
        }
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('welcome');




Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    // Travel routes
    Route::resource('travels', TravelController::class);
    Route::post('/travels/{travel}/invite', [TravelInviteController::class, 'store'])->name('travels.invite');
    Route::post('/travels/{travel}/accept', [TravelInviteController::class, 'accept'])->name('travels.accept');
    Route::post('/travels/{travel}/reject', [TravelInviteController::class, 'reject'])->name('travels.reject');
    Route::delete('/travels/{travel}/users/{user}', [TravelInviteController::class, 'remove'])->name('travels.remove-user');

    // Itinerary routes
    Route::resource('travels.itineraries', ItineraryController::class)->shallow();
    Route::patch('/travels/{travel}/itineraries/{itinerary}/status', [ItineraryController::class, 'updateStatus'])->name('travels.itineraries.update-status');

    // Expense routes
    Route::resource('travels.expenses', ExpenseController::class)->shallow();
    Route::post('/expenses/calculate-shares', [ExpenseController::class, 'calculateShares'])->name('expenses.calculate-shares');
    Route::post('/travels/{travel}/expenses/import-from-itinerary', [ExpenseController::class, 'importFromItinerary'])->name('travels.expenses.import-from-itinerary');
    Route::delete('/travels/{travel}/itineraries/{itinerary}/unlink-expense', [ExpenseController::class, 'unlinkFromItinerary'])->name('travels.itineraries.unlink-expense');

    // Message routes
    Route::get('/travels/{travel}/messages', [MessageController::class, 'index'])->name('travels.messages');
    Route::post('/travels/{travel}/messages', [MessageController::class, 'store'])->name('travels.messages.store');

    // Collaboration routes
    Route::post('/travels/{travel}/add-collaborator', [TravelController::class, 'addCollaborator'])->name('travels.add-collaborator');
    Route::post('/travels/{travel}/collaborators/{user}/role', [TravelController::class, 'updateCollaboratorRole'])->name('travels.update-collaborator-role');

            // Profile routes
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
            Route::post('/profile/theme', [ProfileController::class, 'updateTheme'])->name('profile.theme');

            // Notification routes
            Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
            Route::get('/invitations', [NotificationController::class, 'invitations'])->name('notifications.invitations');
            Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
            Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
            Route::post('/notifications/{notification}/accept', [NotificationController::class, 'acceptInvitation'])->name('notifications.accept');
            Route::post('/notifications/{notification}/reject', [NotificationController::class, 'rejectInvitation'])->name('notifications.reject');
            Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

            // Wallet routes
            Route::get('/wallet', [\App\Http\Controllers\WalletController::class, 'index'])->name('wallet.index');
            Route::post('/wallet/topup', [\App\Http\Controllers\WalletController::class, 'topUp'])->name('wallet.topup');
            Route::get('/wallet/history', [\App\Http\Controllers\WalletController::class, 'transactionHistory'])->name('wallet.history');
            Route::get('/wallet/transactions/{transaction}', [\App\Http\Controllers\WalletController::class, 'showTransaction'])->name('wallet.transaction.show');
            Route::get('/wallet/stats', [\App\Http\Controllers\WalletController::class, 'getWalletStats'])->name('wallet.stats');
            Route::get('/wallet/debt-summary', [\App\Http\Controllers\WalletController::class, 'getDebtSummary'])->name('wallet.debt-summary');

            // Lending routes
            Route::get('/lending', [\App\Http\Controllers\LentController::class, 'index'])->name('lending.index');
            Route::get('/lending/create', [\App\Http\Controllers\LentController::class, 'create'])->name('lending.create');
            Route::post('/lending', [\App\Http\Controllers\LentController::class, 'store'])->name('lending.store');
            Route::get('/lending/{lent}', [\App\Http\Controllers\LentController::class, 'show'])->name('lending.show');
            Route::get('/lending/{lent}/edit', [\App\Http\Controllers\LentController::class, 'edit'])->name('lending.edit');
            Route::put('/lending/{lent}', [\App\Http\Controllers\LentController::class, 'update'])->name('lending.update');
            Route::delete('/lending/{lent}', [\App\Http\Controllers\LentController::class, 'destroy'])->name('lending.destroy');
            Route::post('/lending/{lent}/payment', [\App\Http\Controllers\LentController::class, 'addPayment'])->name('lending.add-payment');
            Route::post('/lending/{lent}/mark-paid', [\App\Http\Controllers\LentController::class, 'markAsPaid'])->name('lending.mark-paid');
            Route::post('/lending/{lent}/cancel', [\App\Http\Controllers\LentController::class, 'cancel'])->name('lending.cancel');
            Route::post('/lending/{lent}/confirm-payment', [\App\Http\Controllers\LentController::class, 'confirmPayment'])->name('lending.confirm-payment');
            Route::post('/lending/{lent}/reject-payment', [\App\Http\Controllers\LentController::class, 'rejectPayment'])->name('lending.reject-payment');
});

// Admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/travels', [AdminController::class, 'travels'])->name('admin.travels');
    Route::get('/admin/currency-settings', [AdminController::class, 'currencySettings'])->name('admin.currency.settings');
    Route::post('/admin/currency-settings', [AdminController::class, 'updateCurrencySettings'])->name('admin.currency.update');
    Route::post('/admin/custom-currencies', [AdminController::class, 'storeCustomCurrency'])->name('admin.custom-currencies.store');
    Route::patch('/admin/custom-currencies/{customCurrency}', [AdminController::class, 'updateCustomCurrency'])->name('admin.custom-currencies.update');
    Route::delete('/admin/custom-currencies/{customCurrency}', [AdminController::class, 'deleteCustomCurrency'])->name('admin.custom-currencies.delete');
    Route::patch('/admin/custom-currencies/{customCurrency}/toggle', [AdminController::class, 'toggleCustomCurrency'])->name('admin.custom-currencies.toggle');
    Route::patch('/admin/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.update-role');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::delete('/admin/travels/{travel}', [AdminController::class, 'deleteTravel'])->name('admin.travels.delete');

    // System Settings routes
    Route::get('/admin/settings', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'index'])->name('admin.settings');
    Route::post('/admin/settings/branding', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'updateBranding'])->name('admin.settings.branding');
    Route::post('/admin/settings/currency', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'updateCurrency'])->name('admin.settings.currency');
    Route::post('/admin/settings/currency/add', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'addCustomCurrency'])->name('admin.settings.currency.add');
    Route::delete('/admin/settings/currency/{code}', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'removeCustomCurrency'])->name('admin.settings.currency.remove');
    Route::post('/admin/settings/auth-pages', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'updateAuthPages'])->name('admin.settings.auth-pages');
    Route::post('/admin/settings/send-notification', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'sendNotification'])->name('admin.settings.send-notification');
    Route::post('/admin/settings/social-media', [\App\Http\Controllers\Admin\SystemSettingsController::class, 'updateSocialMedia'])->name('admin.settings.social-media');

    // Admin Review routes
    Route::middleware('admin')->group(function () {
        Route::get('/admin/reviews', [\App\Http\Controllers\Admin\AdminReviewController::class, 'index'])->name('admin.reviews.index');
        Route::get('/admin/reviews/{review}', [\App\Http\Controllers\Admin\AdminReviewController::class, 'show'])->name('admin.reviews.show');
        Route::post('/admin/reviews/{review}/approve', [\App\Http\Controllers\Admin\AdminReviewController::class, 'approve'])->name('admin.reviews.approve');
        Route::post('/admin/reviews/{review}/disapprove', [\App\Http\Controllers\Admin\AdminReviewController::class, 'disapprove'])->name('admin.reviews.disapprove');
        Route::post('/admin/reviews/{review}/feature', [\App\Http\Controllers\Admin\AdminReviewController::class, 'feature'])->name('admin.reviews.feature');
        Route::post('/admin/reviews/{review}/unfeature', [\App\Http\Controllers\Admin\AdminReviewController::class, 'unfeature'])->name('admin.reviews.unfeature');
        Route::post('/admin/reviews/{review}/allow-review-again', [\App\Http\Controllers\Admin\AdminReviewController::class, 'allowReviewAgain'])->name('admin.reviews.allow-review-again');
        Route::delete('/admin/reviews/{review}', [\App\Http\Controllers\Admin\AdminReviewController::class, 'destroy'])->name('admin.reviews.destroy');
        Route::post('/admin/reviews/bulk-action', [\App\Http\Controllers\Admin\AdminReviewController::class, 'bulkAction'])->name('admin.reviews.bulk-action');
    });

    // Admin Wallet routes
    Route::middleware('admin')->group(function () {
        Route::get('/admin/wallet', [\App\Http\Controllers\AdminWalletController::class, 'index'])->name('admin.wallet.index');
        Route::get('/admin/wallet/pending', [\App\Http\Controllers\AdminWalletController::class, 'pendingRequests'])->name('admin.wallet.pending');
        Route::post('/admin/wallet/transactions/{transaction}/approve', [\App\Http\Controllers\AdminWalletController::class, 'approveTransaction'])->name('admin.wallet.approve');
        Route::post('/admin/wallet/transactions/{transaction}/reject', [\App\Http\Controllers\AdminWalletController::class, 'rejectTransaction'])->name('admin.wallet.reject');
        Route::get('/admin/wallet/history', [\App\Http\Controllers\AdminWalletController::class, 'transactionHistory'])->name('admin.wallet.history');
        Route::get('/admin/wallet/users', [\App\Http\Controllers\AdminWalletController::class, 'userWallets'])->name('admin.wallet.users');
        Route::get('/admin/wallet/transactions/{transaction}', [\App\Http\Controllers\AdminWalletController::class, 'showTransaction'])->name('admin.wallet.transaction.show');
        Route::get('/admin/wallet/stats', [\App\Http\Controllers\AdminWalletController::class, 'getStats'])->name('admin.wallet.stats');
    });
});

// Public reviews page (no auth required)
Route::get('/reviews', [\App\Http\Controllers\ReviewController::class, 'publicIndex'])->name('reviews.public');

// Review routes (for regular users)
Route::middleware('auth')->group(function () {
    Route::get('/reviews/create', [\App\Http\Controllers\ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/show', [\App\Http\Controllers\ReviewController::class, 'show'])->name('reviews.show');
    Route::get('/reviews/edit', [\App\Http\Controllers\ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews', [\App\Http\Controllers\ReviewController::class, 'update'])->name('reviews.update');
});

// Travel Template routes
Route::get('/templates/discover', [\App\Http\Controllers\TravelTemplateController::class, 'discover'])->name('templates.discover');

// Authenticated template routes
Route::middleware('auth')->group(function () {
    Route::get('/templates', [\App\Http\Controllers\TravelTemplateController::class, 'index'])->name('templates.index');
    Route::get('/templates/create', [\App\Http\Controllers\TravelTemplateController::class, 'create'])->name('templates.create');
    Route::post('/templates', [\App\Http\Controllers\TravelTemplateController::class, 'store'])->name('templates.store');
    Route::get('/my-templates', [\App\Http\Controllers\TravelTemplateController::class, 'myTemplates'])->name('templates.my');
    Route::get('/templates/{template}/edit', [\App\Http\Controllers\TravelTemplateController::class, 'edit'])->name('templates.edit');
    Route::put('/templates/{template}', [\App\Http\Controllers\TravelTemplateController::class, 'update'])->name('templates.update');
    Route::delete('/templates/{template}', [\App\Http\Controllers\TravelTemplateController::class, 'destroy'])->name('templates.destroy');
        Route::post('/templates/{template}/copy', [\App\Http\Controllers\TravelTemplateController::class, 'copy'])->name('templates.copy');
        Route::post('/templates/{template}/import', [\App\Http\Controllers\TravelTemplateController::class, 'import'])->name('templates.import');
        Route::delete('/templates/{template}/remove-copied', [\App\Http\Controllers\TravelTemplateController::class, 'removeCopied'])->name('templates.remove-copied');
        Route::post('/templates/{template}/generate-share-code', [\App\Http\Controllers\TravelTemplateController::class, 'generateShareCode'])->name('templates.generate-share-code');
        Route::get('/templates/redeem', [\App\Http\Controllers\TravelTemplateController::class, 'showRedeemForm'])->name('templates.redeem');
        Route::post('/templates/redeem', [\App\Http\Controllers\TravelTemplateController::class, 'redeemTemplate'])->name('templates.redeem.submit');
});

// Public template routes (must be after authenticated routes to avoid conflicts)
Route::get('/templates/{template}', [\App\Http\Controllers\TravelTemplateController::class, 'show'])->name('templates.show');

require __DIR__.'/auth.php';
