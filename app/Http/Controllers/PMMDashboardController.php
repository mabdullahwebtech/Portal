<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;


class PMMDashboardController extends Controller
{
    // Show the PMM dashboard
    // public function index()
    // {


    //     // Only show PMM dashboard if the user is a PMM
    //     if ($user->role !== 'pmm') {
    //         return redirect()->route('home');
    //     }

    //     $products = Product::where('pmm_id', $user->id)->get(); // Get all products added by PMM
    //     $pms = User::where('role', 'pm')->get(); // Get all PM users

    //     return view('pmm.dashboard', compact('products', 'pms'));
    // }

    public function index()
    {


        $user = auth()->user();

        // Fetch counts
        $totalPMs = User::where('role', 'pm')->where('manager_id' , $user->id)->count();
       $totalProducts = Product::where('pmm_id', $user->id)->where('status', 'active')->count();
        $totalOrders = Order::where('pmm_id', $user->id)->count();

        // Order statuses
        $orderedOrders = Order::where('pmm_id', $user->id)->where('status', 'Ordered')->count();
        $reviewedOrders = Order::where('pmm_id', $user->id)->where('status', 'Reviewed')->count();
        $refundedOrders = Order::where('pmm_id', $user->id)->where('status', 'Refunded')->count();
        $deliveredOrders = Order::where('pmm_id', $user->id)->where('status', 'Delivered')->count();

        return view('pmm.dashboard', compact(
            'totalPMs', 'totalProducts', 'totalOrders',
            'orderedOrders', 'reviewedOrders', 'refundedOrders', 'deliveredOrders'
        ));


        // $user = auth()->user();
        // // Fetch products where the pmm_id is equal to the logged-in user's id
        // $products = Product::where('pmm_id', $user->id)->get();

    //    return view('pmm.dashboard');
    }

    public function myProducts(Request $request)
    {
        $user = auth()->user();  // Get the currently authenticated user

        // Start building the query for the products
      $query = Product::where('pmm_id', $user->id)  // Filter by the logged-in user's pmm_id
                ->where('status', '!=', 'inactive')  // Filter by status 'active'
                 ->orderBy('updated_at', 'desc'); // use updated_at instead of created_at

        // Apply search filter if the 'search' parameter is present
       if ($request->has('search')) {
    $searchTerm = $request->input('search');
    $query->where(function ($q) use ($searchTerm) {
        $q->where('keyword', 'like', '%' . $searchTerm . '%')
          ->orWhere('description', 'like', '%' . $searchTerm . '%')
            ->orWhere('quantity', 'like', '%' . $searchTerm . '%');
    });
}


        // Paginate results with 15 products per page
        $products = $query->paginate(1115);

        return view('pmm.my_products', compact('products')); // Pass paginated products to the view
    }
    
      public function myinactiveProducts(Request $request)
    {
        $user = auth()->user();  // Get the currently authenticated user

        // Start building the query for the products
      $query = Product::where('pmm_id', $user->id)  // Filter by the logged-in user's pmm_id
                ->where('status', 'inactive')  // Filter by status 'active'
                 ->orderBy('updated_at', 'desc'); // use updated_at instead of created_at
        // Apply search filter if the 'search' parameter is present
        if ($request->has('search')) {
            $query->where('keyword', 'like', '%' . $request->input('search') . '%');
        }

        // Paginate results with 15 products per page
        $products = $query->paginate(11115);

        return view('pmm.my_inactiveproducts', compact('products')); // Pass paginated products to the view
    }
    

    public function showNotifications()
    {
        $notifications = DB::table('notifications')
            ->where('user_id', auth()->id())
            ->where('is_read', false)
            ->get();

        return view('pmm.notifications', compact('notifications'));
    }

    public function getUnreadNotificationsCount()
    {
        $unreadCount = DB::table('notifications')
            ->where('user_id', auth()->id()) // Fetch notifications for logged-in user
            ->where('is_read', false) // Only unread notifications
            ->count();

        return response()->json(['count' => $unreadCount]);
    }


    public function markAsRead($id)
    {
        DB::table('notifications')->where('id', $id)->delete();
        return redirect()->route('notifications.show')->with('success', 'Notification marked as read.');
    }




