<header class="bg-blue-600 text-white shadow-md">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        <a href="/" class="text-2xl font-bold">MySite</a>
        
        <!-- Mobile Menu Button (Toggle Sidebar) -->
        <button 
            @click="isSidebarOpen = !isSidebarOpen" 
            class="md:hidden focus:outline-none"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex space-x-6">
            <a href="#" class="hover:text-blue-200">Home</a>
            <a href="#" class="hover:text-blue-200">About</a>
            <a href="#" class="hover:text-blue-200">Contact</a>
            <a href="{{ route('login') }}" class="hover:text-blue-200">Login</a>
        </nav>
    </div>
</header>