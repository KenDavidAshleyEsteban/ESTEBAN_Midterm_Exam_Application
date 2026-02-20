<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            ['name' => 'Red Rising', 'category' => 'Science Fiction', 'price' => 10.99],
            ['name' => 'Golden Son', 'category' => 'Science Fiction', 'price' => 19.99],
            ['name' => 'Morning Star', 'category' => 'Science Fiction', 'price' => 5.99],
        ];

        return view('products.index');
    }
}
