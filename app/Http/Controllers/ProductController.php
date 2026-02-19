<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class ProductController extends BaseController
{
    public function index()
    {
        $products = [
            ['name' => 'iPhone 15', 'brand' => 'Apple', 'price' => 999],
            ['name' => 'S24 Ultra', 'brand' => 'Samsung', 'price' => 1199],
            ['name' => 'Pixel 8', 'brand' => 'Google', 'price' => 699],
        ];

        return view('products', ['products' => $products]);
    }
}