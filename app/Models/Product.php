<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Jobs\SendLowStockNotification;
use App\Models\Category;
use App\Models\Brand;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'price', 'stock_quantity', 'image', 'images', 'details', 'category_id', 'brand_id',
    ];

    protected $casts = [
        'images' => 'array',
        'details' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function decreaseStock(int $amount)
    {
        $this->stock_quantity = max(0, $this->stock_quantity - $amount);
        $this->save();

        if ($this->stock_quantity <= 5) {
            SendLowStockNotification::dispatch($this);
        }
    }
}
