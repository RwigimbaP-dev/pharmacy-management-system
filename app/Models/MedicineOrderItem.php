<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineOrderItem extends Model
{
    protected $fillable = ['medicine_order_id', 'medicine_id', 'quantity', 'unit_price', 'subtotal'];

    public function order()
    {
        return $this->belongsTo(MedicineOrder::class, 'medicine_order_id');
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}
