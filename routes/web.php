<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\HijamaController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\ProductFaqController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ClinicPaymentController;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Mail;

use App\Models\ProductImage;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');

Route::get('/products', [HomeController::class, 'products'])->name('products');
Route::get('/category/{categorySlug}/{subCategorySlug}', [HomeController::class, 'subcategory'])
    ->name('subcategory');

Route::get('/hijama', [HomeController::class, 'hijama'])->name('hijama');

Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/appointment', [AppointmentController::class, 'index'])
    ->name('appointment');

Route::post('/appointment', [AppointmentController::class, 'store'])
    ->name('appointment.store');




          Route::get('/category/{slug}', [HomeController::class, 'category'])
    ->name('category.show');

Route::get('/category/{categorySlug}/{subCategorySlug}', [HomeController::class, 'subcategory'])
    ->name('subcategory.show');

Route::get('/product/{slug}', [HomeController::class, 'product'])
    ->name('product.show');


//ADMIN DASHBOARD ROUTES

              Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

              Route::resource('clinic-payments', ClinicPaymentController::class);
     
             Route::resource('product-faqs', ProductFaqController::class);

             Route::resource('appointments', AdminAppointmentController::class)->names('appointments');

             Route::get('/reviews', [AdminReviewController::class, 'index'])
    ->name('reviews.index');

Route::patch('/reviews/{review}/approve', [AdminReviewController::class, 'approve'])
    ->name('reviews.approve');

Route::patch('/reviews/{review}/reject', [AdminReviewController::class, 'reject'])
    ->name('reviews.reject');

Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])
    ->name('reviews.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])
    ->name('notifications.index');

Route::get('/notifications/{notification}', [NotificationController::class, 'read'])
    ->name('notifications.read');

             Route::get(
    'clinic-payments/{clinicPayment}/receipt',
    [ClinicPaymentController::class, 'receipt']
)->name('clinic-payments.receipt');

             Route::patch(
    'appointments/{appointment}/status',
    [AdminAppointmentController::class, 'updateStatus']
)->name('appointments.updateStatus');
                   /*
                   |--------------------------------------------------------------------------
                      | Dashboard
                     |--------------------------------------------------------------------------
                     */

              Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
              Route::get('/hijama/{booking}', [HijamaController::class, 'show'])
    ->name('hijama.show');
    Route::get(
    '/hijama/{appointment}',
    [HijamaController::class,'show']
)->name('hijama.show');


        /*
        |--------------------------------------------------------------------------
        | Products Module
        |--------------------------------------------------------------------------
        */

        Route::resource('categories', CategoryController::class);

        Route::resource('subcategories', SubCategoryController::class);

        Route::resource('products', ProductController::class);

        Route::resource('inventory', InventoryController::class)
            ->only(['index', 'edit', 'update']);

            Route::get('/get-subcategories/{category}',
             [ProductController::class,'getSubCategories'])
            ->name('products.subcategories');

       
              Route::delete(
               '/admin/product-gallery/{image}',
              [ProductController::class,'deleteGallery']
                )->name('admin.products.gallery.delete');

                /*
        
        /*
        |--------------------------------------------------------------------------
        | Orders
        |--------------------------------------------------------------------------
        */

        Route::resource('orders', OrderController::class)
            ->only(['index', 'show', 'edit', 'update']);

        Route::patch('/orders/{order}/payment-status', [OrderController::class, 'updatePaymentStatus'])
    ->name('admin.orders.updatePaymentStatus');

Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
    ->name('admin.orders.updateStatus');
        /*
        |--------------------------------------------------------------------------
        | Clinic
        |--------------------------------------------------------------------------
        */

        Route::resource('appointments', AdminAppointmentController::class);

Route::resource('hijama', HijamaController::class);

Route::resource('patients', PatientController::class);

       

        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */

        Route::resource('reports', ReportController::class)
            ->only(['index']);


        /*
        |--------------------------------------------------------------------------
        | Settings
        |--------------------------------------------------------------------------
        */

        Route::resource('settings', SettingController::class)
            ->only(['index', 'update']);

            // Orders
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');

            Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
    ->name('orders.updateStatus');

    Route::patch('/orders/{order}/payment-status', [OrderController::class, 'updatePaymentStatus'])
    ->name('orders.updatePaymentStatus');

    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])
    ->name('orders.invoice');

    });

    Route::middleware('auth')->group(function () {

    Route::post('/review/store',[ReviewController::class,'store'])
            ->name('review.store');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/cart/add',[CartController::class,'add'])
    ->name('cart.add');

Route::get('/cart',[CartController::class,'index'])
    ->name('cart.index');

Route::patch('/cart/update/{cart}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/remove/{cart}', [CartController::class, 'destroy'])
    ->name('cart.remove');
    



    Route::get('/checkout',
        [CheckoutController::class,'index'])
        ->name('checkout.index');

    Route::post('/checkout/place-order',
        [CheckoutController::class,'placeOrder'])
        ->name('checkout.place');

    Route::get('/order-success/{order}',
        [CheckoutController::class,'success'])
        ->name('checkout.success');

        Route::post('/order/{order}/reupload-receipt', [CheckoutController::class, 'reUploadReceipt'])
    ->name('checkout.reuploadReceipt');

       Route::get('/test-notification', function () {

    NotificationService::create(

        'test',

        'Test Notification',

        'Notification system is working.',

        null,

        null,

        'fa-solid fa-bell',

        'primary'

    );

    return 'Notification Created Successfully';

});

Route::get('/test-email', function () {

    Mail::raw('Haris Herbal Email Test', function ($mail) {

        $mail->to('aali2.free@gmail.com')
             ->subject('Laravel Email Test');

    });

    return 'Email Sent Successfully';

});


Route::post('/admin/notifications/mark-all',
[NotificationController::class,'markAll'])
->name('admin.notifications.markAll');

Route::middleware('auth')->group(function () {

    Route::post('/products/{product}/review', [ReviewController::class, 'store'])
        ->name('reviews.store');

});

// ==============================
// Order Tracking
// ==============================

Route::get('/track-order', [CheckoutController::class, 'trackOrder'])
    ->name('track.order');

Route::post('/track-order', [CheckoutController::class, 'searchOrder'])
    ->name('track.order.search');

Route::post('/track-order/{order}/upload-receipt', [CheckoutController::class, 'reUploadReceipt'])
    ->name('track.order.uploadReceipt');

require __DIR__.'/auth.php';