@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-blue-50 to-purple-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div class="mb-4 md:mb-0">
                    <h1 class="text-3xl font-bold text-gray-900">Products</h1>
                    <div class="mt-2">
                        <span class="text-sm font-medium text-blue-600 bg-blue-100 px-2 py-1 rounded">September 12-22</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Promo Card (seperti di gambar) -->
        <div class="mb-8">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl shadow-lg overflow-hidden">
                <div class="p-8 text-white">
                    <div class="flex flex-col md:flex-row md:items-center justify-between">
                        <div class="mb-6 md:mb-0 md:mr-8">
                            <h2 class="text-2xl font-bold mb-3">Enjoy free home delivery in this summer</h2>
                            <p class="text-blue-100 mb-6">Designer Dresses - Pick from trendy Designer Dress.</p>
                            <button class="bg-white text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-lg font-medium transition duration-200 shadow-md">
                                Get Started
                            </button>
                        </div>
                        <div class="flex justify-center">
                            <div class="relative">
                                <!-- Icon atau gambar untuk promo -->
                                <div class="w-40 h-40 rounded-full bg-gradient-to-r from-blue-400/30 to-purple-400/30 flex items-center justify-center">
                                    <div class="w-32 h-32 rounded-full bg-gradient-to-r from-blue-300/40 to-purple-300/40 flex items-center justify-center">
                                        <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Featured Products</h2>
            
            <!-- Products Grid dengan Container yang lebih sempit -->
            <div class="mx-auto max-w-6xl">
                <!-- Slider Container -->
                <div class="relative">
                    <!-- Slider dengan overflow untuk horizontal scroll -->
                    <div class="flex overflow-x-auto pb-6 gap-5 scrollbar-hide" id="product-slider">
                        @foreach([1, 2, 3, 4, 5, 6] as $index)
                        <div class="flex-shrink-0 w-[280px]"> <!-- Lebar card lebih sempit -->
                            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden h-full hover:shadow-md transition-shadow duration-200">
                                <!-- Product Image Section dengan upload preview -->
                                <div class="relative h-48 bg-gradient-to-br from-gray-50 to-gray-100">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <!-- Image Preview Area -->
                                        <div id="image-preview-{{ $index }}" class="relative w-full h-full flex items-center justify-center">
                                            <!-- Default icon jika belum ada gambar -->
                                            <div class="text-center">
                                                <div class="w-32 h-32 rounded-full bg-gradient-to-r from-blue-100 to-purple-100 flex items-center justify-center mx-auto">
                                                    <div class="w-24 h-24 rounded-full bg-gradient-to-r from-blue-200 to-purple-200 flex items-center justify-center">
                                                        <i class="fas fa-apple-alt text-gray-400 text-4xl"></i>
                                                    </div>
                                                </div>
                                                <p class="text-gray-500 text-sm mt-2">No image uploaded</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Upload Button Overlay -->
                                    <div class="absolute bottom-4 right-4">
                                        <label for="image-upload-{{ $index }}" class="cursor-pointer bg-white hover:bg-gray-50 text-gray-700 px-3 py-2 rounded-lg font-medium text-sm shadow-md flex items-center transition duration-200">
                                            <i class="fas fa-upload mr-2"></i>
                                            Upload
                                        </label>
                                        <input type="file" id="image-upload-{{ $index }}" class="hidden" accept="image/*" onchange="previewImage(this, {{ $index }})">
                                    </div>
                                    
                                    <!-- Badge -->
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-red-500 text-white text-xs font-medium px-3 py-1 rounded-full">
                                            Sale
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Product Info -->
                                <div class="p-5">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="pr-2">
                                            <h3 class="font-bold text-gray-900 text-lg leading-tight">Apple Watch Series 4</h3>
                                            <p class="text-2xl font-bold text-gray-900 mt-2">$120.00</p>
                                        </div>
                                        <div class="flex items-center">
                                            <div class="flex text-yellow-400">
                                                @if($index == 1)
                                                    <!-- 4 bintang penuh -->
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="far fa-star text-sm"></i>
                                                @elseif($index == 2)
                                                    <!-- 4 bintang penuh, bintang ke-5 abu-abu -->
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-gray-300 text-sm"></i>
                                                @elseif($index == 3)
                                                    <!-- 5 bintang penuh -->
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                @elseif($index == 4)
                                                    <!-- 4 bintang penuh -->
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="far fa-star text-sm"></i>
                                                @elseif($index == 5)
                                                    <!-- 3 bintang penuh -->
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="far fa-star text-sm"></i>
                                                    <i class="far fa-star text-sm"></i>
                                                @else
                                                    <!-- 5 bintang penuh -->
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                    <i class="fas fa-star text-sm"></i>
                                                @endif
                                            </div>
                                            <span class="text-gray-500 text-xs ml-2">(131)</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Edit Button -->
                                    <button class="w-full bg-gradient-to-r from-blue-50 to-blue-100 text-blue-600 py-3 rounded-lg font-medium hover:from-blue-100 hover:to-blue-200 transition duration-200 flex items-center justify-center border border-blue-200 text-sm">
                                        <i class="fas fa-edit mr-2 text-xs"></i>
                                        Edit Product
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Navigation Buttons untuk Produk -->
                    <button id="prev-btn" class="absolute left-0 top-1/2 -translate-y-1/2 bg-white shadow-lg rounded-full w-10 h-10 flex items-center justify-center text-gray-700 hover:bg-gray-50 transition -ml-5">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button id="next-btn" class="absolute right-0 top-1/2 -translate-y-1/2 bg-white shadow-lg rounded-full w-10 h-10 flex items-center justify-center text-gray-700 hover:bg-gray-50 transition -mr-5">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Note about star ratings -->
        <div class="mt-8 text-center text-gray-500 text-sm">
            <p>Click "Upload" button on each product to upload an image. You can swipe/drag or use arrow buttons to scroll through products.</p>
        </div>
    </div>
