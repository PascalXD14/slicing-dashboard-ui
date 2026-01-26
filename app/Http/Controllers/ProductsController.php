<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index()
    {
        // Data produk statis (bisa diganti dengan query database)
        $products = [
            [
                'id' => 1,
                'name' => 'Apple Watch Series 4',
                'price' => '$120.00',
                'original_price' => null,
                'rating' => 4,
                'review_count' => 131,
                'image' => 'apple-watch-4.jpg',
                'badge' => 'New',
                'badge_color' => 'bg-green-500',
                'is_favorite' => false,
                'description' => 'The Apple Watch Series 4 features a larger display, faster processor, and advanced health monitoring capabilities.'
            ],
            [
                'id' => 2,
                'name' => 'Apple Watch Series 4',
                'price' => '$120.00',
                'original_price' => null,
                'rating' => 4,
                'review_count' => 131,
                'image' => 'apple-watch-4-2.jpg',
                'badge' => null,
                'badge_color' => null,
                'is_favorite' => true,
                'description' => 'Smart watch with fitness tracking, heart rate monitoring, and seamless iPhone integration.'
            ],
            [
                'id' => 3,
                'name' => 'Apple Watch Series 4',
                'price' => '$120.00',
                'original_price' => '$149.99',
                'rating' => 4,
                'review_count' => 131,
                'image' => 'apple-watch-4-3.jpg',
                'badge' => 'Sale',
                'badge_color' => 'bg-red-500',
                'is_favorite' => false,
                'description' => 'Limited edition Apple Watch with special band and exclusive watch faces.'
            ],
            // Tambahkan produk lainnya
            [
                'id' => 4,
                'name' => 'iPhone 13 Pro',
                'price' => '$999.00',
                'original_price' => null,
                'rating' => 5,
                'review_count' => 245,
                'image' => 'product-4.jpg',
                'badge' => 'New',
                'badge_color' => 'bg-green-500',
                'is_favorite' => false,
                'description' => 'Latest iPhone with Pro camera system and 120Hz display.'
            ],
            [
                'id' => 5,
                'name' => 'MacBook Air M2',
                'price' => '$1199.00',
                'original_price' => null,
                'rating' => 5,
                'review_count' => 189,
                'image' => 'product-5.jpg',
                'badge' => null,
                'badge_color' => null,
                'is_favorite' => true,
                'description' => 'Ultra-thin laptop with Apple M2 chip and all-day battery life.'
            ],
            [
                'id' => 6,
                'name' => 'AirPods Pro',
                'price' => '$249.00',
                'original_price' => '$299.00',
                'rating' => 4,
                'review_count' => 312,
                'image' => 'product-6.jpg',
                'badge' => 'Sale',
                'badge_color' => 'bg-red-500',
                'is_favorite' => false,
                'description' => 'Noise cancelling wireless earbuds with spatial audio.'
            ],
        ];

        // Data untuk sidebar menu
        $menuItems = [
            ['name' => 'Dashboard', 'icon' => 'fas fa-chart-line', 'route' => 'dashboard', 'active' => false],
            ['name' => 'Products', 'icon' => 'fas fa-box', 'route' => 'products.index', 'active' => true],
            ['name' => 'Favorites', 'icon' => 'fas fa-heart', 'route' => null, 'active' => false],
            ['name' => 'Inbox', 'icon' => 'fas fa-inbox', 'route' => null, 'active' => false],
            ['name' => 'Order Lists', 'icon' => 'fas fa-list-alt', 'route' => null, 'active' => false],
            ['name' => 'Product Stock', 'icon' => 'fas fa-warehouse', 'route' => null, 'active' => false],
        ];

        return view('products.index', compact('products', 'menuItems'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        // Logic untuk menyimpan produk baru
    }

    /**
     * Display the specified product.
     */
    public function show($id)
    {
        // Logic untuk menampilkan detail produk
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit($id)
    {
        // Logic untuk mengedit produk
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, $id)
    {
        // Logic untuk update produk
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy($id)
    {
        // Logic untuk menghapus produk
    }
}