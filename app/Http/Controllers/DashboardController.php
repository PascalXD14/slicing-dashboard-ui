<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $cards = [
            [
                'title' => 'Total User',
                'value' => '40,689',
                'percentage' => '8.5%',
                'trend' => 'up',
                'description' => 'Up from yesterday',
                'icon' => 'fas fa-users',
                'color' => 'bg-blue-500'
            ],
            [
                'title' => 'Total Order',
                'value' => '10,293',
                'percentage' => '1.3%',
                'trend' => 'up',
                'description' => 'Up from past week',
                'icon' => 'fas fa-shopping-cart',
                'color' => 'bg-green-500'
            ],
            [
                'title' => 'Total Sales',
                'value' => '$89,000',
                'percentage' => '4.3%',
                'trend' => 'down',
                'description' => 'Down from yesterday',
                'icon' => 'fas fa-dollar-sign',
                'color' => 'bg-purple-500'
            ],
            [
                'title' => 'Total Pending',
                'value' => '2,040',
                'percentage' => '1.8%',
                'trend' => 'up',
                'description' => 'Up from yesterday',
                'icon' => 'fas fa-clock',
                'color' => 'bg-yellow-500'
            ]
        ];

        $chartData = [
            'labels' => ['5k', '10k', '15k', '20k', '25k', '30k', '35k', '40k', '45k', '50k', '55k', '60k'],
            'datasets' => [
                [
                    'label' => 'Apple Watch',
                    'data' => [85, 75, 90, 70, 85, 80, 95, 75, 85, 90, 80, 85],
                    'color' => '#3B82F6',
                    'borderColor' => '#3B82F6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)'
                ],
                [
                    'label' => '6096 Marjolaine Landing',
                    'data' => [70, 65, 80, 60, 75, 70, 85, 65, 75, 80, 70, 75],
                    'color' => '#10B981',
                    'borderColor' => '#10B981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)'
                ],
                [
                    'label' => '12.09.2019 - 12.53 PM',
                    'data' => [60, 55, 70, 50, 65, 60, 75, 55, 65, 70, 60, 65],
                    'color' => '#F59E0B',
                    'borderColor' => '#F59E0B',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)'
                ],
                [
                    'label' => 'Piece',
                    'data' => [50, 45, 60, 40, 55, 50, 65, 45, 55, 60, 50, 55],
                    'color' => '#EC4899',
                    'borderColor' => '#EC4899',
                    'backgroundColor' => 'rgba(236, 72, 153, 0.1)'
                ],
                [
                    'label' => 'Amount',
                    'data' => [40, 35, 50, 30, 45, 40, 55, 35, 45, 50, 40, 45],
                    'color' => '#06B6D4',
                    'borderColor' => '#06B6D4',
                    'backgroundColor' => 'rgba(6, 182, 212, 0.1)'
                ],
                [
                    'label' => 'Status',
                    'data' => [30, 25, 40, 20, 35, 30, 45, 25, 35, 40, 30, 35],
                    'color' => '#6B7280',
                    'borderColor' => '#6B7280',
                    'backgroundColor' => 'rgba(107, 114, 128, 0.1)'
                ]
            ]
        ];

        $salesDetails = [
            'data_points' => [
                ['label' => 'Apple Watch', 'value' => '6046.64'],
                ['label' => 'Piece', 'value' => '423'],
                ['label' => 'Amount', 'value' => '$34,295'],
                ['label' => 'Status', 'value' => 'Delivered']
            ]
        ];

        $dealsDetails = [
            [
                'product_name' => 'Apple Watch',
                'image' => 'images/products/apple-watch.jpg', 
                'location' => '6096 Marjolaine Landing',
                'date_time' => '12.09.2019 - 12.53 PM',
                'piece' => '423',
                'amount' => '$34,295',
                'status' => 'Delivered',
                'status_color' => 'bg-green-100 text-green-800'
            ]
        ];

        $menuItems = [
            [
                'name' => 'Dashboard',
                'route' => 'dashboard',
                'icon' => 'fas fa-chart-line',
                'active' => true  // karena ini halaman dashboard
            ],
            [
                'name' => 'Products',
                'route' => 'products.index',
                'icon' => 'fas fa-box',
                'active' => false
            ],
            [
                'name' => 'Favorites',
                'route' => '#',  // pakai '#' kalau belum ada rutenya
                'icon' => 'fas fa-heart',
                'active' => false
            ],
            [
                'name' => 'Inbox',
                'route' => '#',
                'icon' => 'fas fa-inbox',
                'active' => false
            ],
            [
                'name' => 'Order Lists',
                'route' => '#',
                'icon' => 'fas fa-list-alt',
                'active' => false
            ],
            [
                'name' => 'Product Stock',
                'route' => '#',
                'icon' => 'fas fa-warehouse',
                'active' => false
            ],
        ];


        return view('dashboard.index', compact('cards', 'chartData', 'salesDetails', 'dealsDetails', 'menuItems'));
    }
}