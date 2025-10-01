<!-- Sidebar (Hidden on mobile, slides from right when toggled) -->
<div 
    x-data="{ isSidebarOpen: false }"
    x-show="isSidebarOpen"
    @click.away="isSidebarOpen = false"
    class="fixed inset-y-0 right-0 w-64 bg-white shadow-lg z-50 transform transition-transform duration-300 ease-in-out md:relative md:translate-x-0"
    :class="{ 'translate-x-full': !isSidebarOpen, 'translate-x-0': isSidebarOpen }"
>
    <div class="p-4">
        <h2 class="text-xl font-bold mb-4">Menu</h2>
        <ul class="space-y-2">
            <li><a href="#" class="block p-2 hover:bg-blue-50 rounded">Dashboard</a></li>
            <li><a href="#" class="block p-2 hover:bg-blue-50 rounded">Profile</a></li>
            <li><a href="#" class="block p-2 hover:bg-blue-50 rounded">Settings</a></li>
            <li><a href="#" class="block p-2 hover:bg-blue-50 rounded">Logout</a></li>
        </ul>
    </div>
</div>