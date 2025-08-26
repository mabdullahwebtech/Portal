<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;


class PMMController extends Controller
{




public function UsertoggleStatus($userId)
{
    // Find the user by the provided ID
    $user = User::findOrFail($userId);

    // Toggle the user's status (Active / Inactive)
    $user->status = !$user->status;
    $user->save();

    // Return the updated status in the response
    return response()->json([
        'status' => $user->status,
    ]);
}

    public function showOrdersForPMM(Request $request)
    {
        // Fetch the authenticated PMM user
        $pmm = Auth::user();

        // Fetch orders where the pmm_id matches the authenticated PMM user's ID
        $query = Order::where('pmm_id', $pmm->id); // Check if pmm_id matches the authenticated user's ID
                     // Check if the status is 'ordered'

        // Apply search filter for order_number if provided
        if ($request->has('search_order_number') && $request->search_order_number) {
            $query->where('order_number', 'like', '%' . $request->search_order_number . '%');
        }

        // Apply search filter for email if provided
        if ($request->has('search_email') && $request->search_email) {
            $query->where('email', 'like', '%' . $request->search_email . '%');
        }
        
        $query->orderBy('created_at', 'desc');

        // Get the filtered orders
        $orders = $query->get();


        return view('pmm.orders.index', compact('orders'));
    }


    public function showRefundedForPMM(Request $request)
    {
        // Fetch the authenticated PMM user
        $pmm = Auth::user();

        // Fetch orders where the pmm_id matches the authenticated PMM user's ID
        $query = Order::where('pmm_id', $pmm->id) // Check if pmm_id matches the authenticated user's ID
        ->where('status', 'refunded'); // Check if the status is 'ordered'

// Apply search filter for order_number if provided
if ($request->has('search_order_number') && $request->search_order_number) {
$query->where('order_number', 'like', '%' . $request->search_order_number . '%');
}

// Apply search filter for email if provided
if ($request->has('search_email') && $request->search_email) {
$query->where('email', 'like', '%' . $request->search_email . '%');
}

$query->orderBy('updated_at', 'desc');
// Get the filtered orders
$orders = $query->get();


        return view('pmm.orders.refunded', compact('orders'));
    }




//     public function showOnHoldForPMM(Request $request)
//     {
//         // Fetch the authenticated PMM user
//         $pmm = Auth::user();

//         // Fetch orders where the pmm_id matches the authenticated PMM user's ID
//         $query = Order::where('pmm_id', $pmm->id) // Check if pmm_id matches the authenticated user's ID
//         ->where('status', 'onhold'); // Check if the status is 'ordered'

// // Apply search filter for order_number if provided
// if ($request->has('search_order_number') && $request->search_order_number) {
// $query->where('order_number', 'like', '%' . $request->search_order_number . '%');
// }

// // Apply search filter for email if provided
// if ($request->has('search_email') && $request->search_email) {
// $query->where('email', 'like', '%' . $request->search_email . '%');
// }

// // Get the filtered orders
// $orders = $query->get();


//         return view('pmm.orders.onhold', compact('orders'));
//     }





    public function showReviewedForPMM(Request $request)
    {
        // Fetch the authenticated PMM user
        $pmm = Auth::user();

        // Fetch orders where the pmm_id matches the authenticated PMM user's ID
        $query = Order::where('pmm_id', $pmm->id) // Check if pmm_id matches the authenticated user's ID
        ->where('status', 'reviewed'); // Check if the status is 'ordered'

// Apply search filter for order_number if provided
if ($request->has('search_order_number') && $request->search_order_number) {
$query->where('order_number', 'like', '%' . $request->search_order_number . '%');
}

// Apply search filter for email if provided
if ($request->has('search_email') && $request->search_email) {
$query->where('email', 'like', '%' . $request->search_email . '%');
}

$query->orderBy('updated_at', 'desc');
// Get the filtered orders
$orders = $query->get();

        return view('pmm.orders.reviewed', compact('orders'));
    }

    public function showDeliveredForPMM(Request $request)
    {
        // Fetch the authenticated PMM user
        $pmm = Auth::user();

        // Fetch orders where the pmm_id matches the authenticated PMM user's ID
        $query = Order::where('pmm_id', $pmm->id) // Check if pmm_id matches the authenticated user's ID
                      ->where('status', 'delivered'); // Check if the status is 'ordered'

        // Apply search filter for order_number if provided
        if ($request->has('search_order_number') && $request->search_order_number) {
            $query->where('order_number', 'like', '%' . $request->search_order_number . '%');
        }

        // Apply search filter for email if provided
        if ($request->has('search_email') && $request->search_email) {
            $query->where('email', 'like', '%' . $request->search_email . '%');
        }

$query->orderBy('updated_at', 'desc');
        // Get the filtered orders
        $orders = $query->get();

        return view('pmm.orders.delivered', compact('orders'));
    }

    public function showCanceledForPMM(Request $request)
    {
        // Fetch the authenticated PMM user
        $pmm = Auth::user();

        $query = Order::where('pmm_id', $pmm->id) // Check if pmm_id matches the authenticated user's ID
                      ->where('status', 'canceled'); // Check if the status is 'ordered'

        // Apply search filter for order_number if provided
        if ($request->has('search_order_number') && $request->search_order_number) {
            $query->where('order_number', 'like', '%' . $request->search_order_number . '%');
        }

        // Apply search filter for email if provided
        if ($request->has('search_email') && $request->search_email) {
            $query->where('email', 'like', '%' . $request->search_email . '%');
        }
$query->orderBy('updated_at', 'desc');
        // Get the filtered orders
        $orders = $query->get();


        return view('pmm.orders.cancelled', compact('orders'));
    }

