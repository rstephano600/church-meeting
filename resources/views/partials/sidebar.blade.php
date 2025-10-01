


<!-- Sidebar Styles -->
<style>
    /* Sidebar Styles */
    .sidebar {
        width: var(--sidebar-width);
        background: linear-gradient(180deg, var(--primary), var(--primary-dark));
        color: white;
        transition: all 0.3s ease;
        position: fixed;
        height: 100vh;
        z-index: 1000;
        overflow-y: auto;
        left: 0;
        top: 0;
    }
    
    .sidebar.collapsed {
        width: var(--sidebar-collapsed);
    }
    
    .sidebar-header {
        padding: 1.5rem 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 70px;
    }
    
    .logo {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-width: 0;
    }
    
    .logo-icon {
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    
    .logo-text {
        font-weight: 600;
        font-size: 1.1rem;
        white-space: nowrap;
        overflow: hidden;
    }
    
    .sidebar.collapsed .logo-text {
        display: none;
    }
    
    .toggle-btn {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        font-size: 1.2rem;
        padding: 0.5rem;
        border-radius: 4px;
        transition: background 0.2s;
        flex-shrink: 0;
    }
    
    .toggle-btn:hover {
        background: rgba(255, 255, 255, 0.1);
    }
    
    .sidebar.collapsed .toggle-btn {
        margin: 0 auto;
    }
    
    .sidebar-menu {
        padding: 1rem 0;
    }
    
    .menu-item {
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: all 0.2s;
        border-left: 3px solid transparent;
        white-space: nowrap;
    }
    
    .menu-item:hover, .menu-item.active {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border-left-color: white;
    }
    
    .menu-item i {
        width: 20px;
        text-align: center;
        flex-shrink: 0;
    }
    
    .sidebar.collapsed .menu-text {
        display: none;
    }
    
    .menu-divider {
        height: 1px;
        background: rgba(255, 255, 255, 0.1);
        margin: 0.5rem 1rem;
    }

    /* Mobile sidebar styles */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            width: var(--sidebar-width);
        }
        
        .sidebar.mobile-open {
            transform: translateX(0);
        }
        
        .sidebar .logo-text,
        .sidebar .menu-text {
            display: block !important;
        }
        
        .sidebar.collapsed {
            width: var(--sidebar-width);
        }
        
        .sidebar.collapsed .logo-text,
        .sidebar.collapsed .menu-text {
            display: block !important;
        }
    }

    /* Scrollbar styling */
    .sidebar::-webkit-scrollbar {
        width: 4px;
    }
    
    .sidebar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
    }
    
    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 2px;
    }
    
    .sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.5);
    }
</style>

<!-- Sidebar -->
<aside class="sidebar" 
       :class="{ 
           'collapsed': !sidebarOpen && window.innerWidth >= 768, 
           'mobile-open': mobileSidebar 
       }"
       x-show="window.innerWidth >= 768 || mobileSidebar"
       x-transition:enter="transition ease-out duration-300"
       x-transition:enter-start="-translate-x-full"
       x-transition:enter-end="translate-x-0"
       x-transition:leave="transition ease-in duration-200"
       x-transition:leave-start="translate-x-0"
       x-transition:leave-end="-translate-x-full">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-church logo-icon"></i>
            <span class="logo-text">Church Meetings</span>
        </div>
        <button class="toggle-btn d-none d-md-block" @click="sidebarOpen = !sidebarOpen">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    
    <div class="sidebar-menu">
        <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" @click="closeMobileSidebar()">
            <i class="fas fa-home"></i>
            <span class="menu-text">Dashboard</span>
        </a>
        
        @if(in_array(auth()->user()->role, ['admin', 'secretary', 'chairperson']))
        <a href="{{ route('meetings.index') }}" class="menu-item {{ request()->routeIs('meetings.*') ? 'active' : '' }}" @click="closeMobileSidebar()">
            <i class="fas fa-calendar-alt"></i>
            <span class="menu-text">Meetings</span>
        </a>
        
        <a href="{{ route('users.index') }}" class="menu-item {{ request()->routeIs('members.*') ? 'active' : '' }}" @click="closeMobileSidebar()">
            <i class="fas fa-users"></i>
            <span class="menu-text">Members</span>
        </a>
        
        <a href="#" class="menu-item {{ request()->routeIs('minutes.*') ? 'active' : '' }}" @click="closeMobileSidebar()">
            <i class="fas fa-file-alt"></i>
            <span class="menu-text">Minutes</span>
        </a>

        <div class="menu-divider"></div>
        
        <a href="#" class="menu-item {{ request()->routeIs('settings') ? 'active' : '' }}" @click="closeMobileSidebar()">
            <i class="fas fa-cog"></i>
            <span class="menu-text">Settings</span>
        </a>
        @endif
        
        <a href="{{ route('profile.show') }}" class="menu-item {{ request()->routeIs('profile') ? 'active' : '' }}" @click="closeMobileSidebar()">
            <i class="fas fa-person"></i>
            <span class="menu-text">My profile</span>
        </a>
        <a href="#" class="menu-item {{ request()->routeIs('help') ? 'active' : '' }}" @click="closeMobileSidebar()">
            <i class="fas fa-question-circle"></i>
            <span class="menu-text">Help</span>
        </a>
        
        <div class="menu-divider"></div>
        
        <a href="#" class="menu-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" @click="closeMobileSidebar()">
            <i class="fas fa-sign-out-alt"></i>
            <span class="menu-text">Logout</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</aside>