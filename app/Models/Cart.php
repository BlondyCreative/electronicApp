<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;


class Cart extends Model
{
    protected $fillable = ['user_id'];

   public function items() {
        return $this->hasMany(CartItem::class);
    }

    // Cálculo del Subtotal
    public function getTotalAttribute()
    {
        // Cargamos los productos para obtener el precio
        return $this->items()->get()->sum(function($item) {
            return ($item->product->price ?? 0) * $item->qty;
        });
    }

    // Cálculo del Impuesto
    public function getTaxAttribute() {
        return $this->total * 0.15;
    }

    // Cálculo del Total Final
    public function getGrandTotalAttribute() {
        return $this->total + $this->tax;
    }
}

