<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ==================== CONTROLLERS ====================
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;  
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DashboardController;

// Admin Controllers
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\AdminOrderController; // Correct namespace
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\VendorController;

// Vendor Controllers
 use App\Http\Controllers\Vendor\AnalyticsController;
use App\Http\Controllers\Vendor\InventoryController;
use App\Http\Controllers\Vendor\CustomerController;
use App\Http\Controllers\Vendor\ReviewController;
use App\Http\Controllers\Vendor\ShippingController;
use App\Http\Controllers\Vendor\PaymentController;
use App\Http\Controllers\Vendor\SupportController;
use App\Http\Controllers\Vendor\ReportsController;
use App\Http\Controllers\Vendor\VendorDashboardController;
use App\Http\Controllers\Vendor\ProductController as VendorProductController;
  use App\Http\Controllers\Vendor\VendorDiscountController;
use App\Http\Controllers\Vendor\WithdrawController;
use App\Http\Controllers\Vendor\VendorReviewController;
use App\Http\Controllers\Vendor\VendorCustomerController;
use App\Http\Controllers\Vendor\VendorOrderController;
use App\Http\Controllers\Vendor\EarningsController;
  use App\Http\Controllers\Vendor\VendorNotificationController as VendorNotificationController;


/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/

// Image display
Route::get('/test-upload', function() {
    return view('test-upload');
});

Route::post('/test-upload', function(\Illuminate\Http\Request $request) {
    if ($request->hasFile('test_image')) {
        $path = $request->file('test_image')->store('test', 'public');
        return response()->json([
            'success' => true,
            'path' => $path,
            'url' => asset('storage/' . $path),
            'storage_path' => storage_path('app/public/' . $path)
        ]);
    }
    return response()->json(['success' => false]);
});

// Homepage route
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }
    return view('home');
})->name('home');

// User Dashboard Routes (Requires authentication)
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    



    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Notifications - USE NotificationController instead of DashboardController
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('markRead');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('markAllRead');
        Route::delete('/{id}', [NotificationController::class, 'delete'])->name('delete');
        Route::delete('/', [NotificationController::class, 'clearAll'])->name('clearAll');
        Route::get('/count', [NotificationController::class, 'getUnreadCount'])->name('count');
    });
    
    // Orders - Choose one approach (DashboardController or OrderController)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/track', [DashboardController::class, 'trackOrder'])->name('orders.track');
    Route::post('/orders/{order}/cancel', [DashboardController::class, 'cancelOrder'])->name('orders.cancel');
    Route::get('/orders/{order}/invoice', [DashboardController::class, 'downloadInvoice'])->name('orders.invoice');
    
    // Addresses
    Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    // In your user routes group, add:
     // Payment Methods
    Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('payment-methods.index');
    
    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/add/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/remove/{wishlist}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    
    // Reviews
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    
    // Settings
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
});



// Cart Routes
Route::middleware(['auth'])->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::post('/update', [CartController::class, 'update'])->name('update');
    Route::post('/remove', [CartController::class, 'remove'])->name('remove');
    Route::post('/clear', [CartController::class, 'clear'])->name('clear');
    Route::get('/count', [CartController::class, 'getCartCount'])->name('count');
});
// CHECKOUT ROUTES
Route::middleware(['auth'])->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/process', [CheckoutController::class, 'process'])->name('process');
    Route::get('/success/{order}', [CheckoutController::class, 'success'])->name('success');
    Route::get('/cancel', [CheckoutController::class, 'cancel'])->name('cancel');
});
// If you need a user-specific route (optional)
Route::middleware(['auth'])->prefix('user/cart')->name('user.cart.')->group(function () {
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::get('/', [CartController::class, 'index'])->name('index');
});
 //product 

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{product}', [ProductController::class, 'show'])->name('show');
    Route::get('/category/{category}', [ProductController::class, 'byCategory'])->name('category');
    Route::get('/search', [ProductController::class, 'search'])->name('search');
});

// Also add a shop route if you don't have one
Route::get('/shop', [ProductController::class, 'index'])->name('shop.index');


//shop   
Route::get('/shop', [ProductController::class, 'index'])->name('shop.index');


