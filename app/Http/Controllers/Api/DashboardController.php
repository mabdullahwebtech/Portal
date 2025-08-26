<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics for authenticated user
     *
     * @return JsonResponse
     */
    public function dashboard(): JsonResponse
    {
        $user = auth()->user();

        // Order Status Counts
        $orderStats = [
            'total' => Order::where('pm_id', $user->id)->count(),
            'reviewed' => Order::where('pm_id', $user->id)
                              ->where('status', 'reviewed')
                              ->count(),
            'ordered' => Order::where('pm_id', $user->id)
                            ->where('status', 'ordered')
                            ->count(),
            'refunded' => Order::where('pm_id', $user->id)
                             ->where('status', 'refunded')
                             ->count(),
            'delivered' => Order::where('pm_id', $user->id)
                               ->where('status', 'delivered')
                               ->count(),
            'onhold' => Order::where('pm_id', $user->id)
                           ->where('status', 'onhold')
                           ->count(),
            'canceled' => Order::where('pm_id', $user->id)
                             ->where('status', 'canceled')
                             ->count(),
        ];

        // Product Statistics
        $productStats = [
            'available' => Product::where('pmm_id', $user->manager_id)
                                ->where('quantity', '>', 0)
                                ->count()
        ];

        // Notifications
        // $notifications = DB::table('notifications')
        //                  ->where('user_id', $user->id)
        //                  ->where('is_read', false)
        //                  ->select(['id', 'title', 'message', 'created_at'])
        //                  ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'orders' => $orderStats,
                'products' => $productStats,
              
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ]
            ],
            'message' => 'Dashboard data retrieved successfully'
        ]);
    }
}