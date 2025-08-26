<?php

namespace App\Http\Controllers;

use App\Models\User; // Import the User model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

use App\Models\Product;


class AdminController extends Controller
{




public function loginAsUser($id)
{
    $currentUser = auth()->user();

    // Check if current user is logged in and is admin
    if (!$currentUser || $currentUser->role !== 'admin') {
        abort(403, 'Access denied.');
    }

    // Get the user you want to login as
    $user = User::findOrFail($id);

    // Optional: Save admin ID in session if you want to switch back later
    session(['admin_id' => $currentUser->id]);

    // Login as the user
    Auth::login($user);

    return redirect()->route('pm.dashboard')->with('success', 'You are now logged in as ' . $user->name);
}



    public function show($id)
    {
        $user = User::with('orders.product')->findOrFail($id);
        return view('users.profile', compact('user'));
    }



    public function index()
    {
        // Orders Counts
        $allOrders = Order::count();
        $orderedOrders = Order::where('status', 'ordered')->count();
        $refundedOrders = Order::where('status', 'refunded')->count();
        $canceledOrders = Order::where('status', 'canceled')->count();
        $reviewedOrders = Order::where('status', 'reviewed')->count();

        // Users Counts
        $totalUsers = User::count();
        $pmmUsers = User::where('role', 'pmm')->count();
        $pmUsers = User::where('role', 'pm')->count();
        $userUsers = User::where('role', 'user')->count();
        $adminUsers = User::where('role', 'admin')->count();

        // Products Count
        $allProducts = Product::count();

        return view('admin.dashboard', compact(
            'allOrders', 'orderedOrders', 'refundedOrders', 'canceledOrders', 'reviewedOrders',
            'totalUsers', 'pmmUsers', 'pmUsers', 'userUsers', 'adminUsers', 'allProducts'
        ));
    }


    // Method to show all users in a table
    public function showUsers()
    {
        // Check if the user is authenticated and is an admin
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }

        // Fetch all users for admin
        $users = User::all();
        $managers = User::where('role', 'pmm')->get();

        return view('admin.users', compact('users' , 'managers'));
    }



  // Inside your Controller

public function editUser($id)
{
    $user = User::findOrFail($id);
    
    // Get all possible roles
    $roles = [
        'admin' => 'Admin',
        'user' => 'User',
        'pm' => 'PM',
        'pmm' => 'PMM',
    ];
    
    return view('admin.edit_user', compact('user', 'roles'));
}

    
    

    // Update user details (name, email, password, role)
   // In your Controller
public function updateUser(Request $request, $id)
{
    $user = User::findOrFail($id);

    // Validate incoming request
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'contact' => 'nullable|string|max:15',
        'description' => 'nullable|string|max:500',
        'password' => 'nullable|string|min:8|confirmed', // Password confirmation validation
       'role' => 'required|in:admin,user,pm,pmm', // Enum role validation
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->contact = $request->contact;
    $user->description = $request->description;

    // Handle profile picture upload
    if ($request->hasFile('profile_pic')) {
        // You can add code here to upload the file and store the path
        $user->profile_pic = $request->file('profile_pic')->store('profile_pics', 'public');
    }

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->role = $request->role;
    $user->save();

    return redirect()->route('admin.users')->with('success', 'User updated successfully!');
}


    // Delete a user
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully!');
    }

    public function updateManager(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Ensure the selected manager is valid and has 'pmm' role
        if ($request->manager_id) {
            $manager = User::where('id', $request->manager_id)->where('role', 'pmm')->first();
            if (!$manager) {
                return back()->with('error', 'Selected manager is not valid.');
            }
        }

        $user->manager_id = $request->manager_id;
        $user->save();

        return redirect()->route('admin.users')->with('success', 'Manager updated successfully.');
    }



}
