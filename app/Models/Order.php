<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;


    protected $fillable = ['pm_id', 'product_id', 'order_number', 'email', 'order_image' , 'status' , 'pmm_id', 'review_image' , ' refund_image' , ' sold_by' ];

    protected $attributes = [
        'status' => 'ordered', // Default to 'ordered'
    ];

    public function pm()
    {
        return $this->belongsTo(User::class, 'pm_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }



    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function pmm()
    {
        return $this->product->pm_manager(); // Assuming Product has a PMM relation
    }

}