</div>

<!-- Include Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fungsi untuk membuat slider
        function createSlider(sliderId, prevBtnId, nextBtnId, scrollAmount = 0.5) {
            const slider = document.getElementById(sliderId);
            const prevBtn = document.getElementById(prevBtnId);
            const nextBtn = document.getElementById(nextBtnId);
            
            if (!slider) return;
            
            // Navigation buttons
            if (prevBtn && nextBtn) {
                prevBtn.addEventListener('click', function() {
                    slider.scrollBy({
                        left: -slider.offsetWidth * scrollAmount,
                        behavior: 'smooth'
                    });
                });
                
                nextBtn.addEventListener('click', function() {
                    slider.scrollBy({
                        left: slider.offsetWidth * scrollAmount,
                        behavior: 'smooth'
                    });
                });
            }
            
            // Drag/swipe functionality
            let isDown = false;
            let startX;
            let scrollLeft;
            
            slider.addEventListener('mousedown', (e) => {
                isDown = true;
                slider.classList.add('active');
                startX = e.pageX - slider.offsetLeft;
                scrollLeft = slider.scrollLeft;
            });
            
            slider.addEventListener('mouseleave', () => {
                isDown = false;
                slider.classList.remove('active');
            });
            
            slider.addEventListener('mouseup', () => {
                isDown = false;
                slider.classList.remove('active');
            });
            
            slider.addEventListener('mousemove', (e) => {
                if(!isDown) return;
                e.preventDefault();
                const x = e.pageX - slider.offsetLeft;
                const walk = (x - startX) * 2;
                slider.scrollLeft = scrollLeft - walk;
            });
            
            // Touch support
            slider.addEventListener('touchstart', (e) => {
                startX = e.touches[0].pageX - slider.offsetLeft;
                scrollLeft = slider.scrollLeft;
            });
            
            slider.addEventListener('touchmove', (e) => {
                const x = e.touches[0].pageX - slider.offsetLeft;
                const walk = (x - startX) * 1.5;
                slider.scrollLeft = scrollLeft - walk;
            });
            
            // Hide/show navigation buttons based on scroll position
            function updateNavButtons() {
                if (prevBtn && nextBtn) {
                    // Show/hide prev button
                    if (slider.scrollLeft <= 10) {
                        prevBtn.classList.add('opacity-0', 'pointer-events-none');
                    } else {
                        prevBtn.classList.remove('opacity-0', 'pointer-events-none');
                    }
                    
                    // Show/hide next button
                    const maxScrollLeft = slider.scrollWidth - slider.clientWidth - 10;
                    if (slider.scrollLeft >= maxScrollLeft) {
                        nextBtn.classList.add('opacity-0', 'pointer-events-none');
                    } else {
                        nextBtn.classList.remove('opacity-0', 'pointer-events-none');
                    }
                }
            }
            
            // Initial update
            updateNavButtons();
            
            // Update on scroll
            slider.addEventListener('scroll', updateNavButtons);
        }
        
        // Inisialisasi slider untuk produk
        createSlider('product-slider', 'prev-btn', 'next-btn');
    });

    // Fungsi untuk preview gambar yang diupload
    function previewImage(input, index) {
        const preview = document.getElementById(`image-preview-${index}`);
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                // Hapus konten default
                preview.innerHTML = '';
                
                // Buat elemen gambar
                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Product Image';
                img.className = 'w-full h-full object-cover';
                
                // Tambahkan gambar ke preview
                preview.appendChild(img);
                
                // Tambahkan overlay untuk mengganti gambar
                const overlay = document.createElement('div');
                overlay.className = 'absolute inset-0 bg-black/10 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-200';
                overlay.innerHTML = `
                    <span class="bg-white/90 text-gray-700 px-3 py-1 rounded text-sm">
                        Change Image
                    </span>
                `;
                preview.appendChild(overlay);
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<!-- Tailwind CSS untuk hide scrollbar (pure Tailwind) -->
<div class="hidden">
    <div class="scrollbar-hide"></div>
</div>

<!-- Tambahkan style inline untuk hide scrollbar (karena tidak ada class Tailwind bawaan) -->
<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
@endsection