<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PMMDashboardController;
use App\Http\Controllers\PMController;
use App\Http\Controllers\PMMController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AmazonController;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\WithdrawalController;

use App\Mail\TestEmail;



Route::get('/test-mail', function () {
    Mail::raw('This is a test email from Laravel SMTP!', function ($message) {
        $message->to('mabdullah.webtech@gmail.com')
                ->subject('Test Email')
                ->from('giveaway@getgiveawayproducts.com', 'Giveaway ');
    });

    return 'Test email sent.';
});


Route::get('/admin/login-as/{user}', [AdminController::class, 'loginAsUser'])->name('admin.loginAsUser');



Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::get('/register/{referral_code?}', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/emails', [EmailController::class, 'index'])->name('emails.index');
Route::post('/emails', [EmailController::class, 'store'])->name('emails.store');
Route::delete('/emails/{id}', [EmailController::class, 'destroy'])->name('emails.destroy');

Route::get('/withdraw', [WithdrawalController::class, 'index'])->name('withdraw.index');
Route::post('/withdraw/request', [WithdrawalController::class, 'store'])->name('withdraw.store');

Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->role . '.dashboard'); // Redirect if logged in
    }
    return view('auth.login');
})->name('login');

Route::get('/', [AuthController::class, 'welcome']);
Route::view('/about', 'about')->name('about');
Route::view('/amazon', 'amazon')->name('amazon');

Route::get('/seeproducts', [ProductController::class, 'seeproducts']);

Route::get('/noorder', [ProductController::class, 'noorder']);


Route::get('/allgetproducts', [ProductController::class, 'hammadproducts']);
Route::get('/stopproducts', [ProductController::class, 'stopproducts']);
Route::get('seeproducts/products/{id}', [ProductController::class, 'seeproductsview'])->name('seeproduct.view');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/user/{id}/profile', [AdminController::class, 'show'])->name('user.profile');


Route::get('/register', function () {
    return view('auth.register'); // Registration page
})->name('register');

Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');


    Route::get('/add-product', function() {
        return view('pmm.add_products');
    })->name('pmm.add_products');



    Route::get('/notifications/{notification}/read', [OrderController::class, 'markAsRead'])->name('notifications.read');



Route::get('/profile', [PMController::class, 'profile'])->name('profile');
Route::post('/profile/update', [PMController::class, 'updateProfile'])->name('profile.update');



    Route::get('/admin/users', [AdminController::class, 'showUsers'])->name('admin.users');

    // Route to show the edit user form
    Route::get('/admin/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');

    // Route to update user details (name, email, password, role)
    Route::put('/admin/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');

    // Route to delete a user
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.destroy');

    Route::put('/admin/users/{id}/update-manager', [AdminController::class, 'updateManager'])->name('admin.users.updateManager');




    Route::get('/notifications', function () {
        return view('pmm.notifications');
    })->name('notifications.index');

Route::patch('/toggle-user-status/{user}', [PMMController::class, 'UsertoggleStatus']);

    Route::get('/test-email', function () {
        $toEmail = 'ammeliaasta@gmail.com';  // The recipient email
        $subject = 'Test Email from SendGrid'; // The subject of the email

        // Send an empty email without any content in the body
        Mail::raw('', function ($message) use ($toEmail, $subject) {
            $message->to($toEmail)
                    ->subject($subject);  // Set the subject
        });

        return 'Empty test email sent!';
    });










// Route to show the messages
Route::get('/chat', [ChatController::class, 'index'])->name('chat');


Route::get('/chat/{id}', [ChatController::class, 'showChat'])->name('chat.show');

Route::post('/user/send-message/{id}', [ChatController::class, 'UsersendMessage'])->name('usersend-message');

// Route to send a message
Route::post('/send-message', [ChatController::class, 'sendMessage'])->name('send-message');

// Route::post('/send-message', [ChatController::class, 'sendMessage']);
Route::get('/messages', [ChatController::class, 'getMessages']);



Route::get('/send-to-manager', [ChatController::class, 'sendToManagerForm'])->name('send-to-manager-form');

// Route to handle sending a message to the manager
Route::post('/send-to-manager', [ChatController::class, 'sendToManager'])->name('send-to-manager');

