<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer quelques clients
        $client1 = User::create([
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@example.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'email_verified_at' => now(),
        ]);

        $client2 = User::create([
            'name' => 'Marie Martin',
            'email' => 'marie.martin@example.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'email_verified_at' => now(),
        ]);

        // Créer quelques produits
        $products = [
            [
                'name' => 'Panier artisanal en osier',
                'description' => 'Magnifique panier tissé à la main par nos artisans locaux. Parfait pour vos courses ou comme décoration.',
                'price' => 29.99,
                'stock_quantity' => 15,
            ],
            [
                'name' => 'Poterie traditionnelle',
                'description' => 'Poterie fabriquée selon les techniques ancestrales. Chaque pièce est unique.',
                'price' => 45.00,
                'stock_quantity' => 8,
            ],
            [
                'name' => 'Textile brodé',
                'description' => 'Tissu brodé à la main avec des motifs traditionnels. Idéal pour la décoration.',
                'price' => 35.50,
                'stock_quantity' => 20,
            ],
            [
                'name' => 'Bijoux en perles',
                'description' => 'Collier fait de perles naturelles assemblées à la main.',
                'price' => 18.99,
                'stock_quantity' => 30,
            ],
            [
                'name' => 'Sculpture en bois',
                'description' => 'Sculpture artisanale en bois d\'ébène. Pièce unique.',
                'price' => 89.00,
                'stock_quantity' => 5,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }

        // Créer quelques commandes
        $allProducts = Product::all();

        // Commande 1
        $order1 = Order::create([
            'user_id' => $client1->id,
            'total_amount' => 75.49,
            'status' => 'delivered',
            'shipping_address' => '123 Rue de la Paix, 75001 Paris, France',
        ]);
        $order1->products()->attach($allProducts[0]->id, ['quantity' => 1, 'price' => 29.99]);
        $order1->products()->attach($allProducts[1]->id, ['quantity' => 1, 'price' => 45.50]);

        // Commande 2
        $order2 = Order::create([
            'user_id' => $client2->id,
            'total_amount' => 54.49,
            'status' => 'processing',
            'shipping_address' => '456 Avenue des Champs, 69001 Lyon, France',
        ]);
        $order2->products()->attach($allProducts[2]->id, ['quantity' => 1, 'price' => 35.50]);
        $order2->products()->attach($allProducts[3]->id, ['quantity' => 1, 'price' => 18.99]);

        // Commande 3
        $order3 = Order::create([
            'user_id' => $client1->id,
            'total_amount' => 89.00,
            'status' => 'pending',
            'shipping_address' => '123 Rue de la Paix, 75001 Paris, France',
        ]);
        $order3->products()->attach($allProducts[4]->id, ['quantity' => 1, 'price' => 89.00]);
    }
}
