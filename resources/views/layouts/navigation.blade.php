<<<<<<< HEAD
<body class="bg-gray-900 text-white min-h-screen">

    <!-- Navigation Bar Container -->
    <header class="w-full max-w-7xl mx-auto p-4 md:px-8">
        <nav class="bg-gradient-to-r from-indigo-900 via-gray-900 to-purple-900 rounded-2xl shadow-lg border border-gray-800 backdrop-blur-sm bg-opacity-80">
            <div class="flex items-center justify-between p-4 md:p-6">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="#" class="text-3xl font-extrabold text-white">
                        <span class="bg-clip-text text-transparent bg-gradient-to-r from-pink-400 to-purple-500">Gene6</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                 
                <div class="hidden md:flex items-center space-x-8">
                  

                    <a href="{{route('index')}}" class="text-gray-300 hover:text-pink-400 font-medium transition-colors duration-200">Home</a>
                    <a href="#" class="text-gray-300 hover:text-pink-400 font-medium transition-colors duration-200">About</a>
                    <a href="#" class="text-gray-300 hover:text-pink-400 font-medium transition-colors duration-200">Services</a>
                    <a href="#" class="text-gray-300 hover:text-pink-400 font-medium transition-colors duration-200">Contact</a>
                </div>

                <!-- Auth Buttons for Desktop -->
                @guest
                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{route('login')}}" class="text-gray-300 hover:text-purple-400 font-medium transition-colors duration-200">
                        Sign-In
                    </a>

                    <a href="{{route('register')}}" class="px-4 py-2 rounded-lg font-semibold text-white bg-gradient-to-r from-purple-500 to-indigo-600 hover:opacity-90 transition">
                        Sign-Up
                    </a>
                @else
                   @auth
                   @can('admin-panel')
                    <a href="{{route('admin')}}" class="text-gray-300 hover:text-purple-400 font-medium transition-colors duration-200">
                        Admin Panel
                    </a>
                    @endcan
                    @endauth
                    <form action="{{route('logout')}}" method="POST">
                        @csrf
                        <button type="submit" class="bg-pink-500 hover:bg-pink-600 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-pink-400 focus:ring-opacity-50">
                            Logout
                        </button>
                    </form>
                @endguest
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-400 hover:text-white focus:outline-none focus:text-white transition-colors duration-200">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu (Hidden by default) -->
            <div id="mobile-menu" class="hidden md:hidden">
                <div class="px-2 pt-2 pb-4 space-y-2 text-center text-sm">
                    <a href="#" class="block px-3 py-2 rounded-md text-gray-300 hover:bg-purple-700 hover:text-white font-medium transition-colors duration-200">Home</a>
                    <a href="#" class="block px-3 py-2 rounded-md text-gray-300 hover:bg-purple-700 hover:text-white font-medium transition-colors duration-200">About</a>
                    <a href="#" class="block px-3 py-2 rounded-md text-gray-300 hover:bg-purple-700 hover:text-white font-medium transition-colors duration-200">Services</a>
                    <a href="#" class="block px-3 py-2 rounded-md text-gray-300 hover:bg-purple-700 hover:text-white font-medium transition-colors duration-200">Pricing</a>
                    <a href="#" class="block px-3 py-2 rounded-md text-gray-300 hover:bg-purple-700 hover:text-white font-medium transition-colors duration-200">Contact</a>
                    <button class="w-full py-2.5 rounded-lg font-semibold text-white transition-colors duration-200 hover:bg-gray-700">Sign In</button>
                    <button class="w-full py-2.5 rounded-lg font-bold text-white bg-gradient-to-r from-pink-500 to-purple-600 transition-colors duration-200 hover:opacity-90">Sign Up</button>
                </div>
            </div>
        </nav>
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            mobileMenuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        });
    </script>
=======
<header class="bg-white shadow-md">
    <nav class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <a class="text-xl font-bold text-gray-800" href="{{ route('posts.index') }}">Gene6</a>
            <div class="flex items-center">
                <a class="text-gray-800 hover:text-gray-600 px-3" href="{{ route('posts.index') }}">Home</a>
                @guest
                    <a class="text-gray-800 hover:text-gray-600 px-3" href="{{ route('login') }}">Login</a>
                     <a class="text-gray-800 hover:text-gray-600 px-3" href="{{ route('register') }}">Register</a>
                    
                @else
                    <a class="text-gray-800 hover:text-gray-600 px-3" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="text-gray-800 hover:text-gray-600 px-3" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                @endguest
            </div>
        </div>
    </nav>
</header>  
>>>>>>> 828cbbd4797896ecbeca35beb17f0289eb03b4a9
