<!-- Header Styles -->
<style>
    /* Header Styles */
    .top-header {
        background: white;
        padding: 1rem 1.5rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 100;
    }
    
    .header-left {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .header-left h1 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #333;
        margin: 0;
    }
    
    .header-right {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .search-box {
        position: relative;
    }
    
    .search-box input {
        padding: 0.5rem 1rem 0.5rem 2.5rem;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        width: 250px;
        transition: all 0.2s;
        background: #f8f9fa;
    }
    
    .search-box input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(74, 109, 167, 0.1);
        background: white;
    }
    
    .search-icon {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }
    
    .user-menu {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 6px;
        transition: background 0.2s;
        position: relative;
    }
    
    .user-menu:hover {
        background: #f8f9fa;
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
    }
    
    .user-info {
        display: flex;
        flex-direction: column;
    }
    
    .user-name {
        font-weight: 600;
        font-size: 0.9rem;
        color: #333;
    }
    
    .user-role {
        font-size: 0.8rem;
        color: #6c757d;
        text-transform: capitalize;
    }
    
    .mobile-menu-btn {
        display: none;
        background: none;
        border: none;
        font-size: 1.25rem;
        color: #4a5568;
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 6px;
        transition: background 0.2s;
    }
    
    .mobile-menu-btn:hover {
        background: #f8f9fa;
    }

    /* Dropdown Styles */
    .dropdown-menu {
        border: none;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        padding: 0.5rem;
        min-width: 200px;
    }
    
    .dropdown-item {
        padding: 0.75rem 1rem;
        border-radius: 6px;
        display: flex;
        align-items: center;
        transition: all 0.2s;
    }
    
    .dropdown-item:hover {
        background: #f8f9fa;
        color: var(--primary);
    }
    
    .dropdown-item i {
        width: 20px;
        text-align: center;
    }
    
    @media (max-width: 768px) {
        .mobile-menu-btn {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .search-box {
            display: none;
        }
        
        .header-left h1 {
            font-size: 1.25rem;
        }
        
        .user-info {
            display: none;
        }
        
        .user-menu .fa-chevron-down {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .top-header {
            padding: 1rem;
        }
        
        .header-left h1 {
            font-size: 1.1rem;
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            font-size: 1rem;
        }
    }
</style>

<!-- Header -->
<header class="top-header">
    <div class="header-left">
        <button class="mobile-menu-btn" @click="mobileSidebar = !mobileSidebar">
            <i class="fas fa-bars"></i>
        </button>
        <h1>@yield('page-title', 'Dashboard')</h1>
    </div>
    
    <div class="header-right">
        <div class="search-box d-none d-md-block">
            <i class="fas fa-search search-icon"></i>
            <input type="text" placeholder="Search meetings, members...">
        </div>
        
        <div class="user-menu dropdown">
            <div class="d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="user-info d-none d-md-block">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="user-role">{{ auth()->user()->role }}</span>
                </div>
                <i class="fas fa-chevron-down d-none d-md-block"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                    <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>