    // Store a new product
  public function storeProduct(Request $request)
{
    // Validate the incoming request
    $request->validate([
        'keyword' => 'required|string|max:255',
        'sold_by' => 'required|string|max:255',
        'description' => 'required|string|max:1000',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    // Handle the image upload
    $imagePath = $request->file('image')->store('product_images', 'public');

    // Create the product
    $user = auth()->user();
    $product = new Product();
    $product->name = $request->keyword;
    $product->keyword = $request->keyword;
    $product->sold_by = $request->sold_by;
    $product->link = $request->link;
    $product->market = 'USA';
    $product->description = $request->description;
    $product->image = $imagePath;
    $product->quantity = '15';
    $product->status = 'active';
    $product->pmm_id = $user->id;
    $product->save();

    // Send email to PM users
    $this->sendEmailToPMs($product);

    return redirect()->route('pmm.dashboard')->with('success', 'Product added successfully!');
}




protected function sendEmailToPMs(Product $product)
{
    $pmUsers = Reservation::whereNotNull('email')->get();
    $successCount = 0;
    $errorCount = 0;

    $productName = $product->keyword;
    $productImage = asset('storage/' . $product->image);
    $productLink = $product->link;
    $websiteUrl = 'https://getgiveawayproducts.com/seeproducts';

    foreach ($pmUsers as $user) {
        $to = $user->email;

        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            Log::error("Invalid email address for user ID {$user->id}: " . $to);
            $errorCount++;
            continue;
        }

        try {
           Mail::send([], [], function ($message) use ($to, $productName, $productImage, $productLink, $websiteUrl) {
    $message->to($to)
            ->subject("GET Free Product: " . $productName)
            ->from('giveaway@getgiveawayproducts.com', 'Giveaway Products')
            ->html(
                view('emails.new_product', [
                    'productName' => $productName,
                    'productImage' => $productImage,
                    'productLink' => $productLink,
                    'websiteUrl' => $websiteUrl
                ])->render()
            );
});


            $successCount++;
        } catch (\Exception $e) {
            Log::error("Failed to send email to {$to}. Error: " . $e->getMessage());
            $errorCount++;
        }
    }

    Log::info("Product emails sent: {$successCount} success, {$errorCount} failed.");

    return [
        'success' => $successCount,
        'errors' => $errorCount,
        'total' => count($pmUsers)
    ];
}



    public function assignPM(Request $request, $productId)
    {
        $pmm = auth()->user();

        // Ensure only PMM can assign products
        if ($pmm->role !== 'pmm') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Find the product
        $product = Product::with('pms')->findOrFail($productId);

        // Ensure the logged-in PMM created the product
        if ($product->pmm_id !== $pmm->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Ensure that pm_ids are provided and they are an array
        $pmIds = $request->pm_ids;

        if (!$pmIds || !is_array($pmIds)) {
            return response()->json(['error' => 'PM IDs are required and must be an array'], 400);
        }

        // Assign PMs to the product (sync will add and remove based on the array provided)
        $product->pms()->sync($pmIds);  // Store PMs in the pivot table

        return redirect()->route('pmm.dashboard')->with('success', 'PMs assigned successfully!');
    }





    // View the products assigned to the PMM
    public function assignedProducts()
    {
        $pmm = auth()->user();

        $products = Product::where('pmm_id', $pmm->id)->get();

        return view('pmm.assigned-products', compact('products'));
    }

    // Manually add a PM
    public function addPM(Request $request)
    {
        $pmm = auth()->user();

        if ($pmm->role !== 'pmm') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Validate input
        $validated = $request->validate([
            'username' => 'required|exists:users,username',
            'password' => 'required',
        ]);

        // Get the PM user based on username
        $pm = User::where('username', $validated['username'])->first();

        if (!$pm) {
            return response()->json(['error' => 'PM not found'], 404);
        }

        // If PM exists, we can manually assign PM to the product
        // For example, let's assume PM gets assigned all the products of this PMM
        $products = Product::where('pmm_id', $pmm->id)->get();
        foreach ($products as $product) {
            $product->pms()->attach($pm->id);
        }

        return response()->json(['message' => 'PM added successfully']);
    }
}

