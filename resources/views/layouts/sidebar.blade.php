<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .mobile-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 40;
        }
        
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-overlay.active {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="mobile-overlay" id="mobileOverlay"></div>
    
    <div class="sidebar fixed left-0 top-0 z-50 h-screen w-64 bg-white shadow-lg border-r border-gray-200 transition-transform duration-300" id="sidebar">
        <div class="sidebar-content h-full overflow-y-auto">
            <div class="flex items-center p-6 border-b border-gray-100">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-chart-line text-xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-gray-800 text-xl font-bold">Dashboard</h1>
                    <p class="text-gray-500 text-xs">Premium Dashboard</p>
                </div>
            </div>
            
            <div class="p-4">
                <div class="mb-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <i class="fas fa-tachometer-alt text-lg w-6"></i>
                        <span class="ml-3 font-medium">Dashboard</span>
                        <span class="ml-auto bg-yellow-400 text-xs text-blue-900 px-2 py-1 rounded-full font-bold">PRO</span>
                    </a>
                </div>
                
                <div class="mt-6">
                    <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wider px-4 mb-3">MENU</h3>
                    
                    <div class="space-y-1">
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-box text-gray-500 text-lg w-6 group-hover:text-blue-600"></i>
                            <span class="ml-3">Product</span>
                        </a>
                        
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-star text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Favorite</span>
                        </a>
                        
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-inbox text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Inbox</span>
                            <span class="ml-auto bg-red-500 text-xs text-white px-2 py-1 rounded-full font-bold">15</span>
                        </a>
                        
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-list text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Order List</span>
                        </a>
                        
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-warehouse text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Product Stock</span>
                        </a>
                    </div>
                </div>
                
                <div class="mt-8">
                    <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wider px-4 mb-3">PAGES</h3>
                    
                    <div class="space-y-1">
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-tag text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Pricing</span>
                        </a>
                        
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-calendar-alt text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Calendar</span>
                        </a>
                        
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-tasks text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">To-Do</span>
                        </a>
                        
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-address-book text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Contact</span>
                        </a>
                        
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-file-invoice text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Invoice</span>
                        </a>
                    </div>
                </div>
                
                <div class="mt-8">
                    <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wider px-4 mb-3">UI ELEMENTS</h3>
                    
                    <div class="space-y-1">
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-puzzle-piece text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">UI Element</span>
                        </a>
                        
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-users text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Team</span>
                        </a>
                        
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-table text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Table</span>
                        </a>
                    </div>
                </div>
                
                <div class="mt-8">
                    <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wider px-4 mb-3">SETTINGS</h3>
                    
                    <div class="space-y-1">
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-cog text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Setting</span>
                        </a>
                        
                        <a href="#" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                            <i class="fas fa-sign-out-alt text-gray-500 text-lg w-6"></i>
                            <span class="ml-3">Logout</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 mx-4 mb-6 p-4 bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow">
                <div class="flex items-center mb-3">
                    <i class="fas fa-crown text-yellow-300 text-lg"></i>
                    <div class="ml-3">
                        <h4 class="text-white font-bold text-sm">Upgrade to PRO</h4>
                        <p class="text-blue-100 text-xs">Get more features</p>
                    </div>
                </div>
                <button class="w-full bg-white text-blue-600 font-semibold py-2 rounded-md text-sm hover:bg-gray-50 transition-colors duration-200">
                    Upgrade Now
                </button>
            </div>
        </div>
    </div>
    
    <div class="main-content ml-64 min-h-screen transition-all duration-300 bg-gray-50" id="mainContent">
        <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 sticky top-0 z-40 shadow-sm">
            <div class="flex items-center">
                <button class="text-gray-600 mr-4 lg:hidden" id="sidebarToggle">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <div class="relative">
                    <input type="text" 
                           placeholder="Search..." 
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64 text-sm">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            
            <div class="flex items-center space-x-6">
                <button class="relative text-gray-600 hover:text-gray-900 transition-colors">
                    <i class="fas fa-bell text-xl"></i>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold">3</span>
                </button>
                <button class="text-gray-600 hover:text-gray-900 transition-colors">
                    <i class="fas fa-globe text-xl"></i>
                </button>
                <div class="flex items-center">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name=Admin+User&background=4f46e5&color=fff&size=128&bold=true" 
                             alt="Profile" 
                             class="h-10 w-10 rounded-full ring-2 ring-white shadow-sm">
                        <span class="absolute bottom-0 right-0 h-3 w-3 bg-green-500 rounded-full ring-2 ring-white"></span>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-semibold text-gray-900">Admin User</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                </div>
            </div>
        </header>
        
        <main class="p-6">
            @yield('content')
        </main>
    </div>

    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobileOverlay');
        const mainContent = document.getElementById('mainContent');
        
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            mobileOverlay.classList.toggle('active');
        });
        
        mobileOverlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            mobileOverlay.classList.remove('active');
        });
        
        document.addEventListener('click', function(event) {
            if (window.innerWidth < 1024) {
                if (!sidebar.contains(event.target) && 
                    !sidebarToggle.contains(event.target) && 
                    sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                    mobileOverlay.classList.remove('active');
                }
            }
        });
        
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('active');
                mobileOverlay.classList.remove('active');
            }
        });
        
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                sidebar.classList.remove('active');
                mobileOverlay.classList.remove('active');
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>