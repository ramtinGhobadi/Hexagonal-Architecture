<?php 

// app/Adapters/Secondary/Eloquent/ProductModel.php
namespace App\Adapters\Secondary\Eloquent;

use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $fillable = ['name', 'price', 'stock'];
    public $timestamps = true;
}