    public function showOnholdForPMM(Request $request)
    {
        // Fetch the authenticated PMM user
        $pmm = Auth::user();
        $query = Order::where('pmm_id', $pmm->id) // Check if pmm_id matches the authenticated user's ID
        ->where('status', 'onhold'); // Check if the status is 'ordered'

// Apply search filter for order_number if provided
if ($request->has('search_order_number') && $request->search_order_number) {
$query->where('order_number', 'like', '%' . $request->search_order_number . '%');
}

// Apply search filter for email if provided
if ($request->has('search_email') && $request->search_email) {
$query->where('email', 'like', '%' . $request->search_email . '%');
}

$query->orderBy('updated_at', 'desc');
// Get the filtered orders
$orders = $query->get();


        return view('pmm.orders.onhold', compact('orders'));
    }
    public function showOrderedForPMM(Request $request)
    {
        // Fetch the authenticated PMM user
        $pmm = Auth::user();

        // Start building the query
        $query = Order::where('pmm_id', $pmm->id) // Check if pmm_id matches the authenticated user's ID
                      ->where('status', 'ordered'); // Check if the status is 'ordered'

        // Apply search filter for order_number if provided
        if ($request->has('search_order_number') && $request->search_order_number) {
            $query->where('order_number', 'like', '%' . $request->search_order_number . '%');
        }

        // Apply search filter for email if provided
        if ($request->has('search_email') && $request->search_email) {
            $query->where('email', 'like', '%' . $request->search_email . '%');
        }
$query->orderBy('updated_at', 'desc');
        // Get the filtered orders
        $orders = $query->get();

        return view('pmm.orders.ordered', compact('orders'));
    }





// In PMMController.php
public function editOrderForPMM($orderId)
{
    // Fetch the order by its ID
    $order = Order::findOrFail($orderId);

    // Return the edit view with the order data
    return view('pmm.orders.edit', compact('order'));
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
        $refundImagePath = $request->file('refund_image')->store('refund_images', 'public');
    }

    // Update the order
    $order->update([
        'product_id' => $request->input('product_id'),
        'status' => $request->input('status', $order->status),
        'remarks' => $request->input('remarks', $order->remarks),
        'refund_image' => $refundImagePath ?: $order->refund_image, // Store the uploaded image, or keep null
    ]);

    return redirect()->route('pmm.orders.index')->with('success', 'Order updated successfully');
}



public function showPMMUsers()
{
    
       $authId = auth()->id();
   $users = User::where('manager_id', $authId)
                ->withCount('referrals') // Count how many referrals each user has
                ->orderBy('created_at', 'desc')
                ->get();
    return view('pmm.users.index', compact('users'));
}

public function deleteUser($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('pmm.users.index')->with('success', 'User deleted successfully.');
}

public function toggleUserStatus($id)
{
    $user = User::findOrFail($id);

    // Toggle status
    $user->status = !$user->status;

    // Assign role based on status
    $user->role = $user->status ? 'pm' : 'user';

    $user->save();

    return response()->json([
        'message' => 'User status updated successfully',
        'status' => $user->status, // Send updated status to frontend
        'role' => $user->role // Send updated role to frontend
    ]);
}





    public function assignPMs(Request $request)
    {
        $pmm = auth()->user(); // Logged-in PMM
        if ($pmm->role !== 'pmm') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $pmm->assignedPMs()->sync($request->pm_ids); // Assign PMs
        return response()->json(['message' => 'PMs assigned successfully']);
    }

    public function getPMs()
    {
        $pmm = auth()->user();
        return response()->json($pmm->assignedPMs);
    }

    public function createPM(Request $request)
    {
        // Ensure only PMM users can create PMs
        $pmm = Auth::user();
        if ($pmm->role !== 'pmm') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Validate request data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6',
        ]);

        // Create the PM user
        $pm = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pm',  // Assign role as PM
            'manager_id' => $pmm->id,  // Store PMM ID
        ]);

        return redirect()->back()->with('success', 'PM User Created Successfully!');
    }


    public function showRefunded()
    {

        $orders = Order::where('status', 'Refunded')->get();
        return view('pmm.orders.refunded', compact('orders'));
    }


    public function showOrdered()
    {
        $orders = Order::where('status', 'ordered')->get();
        return view('pmm.orders.ordered', compact('orders'));
    }
    // Show orders with status 'Reviewed'
    public function showReviewed()
    {
        $orders = Order::where('status', 'Reviewed')->get();
        return view('pmm.orders.reviewed', compact('orders'));
    }

    // Show orders with status 'Canceled'
    public function showCanceled()
    {
        $orders = Order::where('status', 'Canceled')->get();
        return view('pmm.orders.cancelled', compact('orders'));
    }

    // Show orders with status 'Delivered'
    public function showDelivered()
    {
        $orders = Order::where('status', 'Delivered')->get();
        return view('pmm.orders.delivered', compact('orders'));
    }

    // Show orders with status 'On Hold'
    public function showOnHold()
    {
        $orders = Order::where('status', 'On Hold')->get();
        return view('pmm.orders.onhold', compact('orders'));
    }




}
