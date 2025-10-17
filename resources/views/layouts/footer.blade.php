<<<<<<< HEAD

<footer class="bg-gray-900 text-gray-300 py-10 mt-20 border-t border-gray-700">
    <div class="container mx-auto px-4 md:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 pb-8">
            
            <div class="col-span-2 md:col-span-1">
                <a href="/" class="flex items-center mb-4 text-white text-2xl font-bold tracking-wider">
                    <svg class="h-8 w-8 mr-2 text-indigo-400" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.42.04-.83.1-1.24l6.9 6.9c-.25.02-.5.03-.76.04zm7.93-7c-.49 3.95-3.85 7-7.93 7 0-.26.01-.51.04-.76l6.9-6.9c.41.06.82.1 1.24.1zM5 12c0-.42.04-.83.1-1.24l6.9 6.9c-.25.02-.5.03-.76.04zm12.9-1.24c.06.41.1.82.1 1.24 0 .26-.01.51-.04.76l-6.9-6.9c.41-.06.82-.1 1.24-.1z"></path>
                    </svg>
                    EventFlow
                </a>
                <p class="text-sm">
                    Discover, RSVP, and manage your events with ease. Connecting communities through shared experiences.
                </p>
            </div>

            <div>
                <h3 class="text-md font-semibold text-white mb-4 uppercase">Quick Links</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="#" class="hover:text-indigo-400 transition-colors duration-200">Home</a></li>
                    <li><a href="#" class="hover:text-indigo-400 transition-colors duration-200">All Events</a></li>
                    <li><a href="#" class="hover:text-indigo-400 transition-colors duration-200">Sign Up / Sign In</a></li>
                    @can('admin-Page')
                        <li><a href="{{ route('admin') }}" class="hover:text-indigo-400 transition-colors duration-200">Admin Dashboard</a></li>
                    @endcan
                </ul>
            </div>

            <div>
                <h3 class="text-md font-semibold text-white mb-4 uppercase">Support</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="#" class="hover:text-indigo-400 transition-colors duration-200">Contact Us</a></li>
                    <li><a href="#" class="hover:text-indigo-400 transition-colors duration-200">FAQ</a></li>
                    <li><a href="#" class="hover:text-indigo-400 transition-colors duration-200">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-indigo-400 transition-colors duration-200">Terms of Service</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-md font-semibold text-white mb-4 uppercase">Stay Updated</h3>
                <form action="#" method="POST" class="space-y-3">
                    <input type="email" placeholder="Your Email Address" class="w-full px-4 py-2 text-sm rounded-md bg-gray-700 border border-gray-600 focus:outline-none focus:border-indigo-400 text-white placeholder-gray-400">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 text-sm rounded-md transition-colors duration-200" style="background-color: #6d28d9;">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>
        
        <div class="pt-8 border-t border-gray-800 text-center">
            <p class="text-sm text-gray-500">&copy; {{ date('Y') }} EventFlow. All rights reserved.</p>
        </div>

=======
<footer class="bg-white shadow-md mt-12 py-8">
    <div class="container mx-auto px-6 text-center text-gray-600">
        <p class="text-sm">&copy; {{ date('Y') }} Gene6. All rights reserved.</p>
        <div class="flex justify-center space-x-4 mt-2">
            <a href="#" class="text-gray-600 hover:text-gray-900">Privacy Policy</a>
            <span class="text-gray-400">|</span>
            <a href="#" class="text-gray-600 hover:text-gray-900">Terms of Service</a>
        </div>
>>>>>>> 828cbbd4797896ecbeca35beb17f0289eb03b4a9
    </div>
</footer>