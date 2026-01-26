@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-1">Welcome back! Here's what's happening with your store today.</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        @foreach($cards as $card)
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">{{ $card['title'] }}</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $card['value'] }}</p>
                </div>
                <div class="{{ $card['color'] }} p-3 rounded-lg">
                    <i class="{{ $card['icon'] }} text-white text-lg"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center">
                @if($card['trend'] == 'up')
                    <span class="text-green-600 text-sm font-medium flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i>
                        {{ $card['percentage'] }}
                    </span>
                @else
                    <span class="text-red-600 text-sm font-medium flex items-center">
                        <i class="fas fa-arrow-down mr-1"></i>
                        {{ $card['percentage'] }}
                    </span>
                @endif
                <span class="text-gray-500 text-sm ml-2">{{ $card['description'] }}</span>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Sales Details</h2>
            <div class="mb-6">
                <div class="chart-container h-64">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Deals Details</h2>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Piece</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach(array_slice($dealsDetails, 0, 1) as $deal)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="h-10 w-10 rounded-lg object-cover" src="{{ asset($deal['image']) }}" alt="{{ $deal['product_name'] }}">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $deal['product_name'] }}</div>
                                        <div class="text-sm text-gray-500">Series 7, 45mm</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $deal['location'] }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $deal['date_time'] }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900">{{ $deal['piece'] }}</td>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $deal['amount'] }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $deal['status_color'] }}">
                                    {{ $deal['status'] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Revenue Chart Section -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 mb-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Revenue</h2>
            
            <!-- Legend -->
            <div class="flex space-x-4 mt-2 md:mt-0">
                <div class="flex items-center">
                    <div class="w-3 h-3 rounded-full bg-orange-500 mr-2"></div>
                    <span class="text-sm text-gray-600">Sales</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 rounded-full bg-purple-600 mr-2"></div>
                    <span class="text-sm text-gray-600">Profit</span>
                </div>
            </div>
        </div>
        
        <!-- Chart Container -->
        <div class="chart-container h-80">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Bottom Stats Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Customers -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Customers</h2>
            <div class="flex items-center justify-center">
                <div class="relative w-48 h-48">
                    <!-- Circle Chart -->
                    <div class="absolute inset-0 rounded-full border-8 border-blue-500"></div>
                    <div class="absolute inset-0 rounded-full border-8 border-green-500" style="clip-path: polygon(0 0, 100% 0, 100% 30%, 0 30%);"></div>
                    
                    <!-- Center Text -->
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-3xl font-bold text-gray-900">1,420</span>
                        <span class="text-sm text-gray-600">Repeated</span>
                    </div>
                </div>
            </div>
            <div class="mt-6 space-y-3">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">New Customers</span>
                    <span class="text-sm font-semibold text-gray-900">34,249</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Repeated</span>
                    <span class="text-sm font-semibold text-gray-900">1,420</span>
                </div>
            </div>
        </div>

        <!-- Featured Product -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Featured Product</h2>
            <div class="flex flex-col items-center">
                <div class="w-32 h-32 bg-gray-200 rounded-xl mb-4 flex items-center justify-center">
                    <i class="fas fa-headphones text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Beats Headphone 2019</h3>
                <p class="text-2xl font-bold text-gray-900">$89.00</p>
            </div>
        </div>

        <!-- Sales Analytics -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Sales Analytics</h2>
            <div class="chart-container h-64">
                <canvas id="salesAnalyticsChart"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: @json($chartData['labels']),
                datasets: @json($chartData['datasets']).map(dataset => ({
                    label: dataset.label,
                    data: dataset.data,
                    borderColor: dataset.borderColor,
                    backgroundColor: dataset.backgroundColor,
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    pointBackgroundColor: dataset.borderColor,
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }))
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#1f2937',
                        bodyColor: '#4b5563',
                        borderColor: '#e5e7eb',
                        borderWidth: 1,
                        padding: 12,
                        boxPadding: 6,
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.parsed.y}%`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: 'rgba(229, 231, 235, 0.5)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 11
                            },
                            callback: function(value) {
                                return value + '%';
                            },
                            stepSize: 20
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'nearest'
                },
                elements: {
                    line: {
                        tension: 0.4
                    }
                }
            }
        });

        // Revenue Chart (Bar Chart)
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: ['5k', '10k', '15k', '20k', '25k', '30k', '35k', '40k', '45k', '50k', '55k', '60k'],
                datasets: [
                    {
                        label: 'Sales',
                        data: [65, 75, 85, 70, 90, 80, 95, 85, 100, 90, 75, 85],
                        backgroundColor: '#f97316', // orange-500
                        borderColor: '#f97316',
                        borderWidth: 0,
                        borderRadius: 4,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    },
                    {
                        label: 'Profit',
                        data: [45, 55, 65, 50, 70, 60, 75, 65, 80, 70, 55, 65],
                        backgroundColor: '#9333ea', // purple-600
                        borderColor: '#9333ea',
                        borderWidth: 0,
                        borderRadius: 4,
                        barPercentage: 0.6,
                        categoryPercentage: 0.7
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#1f2937',
                        bodyColor: '#4b5563',
                        borderColor: '#e5e7eb',
                        borderWidth: 1,
                        padding: 12,
                        boxPadding: 6,
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.parsed.y}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: 'rgba(229, 231, 235, 0.5)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 11
                            },
                            stepSize: 20
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });

        // Sales Analytics Chart (Line Chart)
        const salesAnalyticsCtx = document.getElementById('salesAnalyticsChart').getContext('2d');
        const salesAnalyticsChart = new Chart(salesAnalyticsCtx, {
            type: 'line',
            data: {
                labels: ['2015', '2016', '2017', '2018', '2019'],
                datasets: [{
                    label: 'Sales Analytics',
                    data: [40, 60, 75, 90, 85],
                    borderColor: '#3b82f6', // blue-500
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#1f2937',
                        bodyColor: '#4b5563',
                        borderColor: '#e5e7eb',
                        borderWidth: 1,
                        padding: 12,
                        boxPadding: 6,
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.parsed.y}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: 'rgba(229, 231, 235, 0.5)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 11
                            },
                            stepSize: 25
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'nearest'
                },
                elements: {
                    line: {
                        tension: 0.4
                    }
                }
            }
        });
    });
</script>
@endpush