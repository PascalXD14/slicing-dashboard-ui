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
<body class="bg-gray-50 font-sans text-gray-700">
    <div class="mobile-overlay" id="mobileOverlay"></div>
    
    <div class="sidebar fixed left-0 top-0 z-50 h-screen w-64 bg-white shadow-xl border-r border-gray-100 transition-transform duration-300" id="sidebar">
        <div class="h-full overflow-y-auto pb-8">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center text-blue-600 text-2xl font-bold">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-chart-line text-white text-xl"></i>
                    </div>
                    <span>Dashstack</span>
                </div>
            </div>
            
            <div class="py-4">
                <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 mx-2 my-1 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <i class="fas fa-tachometer-alt w-6 text-center"></i>
                    <span class="ml-3 font-medium">Dashboard</span>
                </a>
                
                <div class="mt-6">
                    <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider px-6 mb-3">MENU</p>
                    
                    <a href="{{ route('products.index') }}" 
                    class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-box w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Product</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-star w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Favorite</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-inbox w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Inbox</span>
                        <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">15</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-list w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Order List</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-warehouse w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Product Stock</span>
                    </a>
                </div>
                
                <div class="mt-8">
                    <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider px-6 mb-3">PAGE</p>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-tag w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Pricing</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-calendar-alt w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Calendar</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-tasks w-6 text-center text-gray-500"></i>
                        <span class="ml-3">To-Do</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-address-book w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Contact</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-file-invoice w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Invoice</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-puzzle-piece w-6 text-center text-gray-500"></i>
                        <span class="ml-3">UI Element</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-users w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Team</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-table w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Table</span>
                    </a>
                </div>
                
                <div class="mt-8">
                    <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider px-6 mb-3">SETTING</p>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-cog w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Setting</span>
                    </a>
                    
                    <a href="#" class="flex items-center px-6 py-3 mx-2 my-1 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors duration-200">
                        <i class="fas fa-sign-out-alt w-6 text-center text-gray-500"></i>
                        <span class="ml-3">Logout</span>
                    </a>
                </div>
            </div>           
        </div>
    </div>
    
    <div class="main-content ml-64 min-h-screen transition-all duration-300" id="mainContent">
        <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 sticky top-0 z-40 shadow-sm">
            <div class="flex items-center">
                <button class="text-gray-600 mr-4 lg:hidden" id="sidebarToggle">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <div class="relative">
                    <input type="text" 
                        placeholder="Search..." 
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64">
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