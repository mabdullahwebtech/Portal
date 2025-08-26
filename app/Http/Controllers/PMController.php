<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class PMController extends Controller
{









 public function profile()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:15',
           
            'password' => 'nullable|min:6|confirmed',
            'profile_pic' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profile_pic')) {
            if ($user->profile_pic) {
                Storage::delete('public/' . $user->profile_pic);
            }
            $path = $request->file('profile_pic')->store('profile_pictures', 'public');
            $user->profile_pic = $path;
        }

        // Update user fields
        $user->name = $request->name;
        $user->email = $request->email;
        $user->contact = $request->phone;
      
  if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }
        // if ($request->password) {
        //     $user->password = Hash::make($request->password);
        // }

        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }



    public function PMshowNotifications()
    {
        $notifications = DB::table('notifications')
            ->where('user_id', auth()->id())
            ->where('is_read', false)
            ->get();

        return view('pm.notifications', compact('notifications'));
    }

    // public function getUnreadNotificationsCount()
    // {
    //     $unreadCount = DB::table('notifications')
    //         ->where('user_id', auth()->id()) // Fetch notifications for logged-in user
    //         ->where('is_read', false) // Only unread notifications
    //         ->count();

    //     return response()->json(['count' => $unreadCount]);
    // }


    public function PMmarkAsRead($id)
    {
        DB::table('notifications')->where('id', $id)->delete();
        return redirect()->route('notifications.pmshow')->with('success', 'Notification marked as read.');
    }



    public function POmarkAsRead($id)
    {
        DB::table('notifications')->where('id', $id)->delete();
        return redirect()->route('pm.dashboard')->with('success', 'Notification marked as read.');
    }





    public function index()
    {
        $pm = Auth::user(); // Get the authenticated PM

      $products = Product::where('pmm_id', $pm->manager_id) // Check if pmm_id matches the authenticated user's ID
                   ->where('status', 'active')  // Check if the status is 'active'
                   ->orderBy('updated_at', 'desc') // use updated_at instead of created_at
                   ->get();



        return view('pm.products', compact('products'));
    }


    public function inactiveindex()
    {
        $pm = Auth::user(); // Get the authenticated PM

        $products = Product::where('pmm_id', $pm->manager_id) // Check if pmm_id matches the authenticated user's ID
                   ->where('status', 'inactive')  // Check if the status is 'active'
                     ->orderBy('updated_at', 'desc') // use updated_at instead of created_at
                   ->get();


        return view('pm.inactiveproducts', compact('products'));
    }




    public function reserveProduct($productId)
    {
        $pm = auth()->user(); // Get the logged-in PM

        // Set reservation expiration time (1 hour from now)
        $expiryTime = Carbon::now()->addHour();

        // Create reservation
        $reservation = Reservation::create([
            'pm_id' => $pm->id,
            'product_id' => $productId,
            'reserved_until' => $expiryTime,
        ]);

        return redirect()->back()->with('success', 'Product reserved for 1 hour!');
    }



    public function createOrder(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'order_number' => 'required|unique:orders,order_number',
            'email' => 'required|email',
            'order_image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        $pm = auth()->user();

        $orderData = [
            'pm_id' => $pm->id,
            'product_id' => $request->product_id,
            'order_number' => $request->order_number,
            'email' => $request->email,
        ];

        if ($request->hasFile('order_image')) {
            $imagePath = $request->file('order_image')->store('order_images', 'public');
            $orderData['order_image'] = $imagePath;
        }

        $order = Order::create($orderData);
// print_r($order);
// die;
        return redirect()->route('pm.orders')->with('success', 'Order created successfully!');

    }

    public function viewOrders()
    {
        $user = auth()->user();

        // Fetch orders where the logged-in user is either PMM or PM
        $orders = Order::where('pm_id', $user->id)
                    ->orWhereHas('pm', function ($query) use ($user) {
                        $query->where('manager_id', $user->id);
                    })
                    ->get();

        return view('orders.index', compact('orders'));
    }





    public function viewAssignedProducts()
    {
        $pm = auth()->user();
        $assignedProducts = $pm->assignedProducts;  // Get products assigned to this PM
        return view('pm.assigned-products', compact('assignedProducts'));
    }

    public function assignedProducts()
    {
        $user = auth()->user();  // Get the authenticated user

        // Fetch only the products assigned to this user
        $products = $user->assignedProducts()->get();

        return view('products.assigned', compact('products'));
    }

   public function dashboard()
{
    $user = auth()->user();

    // Generate referral link if not already generated
    if (!$user->referral_link) {
        $referralCode = base64_encode($user->id);
        $user->referral_link = url('/register/' . $referralCode);
        $user->save();
    }
    
    

    
    $Referral =  User::where('referral_id', $user->id)->count();

$commission = $Referral * 5;

    // Get total orders where pmm_id matches the user's manager_id
    $totalOrders = Order::where('pm_id', $user->id)->count();

    $reviewedOrders = Order::where('pm_id', $user->id)
                            ->where('status', 'reviewed')
                            ->count();

    $orderedOrders = Order::where('pm_id', $user->id)
                          ->where('status', 'ordered')
                          ->count();

    $refundedOrders = Order::where('pm_id', $user->id)
                           ->where('status', 'refunded')
                           ->count();

    $deliverdOrders = Order::where('pm_id', $user->id)
                           ->where('status', 'delivered ')
                           ->count();

    $onholdOrders = Order::where('pm_id', $user->id)
                         ->where('status', 'onhold ')
                         ->count();

    $canceledOrders = Order::where('pm_id', $user->id)
                           ->where('status', 'canceled ')
                           ->count();

    $availableProducts = Product::where('pmm_id', $user->manager_id)
                                ->where('quantity', '>', 0)
                                ->count();

    $notifications = DB::table('notifications')
                        ->where('user_id', auth()->id())
                        ->where('is_read', false)
                        ->get();

    // Pass data to the view
    return view('pm.dashboard', compact(
        'totalOrders',
        'reviewedOrders',
        'availableProducts',
        'refundedOrders',
        'orderedOrders',
        'deliverdOrders',
        'notifications',
        'canceledOrders',
        'onholdOrders',
        'Referral',
        'commission',
        'user' // contains referral_link
    ));
}




}
