<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;



#[Guarded([''])]
class Product extends Model
{
    public static function getProduct() {
        $products = self::all();

        return $products;
    }
}
