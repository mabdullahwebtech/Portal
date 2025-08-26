<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use App\Notifications\OrderCreatedNotification; // Import the notification class
class OrderController extends Controller
{



// In PMMController.php

public function editOrderForPMM($id)
{
    // Fetch the order to edit
    $order = Order::findOrFail($id);

    // Check if the order's product belongs to the PMM
    if (!Auth::user()->products->contains($order->product)) {
        return redirect()->route('pmm.orders.index')->with('error', 'You are not authorized to edit this order.');
    }

    return view('pmm.orders.edit', compact('order'));
}



// In PMMController.php

// public function updateOrderForPMM(Request $request, $id)
// {
//     // Fetch the order to update
//     $order = Order::findOrFail($id);

//     // Check if the order's product belongs to the PMM
//     if (!Auth::user()->products->contains($order->product)) {
//         return redirect()->route('pmm.orders.index')->with('error', 'You are not authorized to update this order.');
//     }

//     // Validate the request
//     $request->validate([
//         'order_number' => 'required|string|unique:orders,order_number,' . $id,
//         'email' => 'required|email',
//         'status' => 'required|in:Ordered,Reviewed,Delivered,Refunded',
//     ]);

//     // Update the order details
//     $order->order_number = $request->order_number;
//     $order->email = $request->email;
//     $order->status = $request->status;

//     // Save the updated order
//     $order->save();

//     return redirect()->route('pmm.orders.index')->with('success', 'Order updated successfully!');
// }




public function search(Request $request)
{
    $searchQuery = $request->input('search');
    $orders = Order::where('order_number', 'like', "%{$searchQuery}%")
        ->orWhere('email', 'like', "%{$searchQuery}%")
        ->get();

    return view('pm.orders', compact('orders'));
}



public function store(Request $request)
{
    $request->validate([
        'product_id'   => 'required',
        'order_number' => 'required|string',
        'email'        => 'required|email',
        'order_image'  => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);


    // Handle file upload
    if ($request->hasFile('order_image')) {
        $imagePath = $request->file('order_image')->store('orders', 'public');
    }
    
     if ($request->hasFile('summary_image')) {
        $imagePaths = $request->file('summary_image')->store('summary', 'public');
    }

    // Find the product
    $product = Product::find($request->product_id);
    $user = $product->pmm->id; // PM who added the product
    $userauth  = auth()->user();
    // Check stock availability
    if ($product->quantity <= 0) {
        return redirect()->route('pm.dashboard')->with('error', 'Sorry, this product is out of stock.');
    }

    // Create order
    $order = new Order();
    $order->pmm_id = $product->pmm_id;
    $order->product_id = $request->product_id;
    $order->order_number = $request->order_number;
    $order->email = $request->email;
    $order->order_image = $imagePath ?? null;
     $order->summary_image = $imagePaths ?? null;
    $order->pm_id = auth()->id(); // Assign logged-in PM
    $order->save();

    // Reduce product quantity
    $product->decrement('quantity', 1);

    // Store notification in database
    DB::table('notifications')->insert([
        'user_id' => $user,
        'order_id' => $order->id, // PM who added the product
         // PM who added the product
        'message' => " {$userauth->name} Placed New Order (#{$order->order_number}) on {$product->name} .",
        'is_read' => false,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('pm.dashboard')->with('success', 'Order created successfully!');
}


public function markAsRead($notificationId)
{
    $notification = auth()->user()->notifications()->find($notificationId);
    $notification->markAsRead();

    return back();
}



    public function index()
    {
        $user = auth()->user();

        // Show orders where the PM is assigned or PMM is linked through the product
        $orders = Order::where('pm_id', $user->id)
            ->orWhereHas('product.pm_manager', function ($query) use ($user) {
                $query->where('id', $user->id);
            })
            ->get();

            // return view('pm.orders', compact('orders'));

        return view('pm.orders', compact('orders'));
    }


    public function reviewedOrders()
    {
        // Get the authenticated user
        $user = auth()->user();

        // Retrieve orders where the pm_id matches the authenticated user or where the user is the PM manager of the product
      $orders = Order::where('pm_id', $user->id)
    ->orWhereHas('product.pm_manager', function ($query) use ($user) {
        $query->where('id', $user->id); // User is PM manager of the product
    })
    ->where('status', 'Reviewed') // Only get orders with status 'Reviewed'
    ->orderBy('updated_at', 'desc') // Sort by updated_at in descending order
    ->get();
        // Pass the retrieved orders to the 'pm.reviewed' view
        return view('pm.reviewed', compact('orders'));
    }


    public function show($orderId)
    {
        // Fetch the order with its related product and PM (Product Manager) information
        $order = Order::with('product', 'pm')  // Assuming relationship exists
                      ->findOrFail($orderId);

        // Return the view with order data
        return view('pmm.orders.view', compact('order'));
    }


    public function orderedOrders()
    {
        $user = auth()->user();

       $orders = Order::where(function ($query) use ($user) {
                $query->where('pm_id', $user->id)
                    ->orWhereHas('product.pm_manager', function ($q) use ($user) {
                        $q->where('id', $user->id);
                    });
            })
            ->where('status', 'Ordered') // Filter by status 'Ordered'
            ->orderBy('created_at', 'desc') // Sort by created_at in descending order
            ->get();

        return view('pm.ordered', compact('orders'));
    }


    public function deliveredOrders()
{
    $user = auth()->user();

    $orders = Order::where(function ($query) use ($user) {
            $query->where('pm_id', $user->id)
                ->orWhereHas('product.pm_manager', function ($q) use ($user) {
                    $q->where('id', $user->id);
                });
        })
        ->where('status', 'Delivered') // Ensuring only 'Delivered' orders are fetched
          ->orderBy('updated_at', 'desc')
        ->get();

    return view('pm.delivered', compact('orders'));
}


    public function onholdOrders()
{
    $user = auth()->user();

    $orders = Order::where(function ($query) use ($user) {
            $query->where('pm_id', $user->id)
                ->orWhereHas('product.pm_manager', function ($q) use ($user) {
                    $q->where('id', $user->id);
                });
        })
        ->where('status', 'onhold') // Ensuring only 'Delivered' orders are fetched
          ->orderBy('updated_at', 'desc')
        ->get();

    return view('pm.onhold', compact('orders'));
}

    public function canceledOrders()
{
    $user = auth()->user();

    $orders = Order::where(function ($query) use ($user) {
            $query->where('pm_id', $user->id)
                ->orWhereHas('product.pm_manager', function ($q) use ($user) {
                    $q->where('id', $user->id);
                });
        })
        ->where('status', 'canceled') // Ensuring only 'Delivered' orders are fetched
          ->orderBy('updated_at', 'desc')
        ->get();

    return view('pm.canceled', compact('orders'));
}


public function refundedOrders()
{
    $user = auth()->user();

    $orders = Order::where(function ($query) use ($user) {
            $query->where('pm_id', $user->id)
                ->orWhereHas('product.pm_manager', function ($q) use ($user) {
                    $q->where('id', $user->id);
                });
        })
        ->where('status', 'Refunded') // Ensure 'Refunded' exists in DB
          ->orderBy('updated_at', 'desc')
        ->get();

    return view('pm.refunded', compact('orders'));
}



    public function edit($id)
    {
        $order = Order::findOrFail($id);
        return view('order.edit', compact('order'));
    }



    public function updateOrderForPMM(Request $request, $orderId) {
        $order = Order::findOrFail($orderId);

        $validated = $request->validate([
            'product_id' => 'required|integer',
            'status' => 'nullable|string',
            'remarks' => 'nullable|string',
            'refund_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle refund image upload
        $refundImagePath = null;
        if ($request->hasFile('refund_image')) {
            $refundImagePath = $request->file('refund_image')->store('refunds', 'public');
            $order->refund_image = $refundImagePath;
        }

        // Update the order
        $order->update([
            'product_id' => $request->input('product_id'),
            'status' => $request->input('status', $order->status),
            'remarks' => $request->input('remarks', $order->remarks),
            'refund_image' => $refundImagePath ?: $order->refund_image, // Store the uploaded image, or keep null
        ]);
$user = User::findOrFail($order->pm_id);

        DB::table('notifications')->insert([
            'user_id' => $user->id,
            'order_id' => $order->id, // PM who added the product
             // PM who added the product
            'message' => "This Order (#{$order->order_number}) has been {$order->status}  .",
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        // print_r( $refundImagePath);
        // die;
        return redirect()->route('pmm.orders.index')->with('success', 'Order updated successfully');
    }




    public function update(Request $request, $id)
{
    $order = Order::findOrFail($id);

    $request->validate([
        'order_number' => 'required|string|unique:orders,order_number,' . $id,
        'email'        => 'required|email',
        'order_image'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'review_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'refund_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        // 'status'        => 'required|in:Ordered,Reviewed,Delivered,Refunded',
    ]);

    // Handle the order image upload (if any)
    if ($request->hasFile('order_image')) {
        $imagePath = $request->file('order_image')->store('orders', 'public');
        $order->order_image = $imagePath;
    }

    // Handle the review image upload (if any)
    if ($request->hasFile('review_image')) {
        $reviewImagePath = $request->file('review_image')->store('reviews', 'public');
        $order->review_image = $reviewImagePath;
    }

    // Handle the refund image upload (if any)
    if ($request->hasFile('refund_image')) {
        $refundImagePath = $request->file('refund_image')->store('refunds', 'public');
        $order->refund_image = $refundImagePath;
    }

    // Update status field
    $order->status = $request->status;

    // Update other fields
    $order->order_number = $request->order_number;
    $order->email = $request->email;

    
$user = $order->pmm_id;
    // Save changes
    $order->save();
    $pm = User::FindOrFail($user);
            DB::table('notifications')->insert([
                'user_id' => $pm->id,
                'order_id' => $order->id, // PM who added the product
                 // PM who added the product
                'message' => " This Order  {$order->order_number}  has been  {$order->status} .",
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    return redirect()->route('pm.dashboard')->with('success', 'Order updated successfully!');
}


//     public function updateStatus(Request $request, $id)
//     {
//         $user = $order->pmm_id;
//         $order = Order::findOrFail($id);
//         $order->status = $request->status;
//         $order->save();
// $pm = User::FindOrFail($user);
//         DB::table('notifications')->insert([
//             'user_id' => $pm->id,
//             'order_id' => $order->id, // PM who added the product
//              // PM who added the product
//             'message' => "A new order (#{$order->order_number}) has been Reviewd .",
//             'is_read' => false,
//             'created_at' => now(),
//             'updated_at' => now(),
//         ]);
// die;
//         return redirect()->route('pm.dashboard')->with('success', 'Status updated!');
//     }




    public function create($productId)
    {
        $product = Product::findOrFail($productId);
        return view('order.create', compact('product'));
    }




    public function view($id)
    {
        // Retrieve the order by its ID
        $order = Order::findOrFail($id);

        // Return a view and pass the order data
        return view('order.view', compact('order'));
    }







//     public function createOrder(Request $request, $productId)
//     {
//         // Validate the request data
//         $request->validate([
//             'order_number' => 'required|string|unique:orders,order_number', // Validate order number uniqueness
//             'email'        => 'required|email', // Validate email format
//             'order_image'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image (optional)
//         ]);

//         // Find the product
//         $product = Product::findOrFail($productId);

//         // Check if the product has stock available
//         if ($product->quantity <= 0) {
//             return redirect()->route('pm.products')->with('error', 'Sorry, this product is out of stock.');
//         }

//         // Handle file upload if there's an image
//         $imagePath = null;
//         if ($request->hasFile('order_image')) {
//             $imagePath = $request->file('order_image')->store('orders', 'public');
//         }

//         // Generate the order number (You can customize the logic here)
//         $orderNumber = $request->order_number;

//         // Create the order
//         $order = new Order();
//         $order->product_id = $product->id; // From URL (product ID)
//         $order->pm_id = auth()->user()->id; // From authenticated user (PM ID)
//         $order->order_number = $orderNumber; // Order number from the form
//         $order->email = $request->email; // Email from the form
//         $order->order_image = $imagePath; // Image from the form (if available)
//         $order->quantity = 1; // Default to 1, modify if needed
//         $order->status = 'ordered'; // Set the status to 'ordered'
//         $order->save();

//         // Decrease the product quantity
//         $product->decrement('quantity', 1);
// print_r($product);
// die;
//         return redirect()->route('pm.products')->with('success', 'Order created successfully!');
//     }










    // Function to reserve product
    // public function reserve($productId)
    // {
    //     $product = Product::findOrFail($productId);

    //     if ($product->quantity > 0) {
    //         // Decrease the quantity of the product
    //         $product->decrement('quantity', 1);

    //         // Create a reservation entry instead of an order
    //         Reservation::create([
    //             'product_id' => $product->id,
    //             'pm_id' => auth()->user()->id,
    //             'quantity' => 1, // You can modify the quantity as needed
    //             'status' => 'reserved',
    //         ]);

    //         return redirect()->route('pm.products')->with('success', 'Product reserved successfully!');
    //     }

    //     return redirect()->route('pm.products')->with('error', 'Sorry, this product is out of stock.');
    // }



    // public function submitOrder($reservationId)
    // {
    //     // Find the reservation
    //     $reservation = Reservation::findOrFail($reservationId);

    //     // Check if the reservation belongs to the authenticated user
    //     if ($reservation->pm_id === auth()->user()->id && $reservation->status === 'reserved') {
    //         // Create an order from the reservation
    //         Order::create([
    //             'product_id' => $reservation->product_id,
    //             'pm_id' => $reservation->pm_id,
    //             'status' => 'submitted',
    //         ]);

    //         // Update reservation status to submitted
    //         $reservation->update(['status' => 'submitted']);

    //         return redirect()->route('pm.ordered')->with('success', 'Order submitted successfully!');
    //     }

    //     return redirect()->route('pm.products')->with('error', 'Invalid order submission.');
    // }


    // public function createOrderFromReservation($reservationId)
    // {
    //     // Find the reservation
    //     $reservation = Reservation::findOrFail($reservationId);

    //     // Ensure the reservation is in "reserved" status
    //     if ($reservation->status === 'reserved') {

    //         // Create a new order based on the reservation
    //         Order::create([
    //             'product_id' => $reservation->product_id,
    //             'pm_id' => $reservation->pm_id,
    //             'quantity' => $reservation->quantity,
    //             'status' => 'ordered', // or your order status logic
    //         ]);

    //         // Update the reservation status to 'order_created'
    //         $reservation->update(['status' => 'order_created']);

    //         // Optionally, you can increment the product quantity back if needed
    //         $reservation->product->increment('quantity', $reservation->quantity);

    //         return redirect()->route('pm.products')->with('success', 'Order created successfully!');
    //     }

    //     return redirect()->route('pm.products')->with('error', 'Invalid reservation status!');
    // }




}
