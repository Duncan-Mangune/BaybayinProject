<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PromoController extends Controller
{
    // Get promotional items
    public function index()
    {
        $items = [
            ['title' => 'Baybayin T-Shirt', 'description' => 'Wear your heritage with style.', 'image' => '/images/tshirt.jpg', 'link' => 'https://example.com/tshirt'],
            ['title' => 'Baybayin Mug', 'description' => 'Sip with tradition.', 'image' => '/images/mug.jpg', 'link' => 'https://example.com/mug'],
        ];

        return response()->json($items);
    }
}
