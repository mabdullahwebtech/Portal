<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;  // Add this import
class Reservation extends Model
{


    use HasFactory;

    protected $fillable = [
        'product_id',
        'pm_id',
         'email',
        'quantity',
        'status',
    ];


    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function pm()
    {
        return $this->belongsTo(User::class, 'pm_id');
    }



}
