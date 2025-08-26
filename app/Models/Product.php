<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'description', 'quantity', 'image','admin_id' , 'keyword' , 'status',  'market',  'link', 'sold_by', 'pmm_id'];

 
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function pmm()
    {
        return $this->belongsTo(User::class, 'pmm_id');
    }

    public function pms()
    {
        return $this->belongsToMany(User::class, 'products_pm', 'product_id', 'pm_id');
    }



    public function pmManager()
    {
        return $this->belongsTo(User::class, 'pm_id'); // Assuming 'pm_id' is the column storing PM's ID
    }




    public function admin() {
        return $this->belongsTo(User::class, 'admin_id'); // Assuming the admin's ID is stored in 'admin_id'
    }



    // In Product.php model
public function pm_manager()
{
    return $this->belongsTo(User::class, 'pmm_id'); // Assumes 'pmm_id' is the foreign key
}

public function reservations()
{
    return $this->hasMany(Reservation::class);
}





}
