<?php

namespace App\Models;
namespace App\Models;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable; // Add this if it's not there
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens;
    use Notifiable;
    use HasFactory;
    protected $fillable = ['name', 'email', 'password', 'role', 'manager_id', 'referral_id'];

  public function orders()
{
    return $this->hasMany(Order::class, 'pm_id', 'id'); // 'pm_id' in orders table, 'id' in users table
}

public function referrals()
{
    return $this->hasMany(User::class, 'referral_id', 'id');
}



    public function isAdmin()
    {
        return $this->role === 'admin';
    }








  

    public function subordinates()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    public function messagesSent()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function messagesReceived()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }



    public function assignedPMs()
    {
        return $this->belongsToMany(User::class, 'pmm_pm', 'pmm_id', 'pm_id');
    }

    // A PM can be assigned to multiple PMMs
    public function assignedByPMMs()
    {
        return $this->belongsToMany(User::class, 'pmm_pm', 'pm_id', 'pmm_id');
    }

public function manager()
{
    return $this->belongsTo(User::class, 'manager_id');
}


    // A PMM's products
    public function products()
    {
        return $this->belongsToMany(Product::class, 'products_pm', 'pm_id', 'product_id');
    }


    public function assignedProducts()
    {
        return $this->belongsToMany(Product::class, 'product_pm', 'pm_id', 'product_id');
    }

    // public function products()
    // {
    //     return $this->hasMany(Product::class);
    // }


}