Route::get('/debug-dashboard-view', function() {
    // Check all possible variations
    $checks = [
        'user.dashboard' => view()->exists('user.dashboard'),
        'user.dashboard.index' => view()->exists('user.dashboard.index'),
        'user.dashboard.endex' => view()->exists('user.dashboard.endex'),
    ];
    
    // Check actual files
    $files = [];
    $paths = [
        resource_path('views/user/dashboard.blade.php'),
        resource_path('views/user/dashboard/index.blade.php'),
        resource_path('views/user/dashboard/endex.blade.php'),
        resource_path('views/user/dashboard/'),
    ];
    
    foreach ($paths as $path) {
        $files[basename($path)] = file_exists($path);
    }
    
    return [
        'view_checks' => $checks,
        'file_checks' => $files,
        'controller_view' => 'Check line 50 of DashboardController',
        'current_working_directory' => base_path(),
    ];
});

 
/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Auth::routes(['register' => true]);



/*
|--------------------------------------------------------------------------
| vendor ROUTES
|--------------------------------------------------------------------------
*/
 
Route::middleware(['auth', 'checkrole:vendor'])
    ->prefix('vendor')
    ->name('vendor.')
    ->group(function () {
        
        // ✅ Dashboard
        Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/stats', [VendorDashboardController::class, 'getStats'])->name('dashboard.stats');

    Route::resource('discounts', \App\Http\Controllers\Vendor\VendorDashboardController::class);

// Language routes
Route::post('/change-language', [App\Http\Controllers\LanguageController::class, 'changeLanguage'])->name('language.change');


 Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/analytics/sales-data', [AnalyticsController::class, 'getSalesData'])->name('analytics.sales-data');
        Route::get('/analytics', [App\Http\Controllers\Vendor\AnalyticsController::class, 'index'])->name('analytics');

// ✅ Profile

      // Profile Routes
Route::prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::put('/', [ProfileController::class, 'update'])->name('update');
    Route::post('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::post('/photo', [ProfileController::class, 'updateProfilePhoto'])->name('photo.update');
    Route::post('/bank-account', [ProfileController::class, 'updateBankAccount'])->name('bank.update');


     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });

 

// Vendor Notifications
Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [VendorNotificationController::class, 'index'])->name('index');
    Route::get('/{notification}', [VendorNotificationController::class, 'show'])->name('show');
    Route::post('/{notification}/read', [VendorNotificationController::class, 'markAsRead'])->name('mark-as-read');
    Route::post('/mark-all-read', [VendorNotificationController::class, 'markAllAsRead'])->name('mark-all-read');
    Route::post('/mark-selected-read', [VendorNotificationController::class, 'markSelectedAsRead'])->name('mark-selected-read');
    Route::delete('/{notification}', [VendorNotificationController::class, 'destroy'])->name('destroy');
    Route::post('/clear-all', [VendorNotificationController::class, 'clearAll'])->name('clear-all');
    Route::post('/delete-selected', [VendorNotificationController::class, 'deleteSelected'])->name('delete-selected');
    Route::get('/latest', [VendorNotificationController::class, 'getLatestNotifications'])->name('latest');
    Route::get('/unread-count', [VendorNotificationController::class, 'getUnreadCount'])->name('unread-count');
});
    
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/create', [ProductController::class, 'create'])->name('create');
            Route::get('/', [ProductController::class, 'index'])->name('index');
            Route::post('/', [ProductController::class, 'store'])->name('store');
            Route::get('/{product}', [ProductController::class, 'show'])->name('show');
            Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
            Route::put('/{product}', [ProductController::class, 'update'])->name('update');
            Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
        });
        // ✅ Orders (FIXED - Using correct controller)
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [VendorOrderController::class, 'index'])->name('index');
            Route::get('/pending', [VendorOrderController::class, 'pendingOrders'])->name('pending');
            Route::get('/{order}', [VendorOrderController::class, 'show'])->name('show');
            Route::put('/{order}/status', [VendorOrderController::class, 'updateStatus'])->name('update-status');
        
        
        });

        // In routes/vendor.php - Discount Routes
Route::prefix('discounts')->name('discounts.')->group(function () {
    Route::get('/', [VendorDiscountController::class, 'index'])->name('index');
    Route::get('/create', [VendorDiscountController::class, 'create'])->name('create');
    Route::post('/', [VendorDiscountController::class, 'store'])->name('store');
    Route::get('/{discount}', [VendorDiscountController::class, 'show'])->name('show');
    Route::get('/{discount}/edit', [VendorDiscountController::class, 'edit'])->name('edit');
    Route::put('/{discount}', [VendorDiscountController::class, 'update'])->name('update');
    Route::delete('/{discount}', [VendorDiscountController::class, 'destroy'])->name('destroy');
    Route::post('/{discount}/toggle-status', [VendorDiscountController::class, 'toggleStatus'])->name('toggle-status'); // Add this
});

        // ✅ Withdraw
        Route::get('/withdraw', [WithdrawController::class, 'index'])->name('withdraw');
        Route::post('/withdraw/request', [WithdrawController::class, 'store'])->name('withdraw.request');

 
        