Route::get('/chat/manager', [ChatController::class, 'showMessagesToManager'])->name('chat.to-manager');







    // Route to handle the form submission for adding a product
    // Route::post('/add-product', [ProductController::class, 'store'])->name('pmm.products');


    // Route::get('/pm/products', [PMController::class, 'index'])->name('pm.products');
    Route::get('/pm/dashboard', [PMController::class, 'dashboard'])->name('pm.dashboard');

    // Route::get('/create-order/{reservationId}', [OrderController::class, 'createOrderFromReservation'])->name('order.create');
    // Route::get('/create-order/{productId}', [OrderController::class, 'createOrder'])->name('order.create');

    Route::get('pm/orders/search', [OrderController::class, 'search'])->name('orders.search');



    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    Route::post('/reserve/{id}', [OrderController::class, 'reserve'])->name('reserve');
    Route::post('/products/{productId}/assign-pms', [ProductController::class, 'assignPM']);
    // Route::get('/pm/products', [PMController::class, 'index'])->name('pm.products');

    // Route for submitting an order
    Route::post('/order/submit/{id}', [OrderController::class, 'submitOrder'])->name('submit.order');
    // Route::get('/products/{id}', [ProductController::class, 'view'])->name('product.view');
    Route::get('pm/products/{id}', [ProductController::class, 'pmview'])->name('pm.product.view');



    Route::get('/notifications', [PMMDashboardController::class, 'showNotifications'])->name('notifications.show');
Route::delete('/notifications/{id}', [PMMDashboardController::class, 'markAsRead'])->name('notifications.markAsRead');

Route::get('/notifications/count', [PMMDashboardController::class, 'getUnreadNotificationsCount']);
// Route::get('/notifications/show', [PMMDashboardController::class, 'show'])->name('notifications.show');
  Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');


Route::get('pm/notifications', [PMController::class, 'PMshowNotifications'])->name('notifications.pmshow');
Route::get('po/notifications', [PMController::class, 'POPNotifications'])->name('notifications.popshow');

Route::delete('pm/notifications/{id}', [PMController::class, 'PMmarkAsRead'])->name('notifications.pmmarkAsRead');

Route::delete('po/notifications/{id}', [PMController::class, 'POmarkAsRead'])->name('notifications.pomarkAsRead');


    Route::get('/pmm/dashboard', [PMMDashboardController::class, 'index'])->name('pmm.dashboard');



    Route::post('/pm/reserve/{productId}', [PMController::class, 'reserveProduct'])->name('pm.reserve');
    Route::post('/pm/create-order', [PMController::class, 'createOrder'])->name('pm.createOrder');
    Route::get('/orders', [PMController::class, 'viewOrders'])->name('orders.view');
    Route::post('/orders', [OrderController::class, 'store'])->name('order.store');
    Route::get('/order/create/{product}', [OrderController::class, 'create'])->name('order.create');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('order.edit');
    Route::put('/orders/{id}', [OrderController::class, 'update'])->name('order.update');
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('order.updateStatus');




// Show orders for the PMM
// Show orders for PMM
Route::get('/pmm/orders', [PMMController::class, 'showOrdersForPMM'])->name('pmm.orders.index');
Route::get('/pmm/orders/refunded', [PMMController::class, 'showRefundedForPMM'])->name('pmm.orders.refunded');
Route::get('/pmm/orders/reviewed', [PMMController::class, 'showReviewedForPMM'])->name('pmm.orders.reviewed');
Route::get('/pmm/orders/ordered', [PMMController::class, 'showOrderedForPMM'])->name('pmm.orders.ordered');
Route::get('/pmm/orders/delivered', [PMMController::class, 'showDeliveredForPMM'])->name('pmm.orders.delivered');
Route::get('/pmm/orders/canceled', [PMMController::class, 'showCanceledForPMM'])->name('pmm.orders.canceled');
Route::get('/pmm/orders/onhold', [PMMController::class, 'showOnholdForPMM'])->name('pmm.orders.onhold');



// Edit order for PMM
// Route::get('/orders/edit/{orderId}', [PMMController::class, 'editOrderForPMM'])->name('orders.edit');
// Route to show the edit form (GET request)
Route::get('/orders/edit/{orderId}', [PMMController::class, 'editOrderForPMM'])->name('orders.edit');

// Route to update the order (POST request)
Route::put('/orders/update/{orderId}', [OrderController::class, 'updateOrderForPMM'])->name('orders.update');



Route::get('/pmm-users', [PMMController::class, 'showPMMUsers'])->name('pmm.users.index');
Route::delete('/delete-user/{id}', [PMMController::class, 'deleteUser'])->name('users.delete');

Route::patch('/toggle-user-status/{id}', [PMMController::class, 'toggleUserStatus']);



