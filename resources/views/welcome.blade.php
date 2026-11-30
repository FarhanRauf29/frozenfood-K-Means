<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Optimasi Stok Gudang Frozen Food</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|poppins:500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #3f37c9;
            --accent: #4895ef;
            --dark: #1b263b;
            --light: #f8f9fa;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animate-delay-1 {
            animation-delay: 0.2s;
        }

        .animate-delay-2 {
            animation-delay: 0.4s;
        }

        .animate-delay-3 {
            animation-delay: 0.6s;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4f0ff 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            background: rgba(67, 97, 238, 0.1);
        }

        .nav-link {
            position: relative;
        }

        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }

        .nav-link:hover:after {
            width: 100%;
        }
    </style>
</head>

<body class="gradient-bg min-h-screen font-sans text-gray-800">
    <header class="w-full py-6 px-6 lg:px-12">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-indigo-600" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span
                    class="ml-3 text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-blue-400">
                    FrozenStock
                </span>
            </div>

            <nav class="hidden md:flex space-x-8">
                <a href="#" class="nav-link font-medium">Home</a>
                <a href="#" class="nav-link font-medium">Features</a>
                <a href="#" class="nav-link font-medium">Algorithm</a>
                <a href="#" class="nav-link font-medium">About</a>
            </nav>

            <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition font-medium">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 font-medium hover:text-indigo-600 transition">
                        Login
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md  hover:bg-indigo-700 transition font-medium">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-16 flex flex-col lg:flex-row items-center">
        <div class="lg:w-1/2 animate__animated animate__fadeInLeft">
            <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6 text-gray-900">
                Optimasi Pengelolaan Stok Gudang
                <span class="text-indigo-600">Frozen Food</span>
            </h1>

            <p class="text-lg text-gray-600 mb-8">
                Solusi cerdas untuk manajemen stok gudang frozen food dengan kombinasi algoritma K-Means Clustering dan
                Priority Queue untuk efisiensi maksimal.
            </p>

            <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="#demo"
                    class="px-8 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium text-center shadow-lg hover:shadow-xl">
                    Lihat Demo
                </a>
                <a href="#features"
                    class="px-8 py-3 border border-indigo-600 text-indigo-600 rounded-lg hover:bg-indigo-50 transition font-medium text-center">
                    Fitur Unggulan
                </a>
            </div>
        </div>

        <div class="lg:w-1/2 mt-12 lg:mt-0 flex justify-center animate__animated animate__fadeInRight">
            <img src="https://illustrations.popsy.co/amber/digital-nomad.svg" alt="Warehouse Management"
                class="w-full max-w-md animate-float">
        </div>
    </section>

    <section id="features" class="max-w-7xl mx-auto px-6 lg:px-12 py-20 bg-white rounded-2xl shadow-sm mt-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold mb-4 text-gray-900">Fitur Unggulan Sistem</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Sistem kami menggabungkan teknologi terbaik untuk memberikan solusi manajemen stok yang optimal
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-gray-50 p-8 rounded-xl card-hover animate__animated animate__fadeInUp animate-delay-1">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3">K-Means Clustering</h3>
                <p class="text-gray-600">
                    Pengelompokan produk berdasarkan karakteristik seperti masa kadaluarsa, permintaan, dan nilai dengan
                    algoritma K-Means.
                </p>
            </div>

            <div class="bg-gray-50 p-8 rounded-xl card-hover animate__animated animate__fadeInUp animate-delay-2">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3">Priority Queue</h3>
                <p class="text-gray-600">
                    Sistem prioritas pengambilan stok berdasarkan hasil clustering untuk meminimalkan waste dan
                    memaksimalkan profit.
                </p>
            </div>

            <div class="bg-gray-50 p-8 rounded-xl card-hover animate__animated animate__fadeInUp animate-delay-3">
                <div class="feature-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3">Analisis Prediktif</h3>
                <p class="text-gray-600">
                    Prediksi kebutuhan stok berdasarkan data historis dan pola permintaan untuk menghindari overstock
                    atau stockout.
                </p>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 lg:px-12 py-20">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold mb-4 text-gray-900">Kombinasi Algoritma Unggulan</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Dua algoritma kuat yang bekerja sinergis untuk optimasi stok
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate__animated animate__fadeInLeft">
                <div class="bg-indigo-100 p-6 rounded-xl mb-6">
                    <h3 class="text-xl font-semibold mb-3 text-indigo-800">K-Means Clustering</h3>
                    <p class="text-gray-700">
                        Algoritma unsupervised learning yang mengelompokkan produk frozen food berdasarkan karakteristik
                        seperti:
                    </p>
                    <ul class="mt-3 space-y-2">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-indigo-600 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Masa kadaluarsa</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-indigo-600 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Tingkat permintaan</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-indigo-600 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Nilai produk</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-indigo-600 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Ukuran penyimpanan</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="animate__animated animate__fadeInRight">
                <div class="bg-blue-100 p-6 rounded-xl">
                    <h3 class="text-xl font-semibold mb-3 text-blue-800">Priority Queue</h3>
                    <p class="text-gray-700">
                        Algoritma yang menentukan urutan prioritas pengambilan stok berdasarkan hasil clustering dengan
                        mempertimbangkan:
                    </p>
                    <ul class="mt-3 space-y-2">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-blue-600 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Produk yang mendekati kadaluarsa</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-blue-600 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Produk dengan permintaan tinggi</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-blue-600 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Produk dengan nilai tinggi</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-blue-600 mr-2 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Efisiensi ruang penyimpanan</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="demo" class="max-w-7xl mx-auto px-6 lg:px-12 py-20 bg-indigo-600 rounded-2xl text-white">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold mb-4">Lihat Sistem Kami Beraksi</h2>
            <p class="text-indigo-100 max-w-2xl mx-auto">
                Coba demo interaktif kami untuk melihat bagaimana algoritma kami mengoptimalkan manajemen stok frozen
                food Anda.
            </p>
        </div>

        <div
            class="bg-white rounded-xl p-1 shadow-2xl animate__animated animate__pulse animate__infinite animate__slower">
            <div class="bg-gray-800 rounded-lg overflow-hidden">
                <div class="h-96 flex items-center justify-center bg-gray-900 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="ml-2 text-lg">Demo Interaktif</span>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('register') }}"
                class="inline-block px-8 py-3 bg-white text-indigo-600 rounded-lg hover:bg-gray-100 transition font-medium shadow-lg hover:shadow-xl">
                Daftar Sekarang untuk Akses Penuh
            </a>
        </div>
    </section>

    <footer class="max-w-7xl mx-auto px-6 lg:px-12 py-12">
        <div class="border-t border-gray-200 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center mb-4 md:mb-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span
                        class="ml-3 text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-blue-400">
                        FrozenStock
                    </span>
                </div>

                <div class="flex space-x-6">
                    <a href="#" class="text-gray-500 hover:text-indigo-600">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                        </svg>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-indigo-600">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-indigo-600">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="mt-8 text-center text-gray-500 text-sm">
                <p>© 2025 FrozenStock. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/scrollreveal"></script>
    <script>
        ScrollReveal().reveal('.animate-fade-in-up', {
            delay: 200,
            distance: '30px',
            origin: 'bottom',
            easing: 'cubic-bezier(0.5, 0, 0, 1)',
            reset: true
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });

        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>

</html>