Route::get('earnings', [EarningsController::class, 'index'])->name('earnings.index');
Route::post('earnings/withdraw', [EarningsController::class, 'withdraw'])->name('earnings.withdraw');

// ✅ Reviews
        Route::get('/reviews', [VendorReviewController::class, 'index'])->name('reviews');

        // ✅ Customers
        Route::get('/customers', [VendorCustomerController::class, 'index'])->name('customers');

        // ✅ Analytics
        Route::get('/analytics', function() {
            if (class_exists('\App\Http\Controllers\Vendor\AnalyticsController')) {
                return app('\App\Http\Controllers\Vendor\AnalyticsController')->index();
            }
            return view('vendor.analytics.index');
        })->name('analytics');

        // ✅ Reports
        Route::get('/reports', function() {
            $vendorId = auth()->id();
            
            // Get reports data
            $reports = [
                'sales' => [
                    'today' => \App\Models\Order::where('vendor_id', $vendorId)
                        ->whereDate('created_at', today())
                        ->where('status', 'completed')
                        ->sum('total_amount'),
                    'this_week' => \App\Models\Order::where('vendor_id', $vendorId)
                        ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                        ->where('status', 'completed')
                        ->sum('total_amount'),
                    'this_month' => \App\Models\Order::where('vendor_id', $vendorId)
                        ->whereMonth('created_at', now()->month)
                        ->where('status', 'completed')
                        ->sum('total_amount'),
                ],
                'orders' => [
                    'total' => \App\Models\Order::where('vendor_id', $vendorId)->count(),
                    'pending' => \App\Models\Order::where('vendor_id', $vendorId)
                        ->where('status', 'pending')
                        ->count(),
                    'completed' => \App\Models\Order::where('vendor_id', $vendorId)
                        ->where('status', 'completed')
                        ->count(),
                ],
                'top_products' => \App\Models\Product::where('vendor_id', $vendorId)
                    ->withCount(['orderItems as units_sold' => function($query) {
                        $query->select(\DB::raw('SUM(quantity)'))
                            ->whereHas('order', function($q) {
                                $q->where('status', 'completed');
                            });
                    }])
                    ->orderBy('units_sold', 'desc')
                    ->take(5)
                    ->get()
            ];
            
            return view('vendor.reports.index', compact('reports'));
        })->name('reports');

        // ✅ Other pages
        Route::get('/inventory', function () {
            return view('vendor.inventory.index');
        })->name('inventory');
        
        Route::get('/earnings', function() {
            $vendorId = auth()->id();
            $totalEarnings = \App\Models\Order::where('vendor_id', $vendorId)
                ->where('status', 'completed')
                ->sum('total_amount');
            
            $pendingEarnings = \App\Models\Order::where('vendor_id', $vendorId)
                ->where('status', 'pending')
                ->sum('total_amount');
            
            return view('vendor.earnings.index', compact('totalEarnings', 'pendingEarnings'));
        })->name('earnings');

       
        

        
        Route::get('/settings', function() {
            return view('vendor.settings.index');
        })->name('settings');
        
        Route::get('/support', function() {
            return view('vendor.support.index');
        })->name('support');
        
        Route::get('/subscription', function() {
            $plans = [
                ['id' => 1, 'name' => 'Basic', 'price' => 9.99, 'features' => ['10 Products', 'Basic Support']],
                ['id' => 2, 'name' => 'Pro', 'price' => 29.99, 'features' => ['100 Products', 'Priority Support', 'Analytics']],
                ['id' => 3, 'name' => 'Enterprise', 'price' => 99.99, 'features' => ['Unlimited Products', '24/7 Support', 'Advanced Analytics']],
            ];
            return view('vendor.subscription.index', compact('plans'));
        })->name('subscription');
    });




    
