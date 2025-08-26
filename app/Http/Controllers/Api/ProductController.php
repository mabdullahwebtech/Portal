<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    
    
      public function indexApi()
{
    try {
        $pm = Auth::user(); // Get the authenticated PM

        $products = Product::where('pmm_id', $pm->manager_id)
            ->where('status', 'active')
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully',
            'data' => $products
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve products',
            'error' => $e->getMessage()
        ], 500);
    }
}
    
    
    
    public function getProductsByPmm()
    {
        $products = Product::where('status', 'active')
            ->where('pmm_id', 21)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products,
            'message' => 'Products retrieved successfully'
        ]);
    }
    
  
    
}