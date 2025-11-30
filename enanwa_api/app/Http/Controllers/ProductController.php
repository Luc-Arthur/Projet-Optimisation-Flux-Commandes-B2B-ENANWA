<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Démo: renvoyer une liste statique. Plus tard on lira depuis la DB.
        $products = [
            [
                'id' => 1,
                'name' => 'Artisan Roast - Colombian Blend',
                'image_url' => 'https://images.unsplash.com/photo-1512568400610-62da28bc8a13?q=80&w=1200',
                'images' => [
                    'https://images.unsplash.com/photo-1512568400610-62da28bc8a13?q=80&w=1200',
                    'https://images.unsplash.com/photo-1509043759401-136742328bb3?q=80&w=1200',
                ],
                'price_per_kg' => 25000,
                'stock_status' => 'in_stock',
                'description' => "L'eau ionisée est une eau qui a été soumise à un processus...",
                'rating' => 4.6,
                'reviews_count' => 32,
                'category' => 'Café',
            ],
            [
                'id' => 2,
                'name' => 'Organic Espresso Roast',
                'image_url' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?q=80&w=1200',
                'images' => [
                    'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?q=80&w=1200',
                ],
                'price_per_kg' => 28000,
                'stock_status' => 'low_stock',
                'description' => 'Un espresso bio intense, torréfaction sombre.',
                'rating' => 4.2,
                'reviews_count' => 18,
                'category' => 'Café',
            ],
            [
                'id' => 3,
                'name' => 'Decaf House Blend',
                'image_url' => 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?q=80&w=1200',
                'images' => [
                    'https://images.unsplash.com/photo-1447933601403-0c6688de566e?q=80&w=1200',
                ],
                'price_per_kg' => 22000,
                'stock_status' => 'in_stock',
                'description' => 'Décaféiné maison, saveur douce et équilibrée.',
                'rating' => 4.4,
                'reviews_count' => 9,
                'category' => 'Café',
            ],
            [
                'id' => 4,
                'name' => 'Single-Origin Ethiopian Yirgacheffe',
                'image_url' => 'https://images.unsplash.com/photo-1470167290877-7d5d3446de4c?q=80&w=1200',
                'images' => [
                    'https://images.unsplash.com/photo-1470167290877-7d5d3446de4c?q=80&w=1200',
                ],
                'price_per_kg' => 32000,
                'stock_status' => 'out_of_stock',
                'description' => "Yirgacheffe d'Éthiopie, notes florales distinctes.",
                'rating' => 4.8,
                'reviews_count' => 41,
                'category' => 'Café',
            ],
        ];

        return response()->json($products);
    }
}