/*
|--------------------------------------------------------------------------
| TEST ROUTE (Optional - can be removed)
|--------------------------------------------------------------------------
*/
Route::get('/test-vendor-controller', function() {
    try {
        $controller = new \App\Http\Controllers\Vendor\VendorDashboardController();
        return [
            'status' => 'success',
            'controller' => get_class($controller),
            'methods' => get_class_methods($controller),
            'file_exists' => file_exists(app_path('Http/Controllers/Vendor/VendorDashboardController.php'))
        ];
    } catch (\Exception $e) {
        return [
            'status' => 'error',
            'message' => $e->getMessage()
        ];
    }
})->middleware('auth');
/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

   Route::get('/admin/settings/general', [SettingsController::class, 'general'])->name('admin.settings.general');

    // Products
    Route::resource('products', AdminProductController::class);

    // Categories
    Route::resource('categories', CategoryController::class);

    // USER MANAGEMENT
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/status/{status}', [UserController::class, 'changeStatus'])->name('users.changeStatus');

    // Customers
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function() {
        Route::get('sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('top-products', [ReportController::class, 'topProducts'])->name('top-products');
        Route::get('customers', [ReportController::class, 'customers'])->name('customers');
        Route::get('revenue', [ReportController::class, 'revenue'])->name('revenue');
    });

    // Coupons
    Route::resource('coupons', CouponController::class);

    // Vendors Management
    Route::prefix('vendors')->name('vendors.')->group(function() {
        Route::get('/', [VendorController::class, 'index'])->name('index');
        Route::get('/create', [VendorController::class, 'create'])->name('create');
        Route::post('/', [VendorController::class, 'store'])->name('store');
        Route::get('/{vendor}', [VendorController::class, 'show'])->name('show');
        Route::get('/{vendor}/edit', [VendorController::class, 'edit'])->name('edit');
        Route::put('/{vendor}', [VendorController::class, 'update'])->name('update');
        Route::put('/{vendor}/approve', [VendorController::class, 'approve'])->name('approve');
        Route::put('/{vendor}/suspend', [VendorController::class, 'suspend'])->name('suspend');
        Route::put('/{vendor}/activate', [VendorController::class, 'activate'])->name('activate');
        Route::delete('/{vendor}', [VendorController::class, 'destroy'])->name('destroy');
        Route::get('/export', [VendorController::class, 'export'])->name('export');
    });
// ✅ SETTINGS ROUTES (CORRECTED)
   // In your routes/web.php file, find the settings routes section:

Route::prefix('settings')->name('settings.')->group(function() {
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    
    // Use match or change all to POST
    Route::match(['post', 'put'], '/general', [SettingsController::class, 'updateGeneral'])->name('general.update');
    Route::get('/email', [SettingsController::class, 'emailSettings'])->name('email');
    Route::post('/email', [SettingsController::class, 'updateEmailSettings'])->name('email.update');
    Route::post('/email/test', [SettingsController::class, 'sendTestEmail'])->name('email.test');
    Route::get('/payment', [SettingsController::class, 'paymentSettings'])->name('payment');
    Route::post('/payment', [SettingsController::class, 'updatePaymentSettings'])->name('payment.update');
    Route::get('/seo', [SettingsController::class, 'seoSettings'])->name('seo');
    Route::post('/seo', [SettingsController::class, 'updateSeoSettings'])->name('seo.update');
    Route::get('/security', [SettingsController::class, 'securitySettings'])->name('security');
    Route::post('/security', [SettingsController::class, 'updateSecuritySettings'])->name('security.update');
    Route::get('/notification', [SettingsController::class, 'notificationSettings'])->name('notification');
    Route::post('/notification', [SettingsController::class, 'updateNotificationSettings'])->name('notification.update');
    Route::match(['post', 'put'], '/logo', [SettingsController::class, 'updateLogo'])->name('logo.update');
    
    // System tools - all should be POST
    Route::get('/system-info', [SettingsController::class, 'systemInfo'])->name('system-info');
    Route::post('/cache/clear', [SettingsController::class, 'clearCache'])->name('cache.clear');
    Route::post('/backup', [SettingsController::class, 'backupDatabase'])->name('backup');
    Route::post('/optimize', [SettingsController::class, 'optimize'])->name('optimize');
    Route::post('/migrate', [SettingsController::class, 'runMigrations'])->name('migrate');
    Route::get('/logs', [SettingsController::class, 'viewLogs'])->name('logs');
    Route::post('/logs/clear', [SettingsController::class, 'clearLogs'])->name('logs.clear');
    Route::get('/export', [SettingsController::class, 'exportSettings'])->name('export');
    Route::post('/import', [SettingsController::class, 'importSettings'])->name('import');
    Route::post('/reset', [SettingsController::class, 'resetDefaults'])->name('reset');
});

   
 
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/pending', [AdminOrderController::class, 'pending'])->name('orders.pending');
    Route::get('orders/processing', [AdminOrderController::class, 'processing'])->name('orders.processing');
    Route::get('orders/{id}', [AdminOrderController::class, 'view'])->name('orders.view');
    Route::get('orders/{id}/invoice', [AdminOrderController::class, 'generateInvoice'])->name('orders.invoice');
    Route::get('orders/{id}/shipping-label', [AdminOrderController::class, 'printShippingLabel'])->name('orders.shipping-label');
    
    // Order actions
    Route::post('orders/{id}/update-status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('orders/{id}/update-payment', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
    Route::post('orders/{id}/add-note', [AdminOrderController::class, 'addNote'])->name('orders.add-note');
    Route::post('orders/{id}/send-email/{type?}', [AdminOrderController::class, 'sendEmail'])->name('orders.send-email');
    
    // Bulk operations
    Route::post('orders/bulk-update', [AdminOrderController::class, 'bulkUpdate'])->name('orders.bulk-update');
    
    // Reports and exports
    Route::get('orders/reports', [AdminOrderController::class, 'reports'])->name('orders.reports');
    Route::get('orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
    Route::get('orders/search', [AdminOrderController::class, 'search'])->name('orders.search');
    
    // Delete
    Route::delete('orders/{id}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');


    // Notifications
    Route::resource('notifications', AdminNotificationController::class);

    // Audit Logs
    Route::get('logs', [AuditLogController::class, 'index'])->name('logs.index');
});

