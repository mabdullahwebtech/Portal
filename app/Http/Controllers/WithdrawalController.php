<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Order;
use App\Models\Withdrawal;
use App\Models\Commission;

class WithdrawalController extends Controller
{
    public function index()
    {
        
         $user = Auth::user();

 

        // Check if the user has commission
        // if ($user->commission <= 0) {
        //     return redirect()->back()->with('error', 'You have no pending commission to withdraw.');
        // }

        
        
       $authUser = Auth::user();

    // Step 1: Get all users referred by auth user
    $referredUsers = User::where('referral_id', $authUser->id)->get();

    foreach ($referredUsers as $refUser) {
        // Step 2: Check if commission already exists
        $commission = Commission::firstOrCreate(
            ['referrer_id' => $authUser->id, 'referred_user_id' => $refUser->id],
            ['amount' => 5, 'status' => 'pending']
        );

        // Step 3: If referred user has placed at least one order, mark as withdrawable
        if ($refUser->orders()->exists() && $commission->status === 'pending') {
            $commission->status = 'withdrawable';
            $commission->save();
        }
    }




      

$paidCommission = Commission::where('referrer_id', $user->id)
        ->where('status', 'withdrawable')
         ->where('paid', 'paid')
        ->sum('amount');

$Commission = Commission::where('referrer_id', $user->id)
    ->where('status', 'withdrawable') // status shows it's eligible to withdraw
    ->where('paid', 'pending')        // not yet paid
    ->sum('amount');

               

$pendingCommission = Commission::where('referrer_id', $user->id)
    ->where('status', 'pending') // status shows it's eligible to withdraw
    ->where('paid', 'pending')        // not yet paid
    ->sum('amount');

      $totalCommission = Commission::where('referrer_id', $user->id)
      
        ->sum('amount');;
// /



 
        return view('withdraw.index', compact('authUser', 'totalCommission', 'Commission' ,'paidCommission' , 'pendingCommission'));
    }




    public function withdrawedit($id)
    {
        $order = Commission::findOrFail($id);
        return view('admin.withdraw_edit', compact('order'));
    }




    public function withdrawupdate(Request $request, $id)
    {
        $order = Commission::findOrFail($id);



        $order->status = $request->status;

        $order->save();


        return redirect('/admin/withdrawal')->with('success', 'Withdrawal Paid.');
    }




    public function store(Request $request)
    {
        $request->validate([
           
        ]);

        $user = Auth::user();
        
        $Commission = Commission::where('referrer_id', $user->id)
    ->where('status', 'withdrawable') // status shows it's eligible to withdraw
    ->where('paid', 'pending')        // not yet paid
    ->sum('amount');
    
    
        if ($Commission <= 20) {
            return redirect()->back()->with('error', 'Your Balance is less than 20$. Please Make 20$ and then withdrawa');
        }

        // Store withdrawal request
        Withdrawal::create([
            'user_id' => $user->id,
            // 'bank_name' => $request->bank_name,
            'account_title' => $request->account_title,
            // 'iban' => $request->iban,
            'amount' => $Commission,
            'status' => 'Pending'
        ]);

        // Deduct the commission balance
        // $user->commission = 0;
        // $user->save();

        $orders = Commission::where('referrer_id', $user->id)
        ->where('status', 'withdrawable')
        ->where('paid', 'pending')
        ->get();

    if ($orders->isEmpty()) {
        return redirect()->back()->with('error', 'No orders found with pending payments.');
    }

    // Loop through orders and update each one
    foreach ($orders as $order) {
        $order->paid = 'paid';
        $order->save();
    }

       

        return redirect()->route('withdraw.index')->with('success', 'Your withdrawal request has been submitted. You will receive your amount within 10 minutes.');
    }
}


