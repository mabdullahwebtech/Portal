<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Http\Controller\AuthControlle;

class ProductController extends Controller
{
    // Display products for users


public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return redirect()->back()->with('success', 'Product deleted successfully.');
}



public function noorder()
{
  

     
$products = Product::doesntHave('orders')

   
    ->where('pmm_id', 21)
    ->where('status', '!=', 'active') // exclude active products
    ->orderBy('updated_at', 'asc') // use updated_at instead of created_at
    ->get();
    
    $count = Product::doesntHave('orders')

    ->where('status', '!=', 'active') // exclude active products
    ->where('pmm_id', 21)
    ->orderBy('updated_at', 'desc') // use updated_at instead of created_at
   ->count();
print_r( $count);

return view('noorder', compact('products'));
    }


//     public function noorder(){
        
        
// $products = Product::doesntHave('orders')

   
//     ->where('pmm_id', 21)
//     ->where('status', '!=', 'active') // exclude active products
//     ->orderBy('updated_at', 'asc') // use updated_at instead of created_at
//     ->get();
    
//     $count = Product::doesntHave('orders')

//     ->where('status', '!=', 'active') // exclude active products
//     ->where('pmm_id', 21)
//     ->orderBy('updated_at', 'desc') // use updated_at instead of created_at
//   ->count();
// print_r( $count);

// return view('noorder', compact('products'));
//     }


    public function seeproducts(){

     $products = Product::where('status', 'active')
    ->where('pmm_id', 21)
    ->orderBy('updated_at', 'desc') // use updated_at instead of created_at
    ->get();


return view('seeproducts', compact('products'));
    }
    
    
    public function hammadproducts(){

     $products = Product::where('status', 'active')
    ->where('pmm_id', 21)
    ->orderBy('updated_at', 'desc') // use updated_at instead of created_at
    ->get();


return view('hammad', compact('products'));
    }
    public function stopproducts(){

       $products = Product::where('status', 'inactive')
        ->where('pmm_id', 21)
        ->orderBy('updated_at', 'desc')
        ->get();


return view('stopproducts', compact('products'));
    }




    public function seeproductsview($id)
    {
        // Fetch the product by ID
        $product = Product::findOrFail($id);

        // Return the view with the product data
        return view('seeproducts_view', compact('product'));
    }



    public function assignedProducts()
    {
        $user = auth()->user();  // Get the logged-in user

        // Check if the user is a PM
        if ($user->role !== 'pm') {
            return abort(403, 'Unauthorized');  // Restrict access
        }

        // Fetch only the products assigned to this PM user
        $products = $user->assignedProducts()->get();

        return view('products.assigned', compact('products'));
    }







        public function index()
        {
            $products = Product::all();
             // Fetch all products from the database
            return view('products.index', compact('products'));
        }




      public function pmmshow($id)
{
    // Get the authenticated user's ID
    $userId = Auth::id();

    // Find the product by ID and user_id (pmm_id), and ensure its status is 'active'
    $product = Product::where('id', $id)
                      ->where('pmm_id', $userId)
                     // Ensure the product is active
                      ->firstOrFail();

    // Return the view with the product data
    return view('pmm.products.view', compact('product'));
}



public function pmminactiveshow($id)
{
    // Get the authenticated user's ID
    $userId = Auth::id();

    // Find the product by ID and user_id (pmm_id), and ensure its status is 'active'
    $product = Product::where('id', $id)
                      ->where('pmm_id', $userId)
                      ->where('status', 'inactive') // Ensure the product is active
                      ->firstOrFail();
                      

    // Return the view with the product data
    return view('pmm.products.inactiveview', compact('product'));
}



        public function view($id)
        {
            // Fetch the product by ID
            $product = Product::findOrFail($id);

            // Return the view with the product data
            return view('products.view', compact('product'));
        }


        public function pmview($id)
        {
            // Fetch the product by ID
            $product = Product::findOrFail($id);

            // Return the view with the product data
            return view('pm.products.view', compact('product'));
        }



            // Show the admin product management page
            public function adminIndex()
            {
                return view('admin.products.create');
            }

            // Store a new product
            public function store(Request $request)
            {
                $user = auth()->user();

                // Ensure only PMM or Admin can add products
                if (!in_array($user->role, ['pmm', 'admin'])) {
                    return response()->json(['error' => 'Unauthorized'], 403);
                }





                $validated = $request->validate([
                    'keyword' => 'required|string|max:255',
                    'sold_by' => 'required|string|max:255',
                    'description' => 'required|string|max:1000',
                    'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                    'quantity' => 'required|integer|min:1',
                ]);

                // Handle Image Upload
                $imagePath = $request->file('image')->store('products', 'public');
// $admin = $request->admin_id;
                // Create the new product
                Product::create([
                    'name'=> $validated['keyword'],
                    'sold_by' => $validated['sold_by'],
                    'description' => $validated['description'],
                    'admin_id' => $user->id,
                    'pmm_id' => $user->id,
                    'image' => $imagePath,
                    'quantity' => $validated['quantity'],
                ]);

// print_r($admin);
// die;

                return redirect()->route('admin.dashboard')->with('success', 'Product added successfully!');
            }



            public function edit($id)
            {
                $product = Product::find($id);
                return view('pmm.products.edit', compact('product'));
            }

            // Update product details
            public function update(Request $request, $id)
            {
                $request->validate([
                    'name' => 'required|string|max:255',
                    'keyword' => 'required|string',
                    // 'link' => 'required|url',
                    'sold_by' => 'required|string',
                    'market' => 'required|string',
                    'description' => 'nullable|string',
                    'quantity' => 'required|integer|min:0',
                    'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
                ]);

                $product = Product::find($id);

                // Handle file upload for product image (if provided)
                if ($request->hasFile('image')) {
                    // Store new image
                    $imagePath = $request->file('image')->store('products', 'public');
                    $product->image = $imagePath; // Save the new image path
                }



                // Update product information
                $product->name = $request->name;
                $product->keyword = $request->keyword;
                $product->link = $request->link;
                $product->sold_by = $request->sold_by;
                $product->market = $request->market;
                $product->description = $request->description;
                $product->quantity = $request->quantity;

                $product->save();



                return redirect()->route('pmm.myProducts')->with('success', 'Product updated successfully.');
            }

            // Toggle the active status of a product
            public function toggleStatus($id)
            {
                $product = Product::find($id);
                $product->status = $product->status === 'active' ? 'inactive' : 'active';
                $product->save();

                return redirect()->route('pmm.myProducts')->with('success', 'Product status updated successfully.');
            }



        }