// Profile route (outside admin group) - Keep only one
Route::get('/profile', [ProfileController::class, 'edit'])->name('user.profile');


// Temporary fix - create the missing route
Route::get('/admin/settings', function () {
    return view('admin.settings.index');
})->name('admin.settings')->middleware(['auth', 'admin']);
/*
|--------------------------------------------------------------------------
| FALLBACK & REDIRECTS
|--------------------------------------------------------------------------
*/
Route::get('/home', function () {
    if (auth()->check()) {
        $user = auth()->user();
        
        switch ($user->user_type) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'vendor':
                return redirect()->route('vendor.dashboard');
            default:
                return redirect()->route('user.dashboard');
        }
    }
    
    return redirect()->route('home');
})->name('home.redirect');

// Debug route to check authentication
Route::get('/debug-auth', function () {
    return response()->json([
        'isAuthenticated' => auth()->check(),
        'user' => auth()->check() ? [
            'id' => auth()->id(),
            'name' => auth()->user()->name,
            'email' => auth()->user()->email,
            'user_type' => auth()->user()->user_type,
        ] : null,
        'session_id' => session()->getId(),
    ]);
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| DIAGNOSTIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/diagnostic/admin-controller', function() {
    try {
        $controller = new \App\Http\Controllers\Admin\AdminOrderController();
        return response()->json([
            'status' => 'SUCCESS',
            'message' => 'AdminOrderController loaded successfully',
            'methods' => get_class_methods($controller),
            'file_path' => realpath(app_path('Http/Controllers/Admin/AdminOrderController.php')),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'ERROR',
            'message' => $e->getMessage(),
            'suggestion' => 'Check if file exists at: app/Http/Controllers/Admin/AdminOrderController.php',
        ]);
    }
});

Route::get('/diagnostic/route-check', function() {
    $routes = [
        'admin.orders.index' => route('admin.orders.index'),
        'user.orders.index' => route('user.orders.index'),
        'vendor.orders.index' => route('vendor.orders.index'),
    ];
    
    return response()->json($routes);
});

Route::get('/diagnostic/controllers', function() {
    $controllers = [
        'Admin\AdminOrderController' => class_exists('App\Http\Controllers\Admin\AdminOrderController'),
        'OrderController (User)' => class_exists('App\Http\Controllers\OrderController'),
        'Vendor\OrderController' => class_exists('App\Http\Controllers\Vendor\OrderController'),
        'Admin\ProductController' => class_exists('App\Http\Controllers\Admin\ProductController'),
        'Vendor\ProductController' => class_exists('App\Http\Controllers\Vendor\ProductController'),
        'Vendor\DashboardController' => class_exists('App\Http\Controllers\Vendor\DashboardController'),
        'Admin\ReportController' => class_exists('App\Http\Controllers\Admin\ReportController'),
        'Admin\SettingsController' => class_exists('App\Http\Controllers\Admin\SettingsController'),
        'Admin\NotificationController' => class_exists('App\Http\Controllers\Admin\NotificationController'),
    ];
    
    return response()->json($controllers);
});