Route::get('products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('products/{id}/update', [ProductController::class, 'update'])->name('products.update');
Route::post('products/{id}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggleStatus');

Route::get('/pmm/orders/{orderId}', [OrderController::class, 'show'])->name('orders.show');


// Route::get('pmm/orders/refunded', [PMMController::class, 'showRefunded'])->name('pmm.orders.refunded');
// Route::get('pmm/orders/ordered', [PMMController::class, 'showOrdered'])->name('orders.ordered');

// Route::get('pmm/orders/reviewed', [PMMController::class, 'showReviewed'])->name('orders.reviewed');
// Route::get('pmm/orders/canceled', [PMMController::class, 'showCanceled'])->name('orders.canceled');
// Route::get('pmm/orders/delivered', [PMMController::class, 'showDelivered'])->name('orders.delivered');
// Route::get('pmm/orders/onhold', [PMMController::class, 'showOnHold'])->name('orders.onhold');


Route::get('/pmm/my-products', [PMMDashboardController::class, 'myProducts'])->name('pmm.myProducts');
Route::get('/pmm/my-inactiveproducts', [PMMDashboardController::class, 'myinactiveProducts'])->name('pmm.myinactiveProducts');

    Route::post('/pmm/products', [PMMDashboardController::class, 'storeProduct']);
    // Route::post('/pmm/products/{productId}/assign-pms', [PMMDashboardController::class, 'assignPMs']);
    // Route::get('/pmm/products/assigned', [PMMDashboardController::class, 'assignedProducts']);
    Route::post('/pmm/add-pm', [PMMDashboardController::class, 'addPM']);  // To manually add a PM
    Route::post('/products', [PMMDashboardController::class, 'storeProduct'])->name('pmm.products');  // Add this route for storing products
    // Route::post('/pmm/assign-pm', [PMMDashboardController::class, 'assignPM'])->name('pmm.assign-pm');
    // Route::post('/pmm/assign-pm/{productId}', [PMMDashboardController::class, 'assignPM'])->name('pmm.assign-pm');
    // Route::get('/assigned-products', [ProductController::class, 'assignedProducts'])->name('products.assigned')->middleware('auth');
    // Route::get('/my-products', [ProductController::class, 'assignedProducts'])->name('products.assigned')->middleware('auth');





    Route::get('/pmm/create-pm', function () {
        return view('pmm.create_pm');
    })->name('pmm.createPMForm');
    Route::post('/pmm/create-pm', [PMMController::class, 'createPM'])->name('pmm.createPM');
Route::middleware(['auth'])->get('/pm/products', [PMController::class, 'index'])->name('pm.products');
Route::get('/pm/inactiveproducts', [PMController::class, 'inactiveindex'])->name('pm.inactiveproducts');
Route::get('/orders', [OrderController::class, 'index'])->name('pm.orders');
Route::get('/pm/orders/reviewed', [OrderController::class, 'reviewedOrders'])->name('pm.reviewed');
Route::get('/pm/orders/ordered', [OrderController::class, 'orderedOrders'])->name('pm.ordered');
Route::get('/pm/orders/delivered', [OrderController::class, 'deliveredOrders'])->name('pm.delivered');
Route::get('/pm/orders/onhold', [OrderController::class, 'onholdOrders'])->name('pm.onhold');
Route::get('/pm/orders/canceled', [OrderController::class, 'canceledOrders'])->name('pm.canceled');
Route::get('/pm/orders/refunded', [OrderController::class, 'refundedOrders'])->name('pm.refunded');

Route::get('/order/view/{id}', [OrderController::class, 'view'])->name('order.view');

Route::get('/products/{id}', [ProductController::class, 'pmmshow'])->name('pmm.products.view');
Route::get('/inactiveproducts/{id}', [ProductController::class, 'pmminactiveshow'])->name('pmm.products.inactiveview');

    // Route::get('/admin/dashboard', function () {
    //     return view('admin.dashboard');
    // })->name('admin.dashboard');

 Route::get('/admin/products', [ProductController::class, 'adminIndex'])->name('admin.products');
    Route::post('/admin/products/add', [ProductController::class, 'store'])->name('admin.products.store');


});



// // Public routes (for login and register)
// Route::get('/login', function () { return view('auth.login'); })->name('login');
// Route::post('/login', [AuthController::class, 'login']);
// Route::get('/register', function () { return view('auth.register'); })->name('register');
// Route::post('/register', [AuthController::class, 'register']);

// // Dashboard Routes
// Route::middleware(['auth', 'role:user'])->group(function () {
//     Route::get('/user/dashboard', function () { return view('user.dashboard'); })->name('user.dashboard');
//     Route::get('/products', [ProductController::class, 'index'])->name('products');
//     Route::post('/reserve/{id}', [OrderController::class, 'store'])->name('reserve');
// });

// Route::middleware(['auth', 'role:admin'])->group(function () {
//     Route::get('/admin/products', [ProductController::class, 'adminIndex'])->name('admin.products');
//     Route::post('/admin/products/add', [ProductController::class, 'store'])->name('admin.products.store');
//     Route::put('/order/update/{id}', [OrderController::class, 'update'])->name('order.update');
//     Route::get('/admin/dashboard', function () { return view('admin.dashboard'); })->name('admin.dashboard');
// });
