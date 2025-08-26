<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Get orders for authenticated PM/PMM user
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $user = auth()->user();

        $orders = Order::where('pm_id', $user->id)
            ->orWhereHas('product.pm_manager', function ($query) use ($user) {
                $query->where('id', $user->id);
            })
          
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders,
            'message' => 'Orders retrieved successfully'
        ]);
    }
    
    
    
    
     public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'order_number' => 'required|string|unique:orders,order_number,' . $id,
            'email'        => 'required|email',
            'order_image'  => 'nullable|string', // Base64 encoded image
            'review_image' => 'nullable|string', // Base64 encoded image
            'refund_image' => 'nullable|string', // Base64 encoded image
            'status'       => 'required|in:Ordered,Reviewed,Delivered,Refunded',
        ]);

        try {
            DB::beginTransaction();

            // Handle order image (base64)
            if ($request->order_image) {
                $orderImagePath = $this->saveBase64Image($request->order_image, 'orders');
                $order->order_image = $orderImagePath;
            }

            // Handle review image (base64)
            if ($request->review_image) {
                $reviewImagePath = $this->saveBase64Image($request->review_image, 'reviews');
                $order->review_image = $reviewImagePath;
            }

            // Handle refund image (base64)
            if ($request->refund_image) {
                $refundImagePath = $this->saveBase64Image($request->refund_image, 'refunds');
                $order->refund_image = $refundImagePath;
            }

            $order->order_number = $validated['order_number'];
            $order->email = $validated['email'];
            $order->status = $validated['status'];
            $order->save();

            // Send notification
            $pm = User::findOrFail($order->pmm_id);
            DB::table('notifications')->insert([
                'user_id' => $pm->id,
                'order_id' => $order->id,
                'message' => "This Order (#{$order->order_number}) has been {$order->status}.",
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully',
                'order' => $order,
                'notification_sent' => true
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function saveBase64Image($base64String, $folder)
    {
        $image = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64String));
        $filename = uniqid() . '.png';
        $path = "$folder/$filename";
        
        Storage::disk('public')->put($path, $image);
        
        return $path;
    }
    
   

public function storeApi(Request $request)
{
    // Validate the request
    $validated = $request->validate([
        'product_id'   => 'required|exists:products,id',
        'order_number' => 'required|string',
        'email'        => 'required|email',
        'order_image'  => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    try {
        // Handle file upload
        $imagePath = null;
        if ($request->hasFile('order_image')) {
            $imagePath = $request->file('order_image')->store('orders', 'public');
        }

        // Find the product
        $product = Product::findOrFail($request->product_id);
        $user = $product->pmm->id;
        $userauth = auth()->user();

        // Check stock availability
        if ($product->quantity <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, this product is out of stock.'
            ], 400);
        }

        // Create order
        $order = Order::create([
            'pmm_id' => $product->pmm_id,
            'product_id' => $request->product_id,
            'order_number' => $request->order_number,
            'email' => $request->email,
            'order_image' => $imagePath,
            'pm_id' => auth()->id()
        ]);

        // Reduce product quantity
        $product->decrement('quantity', 1);

        // Store notification in database
        DB::table('notifications')->insert([
            'user_id' => $user,
            'order_id' => $order->id,
            'message' => "{$userauth->name} Placed New Order (#{$order->order_number}) on {$product->name}.",
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order created successfully!',
            'data' => $order
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to create order',
            'error' => $e->getMessage()
        ], 500);
    }
}
    
}